<?php 
session_start();
error_reporting(0);
include('includes/config.php');

if(!isset($_GET['id'])) {
    header("Location: search-blood-donors.php");
    exit();
}

$donorid = intval($_GET['id']);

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
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Management System | Donor Profile</title>
	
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
		.profile-section {
			background: white;
			border-radius: 8px;
			padding: 30px;
			margin-bottom: 30px;
			box-shadow: 0 2px 8px rgba(0,0,0,0.1);
		}
		.donor-header {
			background: linear-gradient(135deg, #e74c3c, #c0392b);
			color: white;
			padding: 40px 0;
			margin-bottom: 30px;
			border-radius: 8px;
		}
		.blood-group-badge {
			display: inline-block;
			background: white;
			color: #e74c3c;
			padding: 15px 25px;
			border-radius: 8px;
			font-weight: bold;
			font-size: 1.3rem;
			margin-bottom: 15px;
		}
		.info-row {
			border-bottom: 1px solid #eee;
			padding: 15px 0;
		}
		.info-row:last-child {
			border-bottom: none;
		}
		.info-label {
			color: #666;
			font-weight: 500;
			margin-bottom: 5px;
		}
		.info-value {
			color: #333;
			font-weight: bold;
			font-size: 1.1rem;
		}
		.page-header {
			background: linear-gradient(135deg, #e74c3c, #c0392b);
			color: white;
			padding: 30px 0;
			margin-bottom: 30px;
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
	</style>

</head>

<body>
	<?php include('includes/header.php');?>

	<!-- Page Header -->
	<div class="page-header">
		<div class="container">
			<h3 class="mb-0">
				<i class="fas fa-user-check mr-2"></i>
				Donor Profile
			</h3>
		</div>
	</div>

	<!-- Breadcrumb -->
	<div class="breadcrumb-agile">
		<div aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item">
					<a href="search-blood-donors.php">Search Donors</a>
				</li>
				<li class="breadcrumb-item active" aria-current="page">Donor Profile</li>
			</ol>
		</div>
	</div>

	<!-- Main Content -->
	<section class="about py-5">
		<div class="container">
			<div style="max-width: 700px; margin: 0 auto;">
				<!-- Donor Header -->
				<div class="donor-header">
					<div class="blood-group-badge"><?php echo htmlspecialchars($donor->BloodGroup); ?></div>
					<h3 class="mb-2"><?php echo htmlspecialchars($donor->FullName); ?></h3>
					<p class="mb-0">Blood Donor</p>
				</div>

				<!-- Donor Information Card -->
				<div class="profile-section">
					<h5 class="mb-4">
						<i class="fas fa-info-circle mr-2" style="color: #e74c3c;"></i>
						Personal Information
					</h5>

					<div class="info-row">
						<div class="info-label">
							<i class="fas fa-birthday-cake mr-2" style="color: #27ae60;"></i>Age
						</div>
						<div class="info-value"><?php echo htmlspecialchars($donor->Age); ?> years old</div>
					</div>

					<div class="info-row">
						<div class="info-label">
							<i class="fas fa-venus-mars mr-2" style="color: #27ae60;"></i>Gender
						</div>
						<div class="info-value"><?php echo htmlspecialchars($donor->Gender); ?></div>
					</div>

					<div class="info-row">
						<div class="info-label">
							<i class="fas fa-tint mr-2" style="color: #e74c3c;"></i>Blood Group
						</div>
						<div class="info-value" style="color: #e74c3c;"><?php echo htmlspecialchars($donor->BloodGroup); ?></div>
					</div>

					<div class="info-row">
						<div class="info-label">
							<i class="fas fa-map-marker-alt mr-2" style="color: #27ae60;"></i>Address
						</div>
						<div class="info-value"><?php echo htmlspecialchars($donor->Address); ?></div>
					</div>

					<div class="info-row">
						<div class="info-label">
							<i class="fas fa-phone mr-2" style="color: #27ae60;"></i>Mobile Number
						</div>
						<div class="info-value"><?php echo htmlspecialchars($donor->MobileNumber); ?></div>
					</div>

					<div class="info-row">
						<div class="info-label">
							<i class="fas fa-envelope mr-2" style="color: #27ae60;"></i>Email
						</div>
						<div class="info-value"><?php echo htmlspecialchars($donor->EmailId); ?></div>
					</div>

					<?php if(!empty($donor->Message)) { ?>
					<div class="info-row">
						<div class="info-label">
							<i class="fas fa-note-sticky mr-2" style="color: #27ae60;"></i>Message
						</div>
						<div class="info-value"><?php echo htmlspecialchars($donor->Message); ?></div>
					</div>
					<?php } ?>
				</div>

				<!-- Action Buttons -->
				<?php if(isset($_SESSION['receivid']) && !empty($_SESSION['receivid'])) { ?>
					<div class="profile-section text-center">
						<a href="contact-donor.php?id=<?php echo $donor->id; ?>" class="btn btn-primary-custom btn-lg">
							<i class="fas fa-envelope mr-2"></i>Send Blood Request
						</a>
					</div>
				<?php } else { ?>
					<div class="profile-section text-center">
						<p class="text-muted">
							<i class="fas fa-info-circle mr-2"></i>
							<a href="login-receiver.php">Login as Receiver</a> to send a blood request to this donor.
						</p>
					</div>
				<?php } ?>

				<!-- Back Button -->
				<div style="margin-top: 20px;">
					<a href="search-blood-donors.php" class="btn btn-secondary">
						<i class="fas fa-arrow-left mr-2"></i>Back to Search
					</a>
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
