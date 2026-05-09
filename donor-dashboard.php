<?php 
session_start();
error_reporting(0);
include('includes/config.php');

// Check if donor is logged in
if(!isset($_SESSION['bbdmsdid']) || $_SESSION['usertype'] != 'donor') {
    header("Location: login-donor.php");
    exit();
}

$donorid = $_SESSION['bbdmsdid'];

// Get donor details
$sql = "SELECT * FROM tblblooddonars WHERE id = :id";
$query = $dbh->prepare($sql);
$query->bindParam(':id', $donorid, PDO::PARAM_INT);
$query->execute();
$donor = $query->fetch(PDO::FETCH_OBJ);

if(!$donor) {
    $_SESSION = array();
    session_destroy();
    header("Location: login-donor.php");
    exit();
}

// Handle notification status update
if(isset($_POST['mark_read']) && isset($_POST['notif_id'])) {
    $notif_id = intval($_POST['notif_id']);
    $sql = "UPDATE tbldonor_notifications SET Status = 'Read' WHERE id = :id AND DonorID = :donor";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id', $notif_id, PDO::PARAM_INT);
    $query->bindParam(':donor', $donorid, PDO::PARAM_INT);
    $query->execute();
}

if(isset($_POST['approve']) && isset($_POST['notif_id'])) {
    $notif_id = intval($_POST['notif_id']);
    
    // Get the notification to find the receiver
    $sql_get = "SELECT ReceiverID, DonorID FROM tbldonor_notifications WHERE id = :id AND DonorID = :donor";
    $query_get = $dbh->prepare($sql_get);
    $query_get->bindParam(':id', $notif_id, PDO::PARAM_INT);
    $query_get->bindParam(':donor', $donorid, PDO::PARAM_INT);
    $query_get->execute();
    $notif_data = $query_get->fetch(PDO::FETCH_OBJ);
    
    if($notif_data) {
        // Update notification status
        $sql = "UPDATE tbldonor_notifications SET Status = 'Approved' WHERE id = :id AND DonorID = :donor";
        $query = $dbh->prepare($sql);
        $query->bindParam(':id', $notif_id, PDO::PARAM_INT);
        $query->bindParam(':donor', $donorid, PDO::PARAM_INT);
        $query->execute();
        
        // Also update the blood request status for receiver
        $sql_req = "UPDATE tblbloodrequests SET Status = 'Approved' WHERE DonorID = :donor AND ReceiverID = :receiver";
        $query_req = $dbh->prepare($sql_req);
        $query_req->bindParam(':donor', $donorid, PDO::PARAM_INT);
        $query_req->bindParam(':receiver', $notif_data->ReceiverID, PDO::PARAM_INT);
        $query_req->execute();
        
        // Set donor as unavailable (not available for new requests)
        $sql_avail = "UPDATE tblblooddonars SET available = 0 WHERE id = :donor";
        $query_avail = $dbh->prepare($sql_avail);
        $query_avail->bindParam(':donor', $donorid, PDO::PARAM_INT);
        $query_avail->execute();
    }
}

if(isset($_POST['reject']) && isset($_POST['notif_id'])) {
    $notif_id = intval($_POST['notif_id']);
    
    // Get the notification to find the receiver
    $sql_get = "SELECT ReceiverID, DonorID FROM tbldonor_notifications WHERE id = :id AND DonorID = :donor";
    $query_get = $dbh->prepare($sql_get);
    $query_get->bindParam(':id', $notif_id, PDO::PARAM_INT);
    $query_get->bindParam(':donor', $donorid, PDO::PARAM_INT);
    $query_get->execute();
    $notif_data = $query_get->fetch(PDO::FETCH_OBJ);
    
    if($notif_data) {
        // Update notification status
        $sql = "UPDATE tbldonor_notifications SET Status = 'Rejected' WHERE id = :id AND DonorID = :donor";
        $query = $dbh->prepare($sql);
        $query->bindParam(':id', $notif_id, PDO::PARAM_INT);
        $query->bindParam(':donor', $donorid, PDO::PARAM_INT);
        $query->execute();
        
        // Also update the blood request status for receiver
        $sql_req = "UPDATE tblbloodrequests SET Status = 'Rejected' WHERE DonorID = :donor AND ReceiverID = :receiver";
        $query_req = $dbh->prepare($sql_req);
        $query_req->bindParam(':donor', $donorid, PDO::PARAM_INT);
        $query_req->bindParam(':receiver', $notif_data->ReceiverID, PDO::PARAM_INT);
        $query_req->execute();
    }
}

