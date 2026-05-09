<?php session_start();
error_reporting(0);
include('includes/config.php');
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Donar Management System | About Us </title>
	<!-- Meta tag Keywords -->
	
	<script>
		addEventListener("load", function () {
			setTimeout(hideURLbar, 0);
		}, false);

		function hideURLbar() {
			window.scrollTo(0, 1);
		}
	</script>
	<!--// Meta tag Keywords -->

	<!-- Custom-Files -->
	<link rel="stylesheet" href="css/bootstrap.css">
	<!-- Bootstrap-Core-CSS -->
	<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
	<!-- Style-CSS -->
	<link rel="stylesheet" href="css/fontawesome-all.css">
	<!-- Font-Awesome-Icons-CSS -->
	<!-- //Custom-Files -->

	<!-- Web-Fonts -->
	<link href="//fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese"
	    rel="stylesheet">
	<link href="//fonts.googleapis.com/css?family=Roboto+Condensed:300,300i,400,400i,700,700i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese"
	    rel="stylesheet">
	<!-- //Web-Fonts -->

</head>

<body>
	<?php include('includes/header.php');?>

	<!-- banner 2 -->
	<div class="inner-banner-w3ls">
		<div class="container">

		</div>
		<!-- //banner 2 -->
	</div>
	<!-- page details -->
	<div class="breadcrumb-agile">
		<div aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item">
					<a href="index.php">Home</a>
				</li>
				<li class="breadcrumb-item active" aria-current="page">Login</li>
			</ol>
		</div>
	</div>
	<!-- //page details -->

	<!-- about -->
	<section class="about py-5">
		<div class="container py-xl-5 py-lg-3">
			<div class="login px-4 mx-auto mw-100">
				<h5 class="text-center mb-5">Choose Login Type</h5>
				<div class="row">
					<div class="col-md-6 mb-4">
						<div class="card text-center">
							<div class="card-body p-4">
								<i class="fas fa-user-nurse" style="font-size: 3rem; color: #e74c3c; margin-bottom: 1rem;"></i>
								<h5 class="card-title mb-3">Donor Login</h5>
								<p class="card-text mb-4">Login as a Blood Donor to manage your profile and donation requests</p>
								<a href="login-donor.php" class="btn submit">Login as Donor</a>
							</div>
						</div>
					</div>
					<div class="col-md-6 mb-4">
						<div class="card text-center">
							<div class="card-body p-4">
								<i class="fas fa-hospital-user" style="font-size: 3rem; color: #27ae60; margin-bottom: 1rem;"></i>
								<h5 class="card-title mb-3">Receiver Login</h5>
								<p class="card-text mb-4">Login as a Blood Receiver to request blood and manage your profile</p>
								<a href="login-receiver.php" class="btn submit">Login as Receiver</a>
							</div>
						</div>
					</div>
				</div>
				<div class="row mt-4">
					<div class="col-md-6 mb-3">
						<div class="card border-0 bg-light">
							<div class="card-body text-center">
								<i class="fas fa-user-plus" style="font-size: 2rem; color: #e74c3c; margin-bottom: 0.5rem; display: block;"></i>
								<p class="mb-0">Don't have a Donor Account? <a href="sign-up.php" style="color: #e74c3c; font-weight: bold;">Sign Up as Donor</a></p>
							</div>
						</div>
					</div>
					<div class="col-md-6 mb-3">
						<div class="card border-0 bg-light">
							<div class="card-body text-center">
								<i class="fas fa-user-plus" style="font-size: 2rem; color: #27ae60; margin-bottom: 0.5rem; display: block;"></i>
								<p class="mb-0">Don't have a Receiver Account? <a href="sign-up-receiver.php" style="color: #27ae60; font-weight: bold;">Sign Up as Receiver</a></p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- //about -->



	<?php include('includes/footer.php');?>


	<!-- Js files -->
	<!-- JavaScript -->
	<script src="js/jquery-2.2.3.min.js"></script>
	<!-- Default-JavaScript-File -->

	<!-- banner slider -->
	<script src="js/responsiveslides.min.js"></script>
	<script>
		$(function () {
			$("#slider4").responsiveSlides({
				auto: true,
				pager: true,
				nav: true,
				speed: 1000,
				namespace: "callbacks",
				before: function () {
					$('.events').append("<li>before event fired.</li>");
				},
				after: function () {
					$('.events').append("<li>after event fired.</li>");
				}
			});
		});
	</script>
	<!-- //banner slider -->

	<!-- fixed navigation -->
	<script src="js/fixed-nav.js"></script>
	<!-- //fixed navigation -->

	<!-- smooth scrolling -->
	<script src="js/SmoothScroll.min.js"></script>
	<!-- move-top -->
	<script src="js/move-top.js"></script>
	<!-- easing -->
	<script src="js/easing.js"></script>
	<!--  necessary snippets for few javascript files -->
	<script src="js/medic.js"></script>

	<script src="js/bootstrap.js"></script>
	<!-- Necessary-JavaScript-File-For-Bootstrap -->

	<!-- //Js files -->

</body>

</html>