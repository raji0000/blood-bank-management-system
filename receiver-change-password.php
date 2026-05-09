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
$error = '';

// Get receiver details
$sql = "SELECT * FROM tblreceivers WHERE id = :id";
$query = $dbh->prepare($sql);
$query->bindParam(':id', $receivid, PDO::PARAM_INT);
$query->execute();
$receiver = $query->fetch(PDO::FETCH_OBJ);

if(isset($_POST['update'])) {
    $oldpassword = md5($_POST['oldpassword']);
    $newpassword = $_POST['newpassword'];
    $confirmpassword = $_POST['confirmpassword'];

    // Check if old password is correct
    if($oldpassword != $receiver->Password) {
        $error = "Old password is incorrect!";
    } elseif(empty($newpassword)) {
        $error = "New password cannot be empty!";
    } elseif($newpassword != $confirmpassword) {
        $error = "New password and confirm password do not match!";
    } elseif(strlen($newpassword) < 6) {
        $error = "Password must be at least 6 characters!";
    } elseif(!preg_match("/(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/", $newpassword)) {
        $error = "Password must contain uppercase, lowercase, and numbers!";
    } else {
        $hashedPassword = md5($newpassword);
        $sql = "UPDATE tblreceivers SET Password=:password WHERE id=:id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
        $query->bindParam(':id', $receivid, PDO::PARAM_INT);
        
        if($query->execute()) {
            $message = "Password changed successfully!";
        } else {
            $error = "Error changing password!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Management System | Change Password</title>
	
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
				<i class="fas fa-key mr-2"></i>
				Change Password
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
				<li class="breadcrumb-item active" aria-current="page">Change Password</li>
			</ol>
		</div>
	</div>

	<!-- Main Content -->
	<section class="about py-5">
		<div class="container">
			<div style="max-width: 600px; margin: 0 auto;">
				<?php if(!empty($error)) { ?>
					<div class="alert alert-danger alert-dismissible fade show" role="alert">
						<i class="fas fa-exclamation-circle mr-2"></i>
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

				<div class="form-section">
					<h5 class="mb-4">
						<i class="fas fa-lock mr-2" style="color: #27ae60;"></i>
						Update Your Password
					</h5>

					<form method="post" action="#" name="changepassword">
						<div class="form-group">
							<label>Current Password</label>
							<input type="password" class="form-control" name="oldpassword" placeholder="Enter your current password" required="">
						</div>

						<div class="form-group">
							<label>New Password</label>
							<input type="password" class="form-control" name="newpassword" placeholder="Enter new password" required="">
							<small class="form-text text-muted">Must contain uppercase, lowercase, and numbers (6-20 characters)</small>
						</div>

						<div class="form-group">
							<label>Confirm New Password</label>
							<input type="password" class="form-control" name="confirmpassword" placeholder="Confirm new password" required="">
						</div>

						<button type="submit" class="btn btn-primary-custom btn-block mb-2" name="update">
							<i class="fas fa-save mr-2"></i>Change Password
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