// Handle redonate request
if(isset($_POST['redonate'])) {
    // Set donor as available again for new requests
    $sql_redonate = "UPDATE tblblooddonars SET available = 1 WHERE id = :donor";
    $query_redonate = $dbh->prepare($sql_redonate);
    $query_redonate->bindParam(':donor', $donorid, PDO::PARAM_INT);
    $query_redonate->execute();
    
    // Refresh donor data
    $sql = "SELECT * FROM tblblooddonars WHERE id = :id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id', $donorid, PDO::PARAM_INT);
    $query->execute();
    $donor = $query->fetch(PDO::FETCH_OBJ);
}

// Get all notifications for this donor with receiver address
$sql_notif = "SELECT dn.*, tr.Address as ReceiverAddress FROM tbldonor_notifications dn 
              LEFT JOIN tblreceivers tr ON dn.ReceiverID = tr.id 
              WHERE dn.DonorID = :donor ORDER BY dn.CreatedAt DESC";
$query_notif = $dbh->prepare($sql_notif);
$query_notif->bindParam(':donor', $donorid, PDO::PARAM_INT);
$query_notif->execute();
$notifications = $query_notif->fetchAll(PDO::FETCH_OBJ);
$totalNotifications = $query_notif->rowCount();

// Get unread notifications count
$sql_unread = "SELECT COUNT(*) as unread FROM tbldonor_notifications WHERE DonorID = :donor AND Status = 'Unread'";
$query_unread = $dbh->prepare($sql_unread);
$query_unread->bindParam(':donor', $donorid, PDO::PARAM_INT);
$query_unread->execute();
$unreadResult = $query_unread->fetch(PDO::FETCH_OBJ);
$unreadCount = $unreadResult->unread;

// Get statistics
$sql_approved = "SELECT COUNT(*) as approved FROM tbldonor_notifications WHERE DonorID = :donor AND Status = 'Approved'";
$query_approved = $dbh->prepare($sql_approved);
$query_approved->bindParam(':donor', $donorid, PDO::PARAM_INT);
$query_approved->execute();
$approvedResult = $query_approved->fetch(PDO::FETCH_OBJ);
$approvedCount = $approvedResult->approved;

$sql_rejected = "SELECT COUNT(*) as rejected FROM tbldonor_notifications WHERE DonorID = :donor AND Status = 'Rejected'";
$query_rejected = $dbh->prepare($sql_rejected);
$query_rejected->bindParam(':donor', $donorid, PDO::PARAM_INT);
$query_rejected->execute();
$rejectedResult = $query_rejected->fetch(PDO::FETCH_OBJ);
$rejectedCount = $rejectedResult->rejected;

// Get urgent requests count
$sql_urgent = "SELECT COUNT(*) as urgent FROM tbldonor_notifications WHERE DonorID = :donor AND IsUrgent = 1";
$query_urgent = $dbh->prepare($sql_urgent);
$query_urgent->bindParam(':donor', $donorid, PDO::PARAM_INT);
$query_urgent->execute();
$urgentResult = $query_urgent->fetch(PDO::FETCH_OBJ);
$urgentCount = $urgentResult->urgent;

