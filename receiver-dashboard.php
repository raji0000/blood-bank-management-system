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
$email = $_SESSION['login'];

// Get receiver details
$sql = "SELECT * FROM tblreceivers WHERE id = :id";
$query = $dbh->prepare($sql);
$query->bindParam(':id', $receivid, PDO::PARAM_INT);
$query->execute();
$receiver = $query->fetch(PDO::FETCH_OBJ);

// Check if receiver exists
if(!$receiver) {
    $_SESSION = array();
    session_destroy();
    header("Location: login-receiver.php");
    exit();
}

// Get blood requests made by this receiver
$sql2 = "SELECT * FROM tblbloodrequests WHERE ReceiverID = :receivid ORDER BY CreatedAt DESC";
$query2 = $dbh->prepare($sql2);
$query2->bindParam(':receivid', $receivid, PDO::PARAM_INT);
$query2->execute();
$requests = $query2->fetchAll(PDO::FETCH_OBJ);
$totalRequests = $query2->rowCount();

// Get available donors matching receiver's blood group
$sql3 = "SELECT * FROM tblblooddonars WHERE BloodGroup = :bloodgroup AND status = 1 LIMIT 5";
$query3 = $dbh->prepare($sql3);
$query3->bindParam(':bloodgroup', $receiver->BloodGroup, PDO::PARAM_STR);
$query3->execute();
$availableDonors = $query3->fetchAll(PDO::FETCH_OBJ);
$totalDonors = $query3->rowCount();
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Management System | Receiver Dashboard</title>
	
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
			border-left: 4px solid #27ae60;
		}
		.stat-number {
			font-size: 2rem;
			font-weight: bold;
			color: #27ae60;
		}
		.stat-label {
			color: #666;
			font-size: 0.9rem;
		}
		.profile-section {
			background: white;
			border-radius: 8px;
			padding: 25px;
			margin-bottom: 20px;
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
		.request-item {
			border-left: 4px solid #27ae60;
			padding: 15px;
			margin-bottom: 10px;
			background: #f9f9f9;
			border-radius: 4px;
		}
		.donor-card {
			background: white;
			border: 1px solid #ddd;
			border-radius: 8px;
			padding: 15px;
			margin-bottom: 15px;
			text-align: center;
		}
		.donor-card .blood-group {
			font-size: 2rem;
			font-weight: bold;
			color: #e74c3c;
			margin: 10px 0;
		}
		.page-title {
			font-size: 2rem;
			font-weight: bold;
			color: #27ae60;
			margin-bottom: 20px;
		}
		a[href="receiver-dashboard.php"] h4:hover {
			text-decoration: underline;
			cursor: pointer;
		}
	</style>

</head>

<body>
	<?php include('includes/header.php');?>

	<!-- Main Content -->
	<section class="about py-5">
		<div class="container">
			<!-- Dashboard Link Section -->
			<div class="mb-4">
				<a href="receiver-dashboard.php" style="text-decoration: none; color: #27ae60;">
					<h4 class="text-dark mb-3"><br><br>
						<i class="fas fa-hospital-user mr-2"></i>
						Blood Receiver Dashboard
					</h4>
				</a>
				<p class="text-muted mb-3">Welcome, <?php echo htmlspecialchars($receiver->FullName); ?></p>
			</div>

			<!-- Statistics Cards -->
			<div class="row mb-4">
				<div class="col-md-6 col-lg-3">
					<div class="stat-card">
						<i class="fas fa-hand-holding-heart" style="font-size: 2rem; color: #27ae60; margin-bottom: 10px;"></i>
						<div class="stat-number"><?php echo (int)$totalRequests; ?></div>
						<div class="stat-label">Blood Requests Made</div>
					</div>
				</div>
				<div class="col-md-6 col-lg-3">
					<div class="stat-card">
						<i class="fas fa-tint" style="font-size: 2rem; color: #e74c3c; margin-bottom: 10px;"></i>
						<div class="stat-number"><?php echo htmlspecialchars($receiver->BloodGroup); ?></div>
						<div class="stat-label">Your Blood Group</div>
					</div>
				</div>
				<div class="col-md-6 col-lg-3">
					<div class="stat-card">
						<i class="fas fa-users" style="font-size: 2rem; color: #3498db; margin-bottom: 10px;"></i>
						<div class="stat-number"><?php echo (int)$totalDonors; ?></div>
						<div class="stat-label">Available Donors</div>
					</div>
				</div>
				<div class="col-md-6 col-lg-3">
					<div class="stat-card">
						<i class="fas fa-map-marker-alt" style="font-size: 2rem; color: #f39c12; margin-bottom: 10px;"></i>
						<div class="stat-number"><?php echo htmlspecialchars($receiver->Age); ?></div>
						<div class="stat-label">Your Age</div>
					</div>
				</div>
			</div>

			<div class="row">
				<!-- Profile Section -->
				<div class="col-lg-4">
					<div class="profile-section">
						<h5 class="mb-3">
							<i class="fas fa-user-circle mr-2" style="color: #27ae60;"></i>
							My Profile
						</h5>
						<div class="mb-3">
							<label class="text-muted small">Full Name</label>
							<p class="font-weight-bold"><?php echo htmlspecialchars($receiver->FullName); ?></p>
						</div>
						<div class="mb-3">
							<label class="text-muted small">Email</label>
							<p class="font-weight-bold"><?php echo htmlspecialchars($receiver->EmailId); ?></p>
						</div>
						<div class="mb-3">
							<label class="text-muted small">Mobile Number</label>
							<p class="font-weight-bold"><?php echo htmlspecialchars($receiver->MobileNumber); ?></p>
						</div>
						<div class="mb-3">
							<label class="text-muted small">Gender</label>
							<p class="font-weight-bold"><?php echo htmlspecialchars($receiver->Gender); ?></p>
						</div>
						<div class="mb-3">
							<label class="text-muted small">Address</label>
							<p class="font-weight-bold"><?php echo htmlspecialchars($receiver->Address); ?></p>
						</div>
						<div class="mb-3">
							<label class="text-muted small">Blood Group Required</label>
							<p class="font-weight-bold" style="color: #e74c3c; font-size: 1.3rem;">
								<?php echo htmlspecialchars($receiver->BloodGroup); ?>
							</p>
						</div>
						<div class="mb-3">
							<label class="text-muted small">Reason for Blood</label>
							<p><?php echo htmlspecialchars($receiver->ReasonForBlood); ?></p>
						</div>
						<a href="receiver-profile.php" class="btn btn-primary-custom w-100 mb-2">
							<i class="fas fa-edit mr-2"></i>Edit Profile
						</a>
						<a href="receiver-change-password.php" class="btn btn-primary-custom w-100">
							<i class="fas fa-key mr-2"></i>Change Password
						</a>
					</div>
				</div>

				<!-- Main Content Area -->
				<div class="col-lg-8">
					<!-- Make Blood Request Section -->
					<div class="profile-section">
						<h5 class="mb-3">
							<i class="fas fa-hand-holding-heart mr-2" style="color: #27ae60;"></i>
							Request Blood
						</h5>
						<p class="text-muted">Search for donors who can help you with <?php echo htmlspecialchars($receiver->BloodGroup); ?> blood</p>
						<a href="search-blood-donors.php" class="btn btn-primary-custom mb-3">
							<i class="fas fa-search mr-2"></i>Search Donor
						</a>
						<hr>
						<h6 class="mt-3 mb-3">Available Donors for <?php echo htmlspecialchars($receiver->BloodGroup); ?> Blood</h6>
						<?php if($totalDonors > 0) { ?>
							<div class="row">
								<?php foreach($availableDonors as $donor) { ?>
									<div class="col-md-6">
										<div class="donor-card">
											<div class="blood-group"><?php echo htmlspecialchars($donor->BloodGroup); ?></div>
											<p class="font-weight-bold mb-1"><?php echo htmlspecialchars($donor->FullName); ?></p>
											<p class="text-muted small"><?php echo htmlspecialchars($donor->Age); ?> years, <?php echo htmlspecialchars($donor->Gender); ?></p>
											<p class="text-muted small"><i class="fas fa-phone mr-1"></i><?php echo htmlspecialchars($donor->MobileNumber); ?></p>
											<a href="contact-donor.php?id=<?php echo $donor->id; ?>" class="btn btn-sm btn-primary-custom w-100">
												<i class="fas fa-envelope mr-2"></i>Send Message
											</a>
											<p class="text-muted small mt-2 mb-0"><i class="fas fa-map-marker-alt mr-1" style="color: #e74c3c;"></i><?php echo htmlspecialchars($donor->Address); ?></p>
										</div>
									</div>
								<?php } ?>
							</div>
							<p class="text-muted small mt-3">Showing 5 out of available donors. <a href="search-blood-donors.php">View all donors</a></p>
						<?php } else { ?>
							<div class="alert alert-info">
								<i class="fas fa-info-circle mr-2"></i>
								No donors with <?php echo htmlspecialchars($receiver->BloodGroup); ?> blood group are currently available.
							</div>
						<?php } ?>
					</div>

					<!-- Recent Requests Section -->
					<div class="profile-section">
						<h5 class="mb-3">
							<i class="fas fa-history mr-2" style="color: #27ae60;"></i>
							Your Blood Requests
						</h5>
						<?php if($totalRequests > 0) { ?>
							<?php foreach($requests as $request) { 
								$statusClass = '';
								$statusText = '';
								if($request->Status == 'Pending') {
									$statusClass = 'badge badge-warning';
									$statusText = 'Pending';
								} elseif($request->Status == 'Approved') {
									$statusClass = 'badge badge-success';
									$statusText = 'Approved';
								} elseif($request->Status == 'Rejected') {
									$statusClass = 'badge badge-danger';
									$statusText = 'Rejected';
								} elseif($request->Status == 'Completed') {
									$statusClass = 'badge badge-info';
									$statusText = 'Completed';
								}
							?>
								<div class="request-item">
									<div class="row align-items-center">
										<div class="col-md-8">
											<p class="mb-1 font-weight-bold"><?php echo htmlspecialchars($request->BloodGroup); ?> Blood Request</p>
											<p class="text-muted mb-0 small">Requested on: <?php echo date('d M Y', strtotime($request->CreatedAt)); ?></p>
										</div>
										<div class="col-md-4 text-right">
											<span class="<?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
										</div>
									</div>
								</div>
							<?php } ?>
						<?php } else { ?>
							<div class="alert alert-info">
								<i class="fas fa-info-circle mr-2"></i>
								You haven't made any blood requests yet. <a href="search-blood-donors.php">Make your first request</a>
							</div>
						<?php } ?>
					</div>
				</div>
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
