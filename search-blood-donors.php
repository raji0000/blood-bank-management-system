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

$donors = array();
$searchBloodGroup = '';

// Handle search
if(isset($_POST['search'])) {
    $searchBloodGroup = trim($_POST['bloodgroup']);
    
    if(!empty($searchBloodGroup)) {
        $sql = "SELECT * FROM tblblooddonars WHERE BloodGroup = :bloodgroup AND status = 1 ORDER BY FullName ASC";
        $query = $dbh->prepare($sql);
        $query->bindParam(':bloodgroup', $searchBloodGroup, PDO::PARAM_STR);
        $query->execute();
        $donors = $query->fetchAll(PDO::FETCH_OBJ);
    }
}

// Get all blood groups
$sql = "SELECT DISTINCT BloodGroup FROM tblbloodgroup ORDER BY BloodGroup ASC";
$query = $dbh->prepare($sql);
$query->execute();
$bloodGroups = $query->fetchAll(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Management System | Search Blood Donors</title>
	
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
		.search-section {
			background: white;
			border-radius: 8px;
			padding: 30px;
			margin-bottom: 30px;
			box-shadow: 0 2px 8px rgba(0,0,0,0.1);
		}
		.donor-card {
			background: white;
			border: 1px solid #ddd;
			border-radius: 8px;
			padding: 20px;
			margin-bottom: 20px;
			transition: all 0.3s ease;
		}
		.donor-card:hover {
			box-shadow: 0 4px 12px rgba(0,0,0,0.15);
			transform: translateY(-2px);
		}
		.blood-group-badge {
			display: inline-block;
			background: #e74c3c;
			color: white;
			padding: 8px 15px;
			border-radius: 20px;
			font-weight: bold;
			font-size: 1.1rem;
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
		.donor-info {
			margin: 15px 0;
		}
		.info-label {
			color: #666;
			font-size: 0.9rem;
			font-weight: 500;
		}
		.info-value {
			color: #333;
			font-weight: bold;
		}
	</style>

</head>

<body>
	<?php include('includes/header.php');?>

	<!-- Breadcrumb -->
	<div class="breadcrumb-agile">
		<div aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item">
					<a href="receiver-dashboard.php">Dashboard</a>
				</li>
				<li class="breadcrumb-item active" aria-current="page">Search Donors</li>
			</ol>
		</div>
	</div>

	<!-- Main Content -->
	<section class="about py-5">
		<div class="container">
			<!-- Dashboard Link Section -->
			<div class="mb-4">
				<a href="receiver-dashboard.php" style="text-decoration: none; color: #27ae60;">
					<h4 class="text-dark mb-3">
						<i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
					</h4>
				</a>
			</div>

			<!-- Search Section -->
			<div class="search-section">
				<h5 class="mb-4">
					<i class="fas fa-filter mr-2" style="color: #27ae60;"></i>
					Filter Donors by Blood Group
				</h5>

				<form method="post" action="#" name="searchform">
					<div class="row align-items-end">
						<div class="col-md-6">
							<div class="form-group">
								<label>Select Blood Group</label>
								<select class="form-control" name="bloodgroup" required="">
									<option value="">-- Select Blood Group --</option>
									<?php foreach($bloodGroups as $bg) { ?>
										<option value="<?php echo htmlspecialchars($bg->BloodGroup); ?>" <?php if($searchBloodGroup == $bg->BloodGroup) echo 'selected'; ?>>
											<?php echo htmlspecialchars($bg->BloodGroup); ?>
										</option>
									<?php } ?>
								</select>
							</div>
						</div>
						<div class="col-md-6">
							<button type="submit" class="btn btn-primary-custom btn-block" name="search">
								<i class="fas fa-search mr-2"></i>Search Donors
							</button>
						</div>
					</div>
				</form>
			</div>

			<!-- Quick Select Your Blood Group -->
			<div class="search-section">
				<h6 class="mb-3">
					<i class="fas fa-tint mr-2" style="color: #e74c3c;"></i>
					Your Blood Group: <strong><?php echo htmlspecialchars($receiver->BloodGroup); ?></strong>
				</h6>
				<form method="post" action="#" name="quicksearch" style="margin: 0;">
					<input type="hidden" name="bloodgroup" value="<?php echo htmlspecialchars($receiver->BloodGroup); ?>">
					<button type="submit" class="btn btn-primary-custom" name="search">
						<i class="fas fa-heartbeat mr-2"></i>Search <?php echo htmlspecialchars($receiver->BloodGroup); ?> Donors
					</button>
				</form>
			</div>

			<!-- Results Section -->
			<?php if(isset($_POST['search'])) { ?>
				<div class="search-section">
					<h5 class="mb-4">
						<i class="fas fa-list mr-2" style="color: #27ae60;"></i>
						Search Results
					</h5>

					<?php if(count($donors) > 0) { ?>
						<p class="text-muted mb-4">Found <strong><?php echo count($donors); ?></strong> donor(s) with <?php echo htmlspecialchars($searchBloodGroup); ?> blood group</p>

						<?php foreach($donors as $donor) { ?>
							<div class="donor-card">
								<div class="row align-items-center">
									<div class="col-md-8">
										<div class="mb-2">
											<span class="blood-group-badge"><?php echo htmlspecialchars($donor->BloodGroup); ?></span>
										</div>
										<h6 class="font-weight-bold mb-3"><?php echo htmlspecialchars($donor->FullName); ?></h6>

										<div class="row">
											<div class="col-md-6">
												<div class="donor-info">
													<div class="info-label">
														<i class="fas fa-birthday-cake mr-2" style="color: #27ae60;"></i>Age
													</div>
													<div class="info-value"><?php echo htmlspecialchars($donor->Age); ?> years</div>
												</div>

												<div class="donor-info">
													<div class="info-label">
														<i class="fas fa-venus-mars mr-2" style="color: #27ae60;"></i>Gender
													</div>
													<div class="info-value"><?php echo htmlspecialchars($donor->Gender); ?></div>
												</div>
											</div>

											<div class="col-md-6">
												<div class="donor-info">
													<div class="info-label">
														<i class="fas fa-phone mr-2" style="color: #27ae60;"></i>Mobile
													</div>
													<div class="info-value"><?php echo htmlspecialchars($donor->MobileNumber); ?></div>
												</div>

												<div class="donor-info">
													<div class="info-label">
														<i class="fas fa-map-marker-alt mr-2" style="color: #27ae60;"></i>Location
													</div>
													<div class="info-value"><?php echo htmlspecialchars(substr($donor->Address, 0, 30)); ?>...</div>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-4 text-right">
										<a href="donor-details.php?id=<?php echo $donor->id; ?>&receiver=<?php echo $receivid; ?>" class="btn btn-primary-custom btn-block mb-2">
											<i class="fas fa-eye mr-2"></i>View Profile
										</a>
										<a href="contact-donor.php?id=<?php echo $donor->id; ?>" class="btn btn-success btn-block">
											<i class="fas fa-envelope mr-2"></i>Send Request
										</a>
									</div>
								</div>
							</div>
						<?php } ?>
					<?php } else { ?>
						<div class="alert alert-info">
							<i class="fas fa-info-circle mr-2"></i>
							No donors found with <?php echo htmlspecialchars($searchBloodGroup); ?> blood group. Please try another blood group or contact us for more information.
						</div>
					<?php } ?>
				</div>
			<?php } ?>

			<!-- Back Button -->
			<div style="margin-top: 20px;">
				<a href="receiver-dashboard.php" class="btn btn-secondary">
					<i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
				</a>
			</div>
		</div>
	</section>

	<?php include('includes/footer.php');?>

	<!-- Js files -->
	<script src="js/jquery-2.2.3.min.js"></script>
	<script src="js/bootstrap.js"></script>

</body>

</html>