// Get donor's last donation time
$sql_lastdonation = "SELECT MAX(UpdatedAt) as LastDonationDate FROM tbldonor_notifications WHERE DonorID = :donor AND Status = 'Approved' ORDER BY UpdatedAt DESC LIMIT 1";
$query_lastdonation = $dbh->prepare($sql_lastdonation);
$query_lastdonation->bindParam(':donor', $donorid, PDO::PARAM_INT);
$query_lastdonation->execute();
$donationResult = $query_lastdonation->fetch(PDO::FETCH_OBJ);
$lastDonationDate = $donationResult->LastDonationDate;
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Management System | Donor Dashboard</title>
	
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
	<!-- //Custom-Files -->

	<!-- Web-Fonts -->
	<link href="//fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese" rel="stylesheet">
	<link href="//fonts.googleapis.com/css?family=Roboto+Condensed:300,300i,400,400i,700,700i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese" rel="stylesheet">
	<!-- //Web-Fonts -->

	<style>
		.stat-card {
			background: white;
			border-radius: 8px;
			padding: 20px;
			margin-bottom: 20px;
			box-shadow: 0 2px 8px rgba(0,0,0,0.1);
			border-left: 4px solid #e74c3c;
		}
		.stat-number {
			font-size: 2rem;
			font-weight: bold;
			color: #e74c3c;
		}
		.stat-label {
			color: #666;
			font-size: 0.9rem;
		}
		.notification-section {
			background: white;
			border-radius: 8px;
			padding: 25px;
			margin-bottom: 20px;
			box-shadow: 0 2px 8px rgba(0,0,0,0.1);
		}
		.notification-card {
			border-left: 4px solid #f39c12;
			padding: 20px;
			margin-bottom: 15px;
			background: #fffbf0;
			border-radius: 4px;
		}
		.notification-card.unread {
			border-left: 4px solid #e74c3c;
			background: #ffe8e8;
			font-weight: 500;
		}
		.notification-card.approved {
			border-left: 4px solid #27ae60;
			background: #e8f8f5;
		}
		.notification-card.rejected {
			border-left: 4px solid #c0392b;
			background: #fadbd8;
		}
		.receiver-info {
			margin: 15px 0;
		}
		.receiver-info-label {
			color: #666;
			font-size: 0.9rem;
			font-weight: 500;
		}
		.receiver-info-value {
			color: #333;
			font-weight: bold;
		}
		.blood-group-badge {
			display: inline-block;
			background: #e74c3c;
			color: white;
			padding: 5px 12px;
			border-radius: 15px;
			font-weight: bold;
			font-size: 0.85rem;
		}
		.status-badge {
			display: inline-block;
			padding: 5px 12px;
			border-radius: 15px;
			font-weight: bold;
			font-size: 0.85rem;
		}
		.status-badge.unread {
			background: #e74c3c;
			color: white;
		}
		.status-badge.read {
			background: #3498db;
			color: white;
		}
		.status-badge.approved {
			background: #27ae60;
			color: white;
		}
		.status-badge.rejected {
			background: #c0392b;
			color: white;
		}
		.urgent-badge {
			display: inline-block;
			background: #ff6b6b;
			color: white;
			padding: 5px 12px;
			border-radius: 15px;
			font-weight: bold;
			font-size: 0.85rem;
			margin-left: 10px;
			animation: pulse 2s infinite;
		}
		@keyframes pulse {
			0%, 100% {
				opacity: 1;
				transform: scale(1);
			}
			50% {
				opacity: 0.8;
				transform: scale(1.05);
			}
		}
		.btn-primary-custom {
			background: #e74c3c;
			border: none;
			color: white;
			margin-right: 5px;
		}
		.btn-primary-custom:hover {
			background: #c0392b;
			color: white;
		}
		.btn-approve {
			background: #27ae60;
			border: none;
			color: white;
		}
		.btn-approve:hover {
			background: #229954;
			color: white;
		}
		.btn-reject {
			background: #c0392b;
			border: none;
			color: white;
		}
		.btn-reject:hover {
			background: #a93226;
			color: white;
		}
		.message-text {
			background: white;
			padding: 12px;
			border-radius: 4px;
			margin: 10px 0;
			border-left: 3px solid #3498db;
		}
		.redonate-section {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			color: white;
			border-radius: 8px;
			padding: 30px;
			margin: 20px 0;
			box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
			text-align: center;
		}
		.redonate-section h5 {
			color: white;
			margin-bottom: 15px;
		}
		.redonate-section p {
			margin-bottom: 20px;
			font-size: 0.95rem;
		}
		.btn-redonate {
			background: #fff;
			color: #667eea;
			border: none;
			font-weight: bold;
			padding: 12px 30px;
			font-size: 1rem;
		}
		.btn-redonate:hover {
			background: #f0f0f0;
			color: #764ba2;
		}
	</style>

</head>

