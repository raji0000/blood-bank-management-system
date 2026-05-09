<?php 
session_start();
error_reporting(0);
include('includes/config.php');

// Check if receiver is logged in
if(!isset($_SESSION['receivid']) || $_SESSION['usertype'] != 'receiver') {
    header("Location: login-receiver.php");
    exit();
}

$receivid = $_SESSION['receivid'];
$message = '';

// Get receiver details
$sql = "SELECT * FROM tblreceivers WHERE id = :id";
$query = $dbh->prepare($sql);
$query->bindParam(':id', $receivid, PDO::PARAM_INT);
$query->execute();
$receiver = $query->fetch(PDO::FETCH_OBJ);

if(isset($_POST['update'])) {
    $fullname = trim($_POST['fullname']);
    $mobile = trim($_POST['mobileno']);
    $gender = trim($_POST['gender']);
    $address = trim($_POST['address']);
    $reason = trim($_POST['reason']);

    $sql = "UPDATE tblreceivers SET FullName=:fullname, MobileNumber=:mobile, Gender=:gender, Address=:address, ReasonForBlood=:reason WHERE id=:id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':fullname', $fullname, PDO::PARAM_STR);
    $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
    $query->bindParam(':gender', $gender, PDO::PARAM_STR);
    $query->bindParam(':address', $address, PDO::PARAM_STR);
    $query->bindParam(':reason', $reason, PDO::PARAM_STR);
    $query->bindParam(':id', $receivid, PDO::PARAM_INT);
    
    if($query->execute()) {
        $message = "Profile updated successfully!";
        // Refresh data
        $sql = "SELECT * FROM tblreceivers WHERE id = :id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':id', $receivid, PDO::PARAM_INT);
        $query->execute();
        $receiver = $query->fetch(PDO::FETCH_OBJ);
    } else {
        $message = "Error updating profile!";
    }
}
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Management System | Edit Profile</title>
	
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
		.form-section {
			background: white;
			border-radius: 8px;
			padding: 30px;
			margin-bottom: 30px;
			box-shadow: 0 2px 8px rgba(0,0,0,0.1);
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
	</style>

</head>

<body>
	<?php include('includes/header.php');?>

	<!-- Page Header -->
	<div class="page-header">
		<div class="container">
			<h3 class="mb-0">
				<i class="fas fa-user-edit mr-2"></i>
				Edit Profile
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
				<li class="breadcrumb-item active" aria-current="page">Edit Profile</li>
			</ol>
		</div>
	</div>

	<!-- Main Content -->
	<section class="about py-5">
		<div class="container">
			<div style="max-width: 600px; margin: 0 auto;">
				<?php if(!empty($message)) { ?>
					<div class="alert alert-success alert-dismissible fade show" role="alert">
						<i class="fas fa-check-circle mr-2"></i>
						<?php echo $message; ?>
						<button type="button" class="close" data-dismiss="alert" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
				<?php } ?>

				<div class="form-section">
					<h5 class="mb-4">
						<i class="fas fa-user-circle mr-2" style="color: #27ae60;"></i>
						Update Your Profile
					</h5>

					<form method="post" action="#" name="updateprofile">
						<div class="form-group">
							<label>Full Name</label>
							<input type="text" class="form-control" name="fullname" value="<?php echo htmlspecialchars($receiver->FullName); ?>" required="">
						</div>

						<div class="form-row">
							<div class="form-group col-md-6">
								<label>Mobile Number</label>
								<input type="text" class="form-control" name="mobileno" value="<?php echo htmlspecialchars($receiver->MobileNumber); ?>" maxlength="10" required="">
							</div>
							<div class="form-group col-md-6">
								<label>Gender</label>
								<select class="form-control" name="gender" required="">
									<option value="">Select Gender</option>
									<option value="Male" <?php if($receiver->Gender == 'Male') echo 'selected'; ?>>Male</option>
									<option value="Female" <?php if($receiver->Gender == 'Female') echo 'selected'; ?>>Female</option>
									<option value="Other" <?php if($receiver->Gender == 'Other') echo 'selected'; ?>>Other</option>
								</select>
							</div>
						</div>

						<div class="form-group">
							<label>Address</label>
							<textarea class="form-control" name="address" rows="3" required=""><?php echo htmlspecialchars($receiver->Address); ?></textarea>
						</div>

						<div class="form-group">
							<label>Reason for Blood Requirement</label>
							<textarea class="form-control" name="reason" rows="3" required=""><?php echo htmlspecialchars($receiver->ReasonForBlood); ?></textarea>
						</div>

						<div class="form-group">
							<label class="text-muted">
								<i class="fas fa-info-circle mr-2"></i>
								Blood Group: <strong><?php echo htmlspecialchars($receiver->BloodGroup); ?></strong> (Cannot be changed)
							</label>
						</div>

						<button type="submit" class="btn btn-primary-custom btn-block mb-2" name="update">
							<i class="fas fa-save mr-2"></i>Save Changes
						</button>
						<a href="receiver-dashboard.php" class="btn btn-secondary btn-block">
							<i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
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
