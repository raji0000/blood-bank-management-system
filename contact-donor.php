<?php 
session_start();
error_reporting(0);
include('includes/config.php');

if(!isset($_GET['id'])) {
    header("Location: search-blood-donors.php");
    exit();
}

// Check if receiver is logged in
if(!isset($_SESSION['receivid']) || $_SESSION['usertype'] != 'receiver') {
    header("Location: login-receiver.php");
    exit();
}

$receivid = $_SESSION['receivid'];
$donorid = intval($_GET['id']);
$message = '';
$error = '';

// Get receiver details
$sql = "SELECT * FROM tblreceivers WHERE id = :id";
$query = $dbh->prepare($sql);
$query->bindParam(':id', $receivid, PDO::PARAM_INT);
$query->execute();
$receiver = $query->fetch(PDO::FETCH_OBJ);

// Get donor details
$sql = "SELECT * FROM tblblooddonars WHERE id = :id";
$query = $dbh->prepare($sql);
$query->bindParam(':id', $donorid, PDO::PARAM_INT);
$query->execute();
$donor = $query->fetch(PDO::FETCH_OBJ);

if(!$donor) {
    header("Location: search-blood-donors.php");
    exit();
}

if(isset($_POST['send'])) {
    $message_text = trim($_POST['message']);
    $is_urgent = isset($_POST['is_urgent']) ? 1 : 0;
    
    if(empty($message_text)) {
        $error = "Message cannot be empty!";
    } elseif(strlen($message_text) < 10) {
        $error = "Message must be at least 10 characters!";
    } else {
            // Check how many unread requests the donor has
            $sql_unread_check = "SELECT COUNT(*) as unread_count FROM tbldonor_notifications WHERE DonorID = :donor AND Status = 'Unread'";
            $query_unread_check = $dbh->prepare($sql_unread_check);
            $query_unread_check->bindParam(':donor', $donorid, PDO::PARAM_INT);
            $query_unread_check->execute();
            $unreadResult = $query_unread_check->fetch(PDO::FETCH_OBJ);
            $donorUnreadCount = (int)$unreadResult->unread_count;
            
            // If the request is URGENT, bypass the unread request check
            if($is_urgent == 1) {
                // Proceed with urgent request regardless of unread count
                $can_proceed = true;
            } elseif($donorUnreadCount >= 1) {
                // Non-urgent request but donor has unread requests
                $error = "The donor currently has <strong>" . $donorUnreadCount . " unread request(s)</strong>. Please wait for the donor to respond to their pending requests before sending a new message.";
                $can_proceed = false;
            } else {
                $can_proceed = true;
            }
            
            if($can_proceed) {
                // Check for recent requests to the same donor (within 30 seconds)
                $sql_check = "SELECT id, UNIX_TIMESTAMP(CreatedAt) as created_timestamp FROM tblbloodrequests WHERE ReceiverID = :receiver AND DonorID = :donor ORDER BY CreatedAt DESC LIMIT 1";
                $query_check = $dbh->prepare($sql_check);
                $query_check->bindParam(':receiver', $receivid, PDO::PARAM_INT);
                $query_check->bindParam(':donor', $donorid, PDO::PARAM_INT);
                $query_check->execute();
                $lastRequest = $query_check->fetch(PDO::FETCH_OBJ);
                
                if($lastRequest) {
                    // Calculate time difference using Unix timestamps
                    $lastRequestTime = (int)$lastRequest->created_timestamp;
                    $currentTime = time();
                    $timeDifference = $currentTime - $lastRequestTime;
                    
                    if($timeDifference < 30) {
                        $waitTime = 30 - $timeDifference;
                        $error = "Please wait <strong>" . $waitTime . " seconds</strong> before sending another request to this donor. You can only send one request every 30 seconds.";
                    } else {
                        // Proceed with request
                        $sql = "INSERT INTO tblbloodrequests(ReceiverID, DonorID, BloodGroup, Status, Message, IsUrgent, CreatedAt) VALUES(:receiver, :donor, :bloodgroup, :status, :message, :urgent, NOW())";
                        $query = $dbh->prepare($sql);
                        $query->bindParam(':receiver', $receivid, PDO::PARAM_INT);
                        $query->bindParam(':donor', $donorid, PDO::PARAM_INT);
                        $query->bindParam(':bloodgroup', $donor->BloodGroup, PDO::PARAM_STR);
                        $status = 'Pending';
                        $query->bindParam(':status', $status, PDO::PARAM_STR);
                        $query->bindParam(':message', $message_text, PDO::PARAM_STR);
                        $query->bindParam(':urgent', $is_urgent, PDO::PARAM_INT);
                        
                        if($query->execute()) {
                            // Prepare message with urgent indicator
                            $message_with_urgency = ($is_urgent == 1) ? "[URGENT] " . $message_text : $message_text;
                            
                            // Create notification for donor
                            $sql_notif = "INSERT INTO tbldonor_notifications(DonorID, ReceiverID, BloodGroupRequested, ReceiverName, ReceiverPhone, ReceiverEmail, Message, IsUrgent, Status) VALUES(:donor, :receiver, :bloodgroup, :receivername, :phone, :email, :message, :urgent, 'Unread')";
                            $query_notif = $dbh->prepare($sql_notif);
                            $query_notif->bindParam(':donor', $donorid, PDO::PARAM_INT);
                            $query_notif->bindParam(':receiver', $receivid, PDO::PARAM_INT);
                            $query_notif->bindParam(':bloodgroup', $donor->BloodGroup, PDO::PARAM_STR);
                            $query_notif->bindParam(':receivername', $receiver->FullName, PDO::PARAM_STR);
                            $query_notif->bindParam(':phone', $receiver->MobileNumber, PDO::PARAM_STR);
                            $query_notif->bindParam(':email', $receiver->EmailId, PDO::PARAM_STR);
                            $query_notif->bindParam(':message', $message_with_urgency, PDO::PARAM_STR);
                            $query_notif->bindParam(':urgent', $is_urgent, PDO::PARAM_INT);
                            $query_notif->execute();
                            
                            $message = "Request sent successfully! The donor will contact you soon.";
                            if($is_urgent == 1) {
                                $message .= " Your request has been marked as URGENT.";
                            }
                        } else {
                            $error = "Error sending request. Please try again!";
                        }
                    }
                } else {
                    // No previous request, proceed with request
                    $sql = "INSERT INTO tblbloodrequests(ReceiverID, DonorID, BloodGroup, Status, Message, IsUrgent, CreatedAt) VALUES(:receiver, :donor, :bloodgroup, :status, :message, :urgent, NOW())";
                    $query = $dbh->prepare($sql);
                    $query->bindParam(':receiver', $receivid, PDO::PARAM_INT);
                    $query->bindParam(':donor', $donorid, PDO::PARAM_INT);
                    $query->bindParam(':bloodgroup', $donor->BloodGroup, PDO::PARAM_STR);
                    $status = 'Pending';
                    $query->bindParam(':status', $status, PDO::PARAM_STR);
                    $query->bindParam(':message', $message_text, PDO::PARAM_STR);
                    $query->bindParam(':urgent', $is_urgent, PDO::PARAM_INT);
                    
                    if($query->execute()) {
                        // Prepare message with urgent indicator
                        $message_with_urgency = ($is_urgent == 1) ? "[URGENT] " . $message_text : $message_text;
                        
                        // Create notification for donor
                        $sql_notif = "INSERT INTO tbldonor_notifications(DonorID, ReceiverID, BloodGroupRequested, ReceiverName, ReceiverPhone, ReceiverEmail, Message, IsUrgent, Status) VALUES(:donor, :receiver, :bloodgroup, :receivername, :phone, :email, :message, :urgent, 'Unread')";
                        $query_notif = $dbh->prepare($sql_notif);
                        $query_notif->bindParam(':donor', $donorid, PDO::PARAM_INT);
                        $query_notif->bindParam(':receiver', $receivid, PDO::PARAM_INT);
                        $query_notif->bindParam(':bloodgroup', $donor->BloodGroup, PDO::PARAM_STR);
                        $query_notif->bindParam(':receivername', $receiver->FullName, PDO::PARAM_STR);
                        $query_notif->bindParam(':phone', $receiver->MobileNumber, PDO::PARAM_STR);
                        $query_notif->bindParam(':email', $receiver->EmailId, PDO::PARAM_STR);
                        $query_notif->bindParam(':message', $message_with_urgency, PDO::PARAM_STR);
                        $query_notif->bindParam(':urgent', $is_urgent, PDO::PARAM_INT);
                        $query_notif->execute();
                        
                        $message = "Request sent successfully! The donor will contact you soon.";
                        if($is_urgent == 1) {
                            $message .= " Your request has been marked as URGENT.";
                        }
                    } else {
                        $error = "Error sending request. Please try again!";
                    }
                }
            }
    }
}
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Management System | Contact Donor</title>
	
	<script>
		addEventListener("load", function () {
			setTimeout(hideURLbar, 0);
		}, false);

		function hideURLbar() {
			window.scrollTo(0, 1);
		}
	</script>

	<!-- Custom-Files -->
	<link rel="stylesheet" href="css/bootstrap.css">
	<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
	<link rel="stylesheet" href="css/fontawesome-all.css">

	<!-- Web-Fonts -->
	<link href="//fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese" rel="stylesheet">
	<link href="//fonts.googleapis.com/css?family=Roboto+Condensed:300,300i,400,400i,700,700i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese" rel="stylesheet">

	<style>
		.contact-section {
			background: white;
			border-radius: 8px;
			padding: 30px;
			margin-bottom: 30px;
			box-shadow: 0 2px 8px rgba(0,0,0,0.1);
		}
		.donor-info-card {
			background: linear-gradient(135deg, #27ae60, #229954);
			color: white;
			border-radius: 8px;
			padding: 25px;
			margin-bottom: 30px;
		}
		.blood-group-display {
			font-size: 2.5rem;
			font-weight: bold;
			background: rgba(255,255,255,0.2);
			padding: 20px;
			border-radius: 8px;
			margin-bottom: 15px;
			display: inline-block;
			width: 100%;
			text-align: center;
		}
		.btn-primary-custom {
			background: #27ae60;
			border: none;
			color: white;
		}
		.btn-primary-custom:hover {
			background: #229954;
			color: white;
		}
		.page-header {
			background: linear-gradient(135deg, #27ae60, #229954);
			color: white;
			padding: 30px 0;
			margin-bottom: 30px;
		}
		.urgent-section {
			background: #fff3cd;
			border: 2px solid #ffc107;
			border-radius: 8px;
			padding: 15px;
			margin-bottom: 20px;
		}
		.checkbox-custom {
			display: flex;
			align-items: center;
			cursor: pointer;
		}
		.checkbox-custom input[type="checkbox"] {
			margin-right: 10px;
			cursor: pointer;
			width: 18px;
			height: 18px;
		}
		.checkbox-custom label {
			margin-bottom: 0;
			cursor: pointer;
			font-weight: 500;
		}
		.alert-ratelimit {
			background: #fff3cd;
			border: 2px solid #ffc107;
			color: #856404;
			border-radius: 8px;
		}
		.alert-ratelimit strong {
			color: #d39e00;
		}
		.alert-donorbusy {
			background: #f8d7da;
			border: 2px solid #f5c6cb;
			color: #721c24;
			border-radius: 8px;
		}
		.alert-donorbusy strong {
			color: #721c24;
		}
	</style>

</head>

<body>
	<?php include('includes/header.php');?>

	<!-- Page Header -->
	<div class="page-header">
		<div class="container">
			<h3 class="mb-0">
				<i class="fas fa-envelope mr-2"></i>
				Send Blood Request
			</h3>
		</div>
	</div>

	<!-- Breadcrumb -->
	<div class="breadcrumb-agile">
		<div aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item">
					<a href="receiver-dashboard.php">Dashboard</a>
				</li>
				<li class="breadcrumb-item">
					<a href="search-blood-donors.php">Search Donors</a>
				</li>
				<li class="breadcrumb-item active" aria-current="page">Contact Donor</li>
			</ol>
		</div>
	</div>

	<!-- Main Content -->
	<section class="about py-5">
		<div class="container">
			<div style="max-width: 700px; margin: 0 auto;">
				<?php if(!empty($error)) { 
					$isRateLimit = strpos($error, 'wait') !== false && strpos($error, 'seconds') !== false;
					$isDonorBusy = strpos($error, 'unread request') !== false;
					
					if($isRateLimit) {
						$alertClass = 'alert-ratelimit';
						$icon = 'fas fa-hourglass-end';
					} elseif($isDonorBusy) {
						$alertClass = 'alert-donorbusy';
						$icon = 'fas fa-user-clock';
					} else {
						$alertClass = 'alert-danger';
						$icon = 'fas fa-exclamation-circle';
					}
				?>
					<div class="alert <?php echo $alertClass; ?> alert-dismissible fade show" role="alert">
						<i class="<?php echo $icon; ?> mr-2"></i>
						<?php echo $error; ?>
						<button type="button" class="close" data-dismiss="alert" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
				<?php } ?>

				<?php if(!empty($message)) { ?>
					<div class="alert alert-success alert-dismissible fade show" role="alert">
						<i class="fas fa-check-circle mr-2"></i>
						<?php echo $message; ?>
						<button type="button" class="close" data-dismiss="alert" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
				<?php } ?>

				<!-- Donor Information -->
				<div class="donor-info-card">
					<h5 class="mb-3">
						<i class="fas fa-user-check mr-2"></i>
						Donor Information
					</h5>
					<div class="blood-group-display"><?php echo htmlspecialchars($donor->BloodGroup); ?></div>
					<p class="mb-2"><strong><?php echo htmlspecialchars($donor->FullName); ?></strong></p>
					<p class="mb-2"><i class="fas fa-birthday-cake mr-2"></i><?php echo htmlspecialchars($donor->Age); ?> years old, <?php echo htmlspecialchars($donor->Gender); ?></p>
					<p class="mb-2"><i class="fas fa-phone mr-2"></i><?php echo htmlspecialchars($donor->MobileNumber); ?></p>
					<p class="mb-0"><i class="fas fa-map-marker-alt mr-2"></i><?php echo htmlspecialchars($donor->Address); ?></p>
				</div>

				<!-- Receiver Information -->
				<div class="contact-section">
					<h6 class="mb-3">
						<i class="fas fa-user-circle mr-2" style="color: #27ae60;"></i>
						Your Information (Pre-filled)
					</h6>
					<div class="row">
						<div class="col-md-6">
							<p><strong><?php echo htmlspecialchars($receiver->FullName); ?></strong></p>
							<p class="text-muted small"><?php echo htmlspecialchars($receiver->EmailId); ?></p>
						</div>
						<div class="col-md-6">
							<p class="text-muted small"><i class="fas fa-phone mr-2"></i><?php echo htmlspecialchars($receiver->MobileNumber); ?></p>
						</div>
					</div>
				</div>

				<!-- Request Form -->
				<div class="contact-section">
					<h5 class="mb-4">
						<i class="fas fa-pen-square mr-2" style="color: #27ae60;"></i>
						Send Your Request
					</h5>

					<form method="post" action="#" name="contactform">
						<div class="form-group">
							<label>Blood Group Required</label>
							<input type="text" class="form-control" value="<?php echo htmlspecialchars($donor->BloodGroup); ?>" disabled="">
						</div>

						<div class="form-group">
							<label>Your Message</label>
							<textarea class="form-control" name="message" rows="5" placeholder="Please describe your blood requirement and any urgent details..." required=""></textarea>
							<small class="form-text text-muted">Minimum 10 characters required</small>
						</div>
					<!-- Urgent Request Option -->
					<div class="urgent-section">
						<div class="checkbox-custom">
							<input type="checkbox" id="is_urgent" name="is_urgent" value="1">
							<label for="is_urgent">
								<i class="fas fa-exclamation-triangle" style="color: #ff6b6b; margin-right: 8px;"></i>
								This blood is VERY URGENT
							</label>
						</div>
						<p class="text-muted small mt-2">Check this box if you need blood urgently. This will notify the donor about the urgency of your request.</p>
					</div>
						<button type="submit" class="btn btn-primary-custom btn-block mb-2" name="send">
							<i class="fas fa-paper-plane mr-2"></i>Send Request
						</button>
						<a href="search-blood-donors.php" class="btn btn-secondary btn-block">
							<i class="fas fa-arrow-left mr-2"></i>Back to Search
						</a>
					</form>
				</div>
			</div>
		</div>
	</section>

	<?php include('includes/footer.php');?>

	<!-- Js files -->
	<script src="js/jquery-2.2.3.min.js"></script>
	<script src="js/bootstrap.js"></script>

</body>

</html>