<body>
	<?php include('includes/header.php');?>

	<!-- Main Content -->
	<section class="about py-5">
		<div class="container">
			<!-- Welcome Message -->
			<div class="mb-4"><br><br>
				<h4 class="text-dark mb-3">Welcome, <?php echo htmlspecialchars($donor->FullName); ?></h4>
				<?php if($lastDonationDate) { ?>
					<p class="text-muted">
						<i class="fas fa-calendar-check mr-2" style="color: #27ae60;"></i>
						Last Donation: <strong><?php echo date('d M Y, h:i A', strtotime($lastDonationDate)); ?></strong>
					</p>
				<?php } else { ?>
					<p class="text-muted">
						<i class="fas fa-calendar-times mr-2" style="color: #f39c12;"></i>
						No donation history yet
					</p>
				<?php } ?>
			</div>

		<!-- Redonate Section (if donor is unavailable) -->
		<?php if($donor && $donor->available == 0) { ?>
			<div class="redonate-section">
				<h5>
					<i class="fas fa-heartbeat mr-2"></i>Thank you for your donation!
				</h5>
				<p style="color: #d5ff05; font-weight: bold;">You can donate blood again. Click below to make yourself available for re-donation.</p>
				<p style="color: #d5ff05; font-weight: bold;"><strong>Reminder:</strong> You can redonate your blood after 8 week.</p>
				<form method="post" action="#" style="display: inline;">
					<button type="submit" class="btn btn-redonate" name="redonate">
						<i class="fas fa-redo-alt mr-2"></i>Mark as Available for Re-donation
					</button>
				</form>
			</div>
		<?php } ?>

		<!-- Statistics Cards -->
		<div class="row mb-4">
			<div class="col-md-6 col-lg-3">
				<div class="stat-card">
					<i class="fas fa-bell" style="font-size: 2rem; color: #e74c3c; margin-bottom: 10px;"></i>
					<div class="stat-number"><?php echo (int)$totalNotifications; ?></div>
					<div class="stat-label">Total Requests</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-3">
				<div class="stat-card">
					<i class="fas fa-exclamation-circle" style="font-size: 2rem; color: #f39c12; margin-bottom: 10px;"></i>
					<div class="stat-number"><?php echo (int)$unreadCount; ?></div>
					<div class="stat-label">Unread Requests</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-3">
				<div class="stat-card">
					<i class="fas fa-check-circle" style="font-size: 2rem; color: #27ae60; margin-bottom: 10px;"></i>
					<div class="stat-number"><?php echo (int)$approvedCount; ?></div>
					<div class="stat-label">Approved</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-3">
				<div class="stat-card">
					<i class="fas fa-times-circle" style="font-size: 2rem; color: #c0392b; margin-bottom: 10px;"></i>
					<div class="stat-number"><?php echo (int)$rejectedCount; ?></div>
					<div class="stat-label">Rejected</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-3">
				<div class="stat-card" style="border-left: 4px solid #ff6b6b;">
					<i class="fas fa-exclamation-triangle" style="font-size: 2rem; color: #ff6b6b; margin-bottom: 10px;"></i>
					<div class="stat-number" style="color: #ff6b6b;"><?php echo (int)$urgentCount; ?></div>
					<div class="stat-label">Urgent Requests</div>
				</div>
			</div>
		</div>

			<!-- Notifications Section -->
			<div class="notification-section">
				<h5 class="mb-4">
					<i class="fas fa-bell mr-2" style="color: #e74c3c;"></i>
					Blood Requests
					<?php if($unreadCount > 0) { ?>
						<span class="badge badge-danger ml-2" style="font-size: 0.9rem;"><?php echo $unreadCount; ?> Unread</span>
					<?php } ?>
				</h5>

				<?php if($totalNotifications > 0) { ?>
					<?php foreach($notifications as $notif) { ?>
						<div class="notification-card <?php echo strtolower($notif->Status); ?>">
							<div class="row align-items-start">
								<div class="col-md-8">
									<!-- Receiver Info -->
									<div class="mb-3">
										<h6 class="font-weight-bold mb-2">
											Blood Request from <strong><?php echo htmlspecialchars($notif->ReceiverName); ?></strong>
										</h6>
										<span class="blood-group-badge"><?php echo htmlspecialchars($notif->BloodGroupRequested); ?> Blood</span>
										<span class="status-badge <?php echo strtolower($notif->Status); ?>" style="margin-left: 10px;">
											<?php echo htmlspecialchars($notif->Status); ?>
										</span>
										<?php if(isset($notif->IsUrgent) && $notif->IsUrgent == 1) { ?>
											<span class="urgent-badge">
												<i class="fas fa-exclamation-triangle mr-1"></i>URGENT
											</span>
										<?php } ?>
									</div>

									<!-- Receiver Contact Details -->
									<div class="receiver-info">
										<div class="receiver-info-label">
											<i class="fas fa-phone mr-2" style="color: #27ae60;"></i>Phone
										</div>
										<div class="receiver-info-value"><?php echo htmlspecialchars($notif->ReceiverPhone); ?></div>
									</div>

									<div class="receiver-info">
										<div class="receiver-info-label">
											<i class="fas fa-envelope mr-2" style="color: #27ae60;"></i>Email
										</div>
										<div class="receiver-info-value"><?php echo htmlspecialchars($notif->ReceiverEmail); ?></div>
									</div>

									<div class="receiver-info">
										<div class="receiver-info-label">
											<i class="fas fa-map-marker-alt mr-2" style="color: #e74c3c;"></i>Location
										</div>
										<div class="receiver-info-value"><?php echo htmlspecialchars($notif->ReceiverAddress); ?></div>
									</div>

									<!-- Message -->
									<?php if(!empty($notif->Message)) { ?>
										<div class="receiver-info">
											<div class="receiver-info-label">
												<i class="fas fa-comment mr-2" style="color: #27ae60;"></i>Message
											</div>
											<div class="message-text"><?php echo htmlspecialchars($notif->Message); ?></div>
										</div>
									<?php } ?>

									<!-- Request Date -->
									<div class="receiver-info">
										<div class="receiver-info-label">
											<i class="fas fa-calendar mr-2" style="color: #27ae60;"></i>Requested On
										</div>
										<div class="receiver-info-value"><?php echo date('d M Y, h:i A', strtotime($notif->CreatedAt)); ?></div>
									</div>

									<!-- Last Donation Time -->
									<?php if($lastDonationDate) { ?>
										<div class="receiver-info">
											<div class="receiver-info-label">
												<i class="fas fa-history mr-2" style="color: #e74c3c;"></i>Your Last Donation
											</div>
											<div class="receiver-info-value"><?php echo date('d M Y, h:i A', strtotime($lastDonationDate)); ?></div>
										</div>
									<?php } ?>
								</div>

								<div class="col-md-4">
									<?php if($notif->Status == 'Unread') { ?>
										<form method="post" action="#" style="display: inline;">
											<input type="hidden" name="notif_id" value="<?php echo $notif->id; ?>">
											<button type="submit" class="btn btn-approve btn-sm btn-block mb-2" name="approve">
												<i class="fas fa-check mr-1"></i>Approve
											</button>
											<button type="submit" class="btn btn-reject btn-sm btn-block mb-2" name="reject">
												<i class="fas fa-times mr-1"></i>Reject
											</button>
											<button type="submit" class="btn btn-secondary btn-sm btn-block" name="mark_read">
												<i class="fas fa-check-double mr-1"></i>Mark Read
											</button>
										</form>
									<?php } elseif($notif->Status == 'Read') { ?>
										<form method="post" action="#" style="display: inline;">
											<input type="hidden" name="notif_id" value="<?php echo $notif->id; ?>">
											<button type="submit" class="btn btn-approve btn-sm btn-block mb-2" name="approve">
												<i class="fas fa-check mr-1"></i>Approve
											</button>
											<button type="submit" class="btn btn-reject btn-sm btn-block" name="reject">
												<i class="fas fa-times mr-1"></i>Reject
											</button>
										</form>
									<?php } ?>
								</div>
							</div>
						</div>
					<?php } ?>
				<?php } else { ?>
					<div class="alert alert-info">
						<i class="fas fa-info-circle mr-2"></i>
						No blood requests yet. You will see requests here when receivers request blood from you.
					</div>
				<?php } ?>
			</div>

			<!-- Action Buttons -->
			<div class="notification-section text-center">
				<a href="profile.php" class="btn btn-primary-custom">
					<i class="fas fa-edit mr-2"></i>Edit Profile
				</a>
				<a href="change-password.php" class="btn btn-primary-custom">
					<i class="fas fa-key mr-2"></i>Change Password
				</a>
				<a href="logout.php" class="btn btn-secondary">
					<i class="fas fa-sign-out-alt mr-2"></i>Logout
				</a>
			</div>
		</div>
	</section>

	<?php include('includes/footer.php');?>

	<!-- Js files -->
	<script src="js/jquery-2.2.3.min.js"></script>
	<script src="js/responsiveslides.min.js"></script>
	<script>
		$(function () {
			$("#slider4").responsiveSlides({
				auto: true,
				pager: true,
				nav: true,
				speed: 1000,
				namespace: "callbacks"
			});
		});
	</script>
	<script src="js/fixed-nav.js"></script>
	<script src="js/SmoothScroll.min.js"></script>
	<script src="js/move-top.js"></script>
	<script src="js/easing.js"></script>
	<script src="js/medic.js"></script>
	<script src="js/bootstrap.js"></script>

</body>

</html>
