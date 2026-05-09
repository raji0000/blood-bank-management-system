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
    $blodgroup = trim($_POST['bloodgroup']);
    $address = trim($_POST['address']);
    $message = trim($_POST['message']);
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
    } elseif($age < 18) {
        $errors[] = "Age must be at least 18 years";
    } elseif($age > 120) {
        $errors[] = "Please enter a valid age";
    }

    // Gender Validation
    if(empty($gender)) {
        $errors[] = "Please select a Gender";
    }

    // Blood Group Validation
    if(empty($blodgroup)) {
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

    // Message Validation
    if(empty($message)) {
        $errors[] = "Message is required";
    } elseif(strlen($message) < 10) {
        $errors[] = "Message must be at least 10 characters";
    } elseif(strlen($message) > 500) {
        $errors[] = "Message cannot exceed 500 characters";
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
        $ret = "select EmailId from tblblooddonars where EmailId=:email";
        $query = $dbh->prepare($ret);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->execute();
        
        if($query->rowCount() > 0) {
            $errors[] = "Email ID already exists. Please use a different email or login";
        } else {
            // All validations passed, insert data
            $hashedPassword = md5($password);
            $sql = "INSERT INTO tblblooddonars(FullName,MobileNumber,EmailId,Age,Gender,BloodGroup,Address,Message,status,Password) VALUES(:fullname,:mobile,:email,:age,:gender,:blodgroup,:address,:message,:status,:password)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':fullname', $fullname, PDO::PARAM_STR);
            $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
            $query->bindParam(':email', $email, PDO::PARAM_STR);
            $query->bindParam(':age', $age, PDO::PARAM_STR);
            $query->bindParam(':gender', $gender, PDO::PARAM_STR);
            $query->bindParam(':blodgroup', $blodgroup, PDO::PARAM_STR);
            $query->bindParam(':address', $address, PDO::PARAM_STR);
            $query->bindParam(':message', $message, PDO::PARAM_STR);
            $query->bindParam(':status', $status, PDO::PARAM_STR);
            $query->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
            
            if($query->execute()) {
                $lastInsertId = $dbh->lastInsertId();
                if($lastInsertId) {
                    echo "<script>alert('You have signed up successfully! Please log in.');</script>";
                    header("Location: login.php");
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
				<li class="breadcrumb-item active" aria-current="page">Signup</li>
			</ol>
		</div>
	</div>
	<!-- //page details -->

	<!-- about -->
	<section class="about py-5">
		<div class="container py-xl-5 py-lg-3">
 <div class="login px-4 mx-auto mw-100">
                            <h5 class="text-center mb-4">Register Now</h5>
                            
                            <?php if(!empty($errors)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Error! Please fix the following:</strong>
                                <ul class="mb-0 mt-2">
                                    <?php foreach($errors as $error): ?>
                                        <li><?php echo htmlentities($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <?php endif; ?>
                            
                            <form action="#" method="post"  name="signup" onsubmit="return checkpass();">
                                <div class="form-group">
                                    <label>Full Name</label>
                                     <input type="text" class="form-control" name="fullname" id="fullname" placeholder="Full Name" required minlength="3" maxlength="50" pattern="[a-zA-Z\s]+" value="<?php echo isset($fullname) ? htmlentities($fullname) : ''; ?>">
                                </div>
                                <div class="form-group">
                                    <label>Mobile Number</label>
                                    <input type="tel" class="form-control" name="mobileno" id="mobileno" required placeholder="Mobile Number" maxlength="10" minlength="10" pattern="[0-9]{10}" value="<?php echo isset($mobile) ? htmlentities($mobile) : ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label class="mb-2">Email Id</label>
                                    <input type="email" name="emailid" class="form-control" placeholder="Email Id" required value="<?php echo isset($email) ? htmlentities($email) : ''; ?>">
                                </div>
                                <div class="form-group">
                                    <label class="mb-2">Age</label>
                                    <input type="number" class="form-control" name="age" id="age" placeholder="Age" required min="18" max="120" value="<?php echo isset($age) ? htmlentities($age) : ''; ?>">
                                </div>
                                <div class="form-group">
                                    <label class="mb-2">Gender</label>
                                    <select name="gender" class="form-control" required>
<option value="" disabled <?php echo (empty($gender)) ? 'selected' : ''; ?>>Select Gender</option>
<option value="Male" <?php echo ($gender === 'Male') ? 'selected' : ''; ?>>Male</option>
<option value="Female" <?php echo ($gender === 'Female') ? 'selected' : ''; ?>>Female</option>
</select>
                                </div>
                                <div class="form-group">
                                    <label class="mb-2">Blood Group</label>
                                    <select name="bloodgroup" class="form-control" required>
<option value="" disabled <?php echo (empty($blodgroup)) ? 'selected' : ''; ?>>Select Blood Group</option>
<?php $sql = "SELECT * from  tblbloodgroup ";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{               ?>  
<option value="<?php echo htmlentities($result->BloodGroup);?>" <?php echo ($blodgroup === $result->BloodGroup) ? 'selected' : ''; ?>><?php echo htmlentities($result->BloodGroup);?></option>
<?php }} ?>
</select>
                                </div>
                               
                                <div class="form-group">
                                    <label>Address</label>
                                    <input type="text" class="form-control" name="address" id="address" required placeholder="Address" minlength="5" maxlength="150" value="<?php echo isset($address) ? htmlentities($address) : ''; ?>">
                                </div>
                                <div class="form-group">
                                    <label>Message</label>
                                    <textarea class="form-control" name="message" required minlength="10" maxlength="500" placeholder="Please enter your message (min 10 characters)"><?php echo isset($message) ? htmlentities($message) : ''; ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" class="form-control" name="password" id="password" required minlength="6" maxlength="20" placeholder="Password (min 6 characters)" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{6,}" title="Password must contain at least one uppercase letter, one lowercase letter, and one number">
                                </div>
                               
                                <button type="submit" class="btn btn-primary submit mb-4" name="submit">Register</button>
                              
                                 <p class="account-w3ls text-center pb-4" style="color:#000">
                                   Already Registered?
                                    <a href="login.php" >Signin now</a>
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