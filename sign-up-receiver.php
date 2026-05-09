<?php 
session_start();
error_reporting(0);
include('includes/config.php');

$errors = array();

if(isset($_POST['submit']))
{
    $fullname = trim($_POST['fullname']);
    $mobile = trim($_POST['mobileno']);
    $email = trim($_POST['emailid']);
    $age = trim($_POST['age']);
    $gender = trim($_POST['gender']);
    $bloodgroup = trim($_POST['bloodgroup']);
    $address = trim($_POST['address']);
    $reason = trim($_POST['reason']);
    $password = $_POST['password'];
    $status = 1;

    // Full Name Validation
    if(empty($fullname)) {
        $errors[] = "Full Name is required";
    } elseif(strlen($fullname) < 3) {
        $errors[] = "Full Name must be at least 3 characters";
    } elseif(strlen($fullname) > 50) {
        $errors[] = "Full Name cannot exceed 50 characters";
    } elseif(!preg_match("/^[a-zA-Z\s]+$/", $fullname)) {
        $errors[] = "Full Name can only contain letters and spaces";
    }

    // Mobile Number Validation
    if(empty($mobile)) {
        $errors[] = "Mobile Number is required";
    } elseif(strlen($mobile) != 10) {
        $errors[] = "Mobile Number must be exactly 10 digits";
    } elseif(!preg_match("/^[0-9]{10}$/", $mobile)) {
        $errors[] = "Mobile Number must contain only digits";
    }

    // Email Validation
    if(empty($email)) {
        $errors[] = "Email ID is required";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid Email ID";
    }

    // Age Validation
    if(empty($age)) {
        $errors[] = "Age is required";
    } elseif(!is_numeric($age)) {
        $errors[] = "Age must be a number";
    } elseif($age < 0) {
        $errors[] = "Please enter a valid age";
    } elseif($age > 120) {
        $errors[] = "Please enter a valid age";
    }

    // Gender Validation
    if(empty($gender)) {
        $errors[] = "Please select a Gender";
    }

    // Blood Group Validation
    if(empty($bloodgroup)) {
        $errors[] = "Please select a Blood Group";
    }

    // Address Validation
    if(empty($address)) {
        $errors[] = "Address is required";
    } elseif(strlen($address) < 5) {
        $errors[] = "Address must be at least 5 characters";
    } elseif(strlen($address) > 150) {
        $errors[] = "Address cannot exceed 150 characters";
    }

    // Reason Validation
    if(empty($reason)) {
        $errors[] = "Reason for blood requirement is required";
    } elseif(strlen($reason) < 10) {
        $errors[] = "Reason must be at least 10 characters";
    } elseif(strlen($reason) > 500) {
        $errors[] = "Reason cannot exceed 500 characters";
    }

    // Password Validation
    if(empty($password)) {
        $errors[] = "Password is required";
    } elseif(strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    } elseif(strlen($password) > 20) {
        $errors[] = "Password cannot exceed 20 characters";
    } elseif(!preg_match("/(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/", $password)) {
        $errors[] = "Password must contain uppercase, lowercase, and numbers";
    }

    // If no errors, check if email already exists
    if(count($errors) == 0) {
        $ret = "select EmailId from tblreceivers where EmailId=:email";
        $query = $dbh->prepare($ret);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->execute();
        
        if($query->rowCount() > 0) {
            $errors[] = "Email ID already exists. Please use a different email or login";
        } else {
            // All validations passed, insert data
            $hashedPassword = md5($password);
            $sql = "INSERT INTO tblreceivers(FullName,MobileNumber,EmailId,Age,Gender,BloodGroup,Address,ReasonForBlood,status,Password) VALUES(:fullname,:mobile,:email,:age,:gender,:bloodgroup,:address,:reason,:status,:password)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':fullname', $fullname, PDO::PARAM_STR);
            $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
            $query->bindParam(':email', $email, PDO::PARAM_STR);
            $query->bindParam(':age', $age, PDO::PARAM_STR);
            $query->bindParam(':gender', $gender, PDO::PARAM_STR);
            $query->bindParam(':bloodgroup', $bloodgroup, PDO::PARAM_STR);
            $query->bindParam(':address', $address, PDO::PARAM_STR);
            $query->bindParam(':reason', $reason, PDO::PARAM_STR);
            $query->bindParam(':status', $status, PDO::PARAM_STR);
            $query->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
            
            if($query->execute()) {
                $lastInsertId = $dbh->lastInsertId();
                if($lastInsertId) {
                    echo "<script>alert('You have registered successfully! Please log in.');</script>";
                    header("Location: login-receiver.php");
                    exit();
                }
            } else {
                $errors[] = "Database error. Please try again later";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Donation Management System | Blood Receiver Registration</title>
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
				<li class="breadcrumb-item active" aria-current="page">Blood Receiver Registration</li>
			</ol>
		</div>
	</div>
	<!-- //page details -->

	<!-- Registration Form -->
	<section class="about py-5">
		<div class="container py-xl-5 py-lg-3">
			<div class="login px-4 mx-auto mw-100" style="max-width: 600px;">
				<h5 class="text-center mb-4">
					<i class="fas fa-hospital-user mr-2" style="color: #27ae60;"></i>
					Blood Receiver Registration
				</h5>

				<?php if(!empty($errors)) { ?>
					<div class="alert alert-danger alert-dismissible fade show" role="alert">
						<strong>Errors Found!</strong>
						<ul class="mb-0 mt-2">
							<?php foreach($errors as $error) { ?>
								<li><?php echo $error; ?></li>
							<?php } ?>
						</ul>
						<button type="button" class="close" data-dismiss="alert" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
				<?php } ?>

				<form action="#" method="post" name="signup">
					<div class="form-group">
						<label>Full Name</label>
						<input type="text" class="form-control" name="fullname" placeholder="Enter full name" value="<?php echo isset($_POST['fullname']) ? $_POST['fullname'] : ''; ?>" pattern="^[a-zA-Z\s]+$" title="Name should only contain letters and spaces (no numbers or special characters)" required="">
					</div>

					<div class="form-row">
						<div class="form-group col-md-6">
							<label>Mobile Number</label>
							<input type="text" class="form-control" name="mobileno" placeholder="10-digit mobile" value="<?php echo isset($_POST['mobileno']) ? $_POST['mobileno'] : ''; ?>" pattern="^[0-9]{10}$" maxlength="10" title="Mobile number must be exactly 10 digits" required="">
						</div>
						<div class="form-group col-md-6">
							<label>Email ID</label>
							<input type="email" class="form-control" name="emailid" placeholder="email@example.com" value="<?php echo isset($_POST['emailid']) ? $_POST['emailid'] : ''; ?>" required="">
						</div>
					</div>

					<div class="form-row">
						<div class="form-group col-md-6">
							<label>Age</label>
							<input type="number" class="form-control" name="age" placeholder="Your age" value="<?php echo isset($_POST['age']) ? $_POST['age'] : ''; ?>" required="">
						</div>
						<div class="form-group col-md-6">
							<label>Gender</label>
							<select class="form-control" name="gender" required="">
								<option value="">Select Gender</option>
								<option value="Male" <?php if(isset($_POST['gender']) && $_POST['gender'] == 'Male') echo 'selected'; ?>>Male</option>
								<option value="Female" <?php if(isset($_POST['gender']) && $_POST['gender'] == 'Female') echo 'selected'; ?>>Female</option>
								<option value="Other" <?php if(isset($_POST['gender']) && $_POST['gender'] == 'Other') echo 'selected'; ?>>Other</option>
							</select>
						</div>
					</div>

					<div class="form-group">
						<label>Blood Group Required</label>
						<select class="form-control" name="bloodgroup" required="">
							<option value="">Select Blood Group</option>
							<?php
							$sql = "SELECT id, BloodGroup FROM tblbloodgroup";
							$query = $dbh->prepare($sql);
							$query->execute();
							$results = $query->fetchAll(PDO::FETCH_OBJ);
							foreach($results as $result) { ?>
								<option value="<?php echo $result->BloodGroup; ?>" <?php if(isset($_POST['bloodgroup']) && $_POST['bloodgroup'] == $result->BloodGroup) echo 'selected'; ?>><?php echo $result->BloodGroup; ?></option>
							<?php } ?>
						</select>
					</div>

					<div class="form-group">
						<label>Address</label>
						<textarea class="form-control" name="address" rows="2" placeholder="Enter your address" required=""><?php echo isset($_POST['address']) ? $_POST['address'] : ''; ?></textarea>
					</div>

					<div class="form-group">
						<label>Reason for Blood Requirement</label>
						<textarea class="form-control" name="reason" rows="3" placeholder="Why do you need blood?" required=""><?php echo isset($_POST['reason']) ? $_POST['reason'] : ''; ?></textarea>
					</div>

					<div class="form-group">
						<label>Password</label>
						<input type="password" class="form-control" name="password" placeholder="Strong password (uppercase, lowercase, numbers)" required="">
						<small class="form-text text-muted">Must contain uppercase, lowercase, and numbers (6-20 characters)</small>
					</div>

					<button type="submit" class="btn submit mb-4 w-100" name="submit">Register as Blood Receiver</button>

					<p class="account-w3ls text-center pb-4" style="color:#000">
						Already have an account?
						<a href="login-receiver.php" style="color: #27ae60; font-weight: bold;">Login here</a>
					</p>
				</form>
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
