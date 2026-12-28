<?php 
session_start();
error_reporting(0);
include('includes/config.php');
if(isset($_POST['submit']))
  {
    $fullname=$_POST['fullname'];
$mobile=$_POST['mobileno'];
$email=$_POST['emailid'];
$age=$_POST['age'];
$gender=$_POST['gender'];
$blodgroup=$_POST['bloodgroup'];
$address=$_POST['address'];
$message=$_POST['message'];
$status=1;
    $password=md5($_POST['password']);
    $ret="select EmailId from tblblooddonars where EmailId=:email";
    $query= $dbh -> prepare($ret);
    $query-> bindParam(':email', $email, PDO::PARAM_STR);
    $query-> execute();
    $results = $query -> fetchAll(PDO::FETCH_OBJ);
if($query -> rowCount() == 0)
{
$sql="INSERT INTO  tblblooddonars(FullName,MobileNumber,EmailId,Age,Gender,BloodGroup,Address,Message,status,Password) VALUES(:fullname,:mobile,:email,:age,:gender,:blodgroup,:address,:message,:status,:password)";
$query = $dbh->prepare($sql);
$query->bindParam(':fullname',$fullname,PDO::PARAM_STR);
$query->bindParam(':mobile',$mobile,PDO::PARAM_STR);
$query->bindParam(':email',$email,PDO::PARAM_STR);
$query->bindParam(':age',$age,PDO::PARAM_STR);
$query->bindParam(':gender',$gender,PDO::PARAM_STR);
$query->bindParam(':blodgroup',$blodgroup,PDO::PARAM_STR);
$query->bindParam(':address',$address,PDO::PARAM_STR);
$query->bindParam(':message',$message,PDO::PARAM_STR);
$query->bindParam(':status',$status,PDO::PARAM_STR);
$query->bindParam(':password',$password,PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{

echo "<script>alert('You have signup  Scuccessfully');</script>";
}
else
{

echo "<script>alert('Something went wrong.Please try again');</script>";
}
}
 else
{

echo "<script>alert('Email-id already exist. Please try again');</script>";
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
	<section style="background: linear-gradient(to right, #ff0000, #ff4d4d, #ffffff); padding: 60px 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;">
  <div style="background: #fff; padding: 40px; border-radius: 12px; width: 100%; max-width: 900px; box-shadow: 0px 6px 20px rgba(0,0,0,0.2); border-top: 6px solid #ff0000;">

    <h5 style="text-align: center; margin-bottom: 25px; font-size: 26px; font-weight: bold; color: #ff0000;">Register Now</h5>
    
    <form action="#" method="post" name="signup" onsubmit="return checkpass();">
      
      <div style="margin-bottom: 18px;">
        <label style="display:block; margin-bottom: 6px; font-weight: bold; color:#0000ff;">Full Name</label>
        <input type="text" name="fullname" id="fullname" placeholder="Full Name" 
          style="width:100%; padding:12px; border:2px solid #ff0000; border-radius:8px; font-size:14px; background:#f9f9f9;"/>
      </div>

      <div style="margin-bottom: 18px;">
        <label style="display:block; margin-bottom: 6px; font-weight: bold; color:#0000ff;">Mobile Number</label>
        <input type="text" name="mobileno" id="mobileno" placeholder="Mobile Number" maxlength="10" pattern="[0-9]+" required
          style="width:100%; padding:12px; border:2px solid #ff0000; border-radius:8px; font-size:14px; background:#f9f9f9;"/>
      </div>

      <div style="margin-bottom: 18px;">
        <label style="display:block; margin-bottom: 6px; font-weight: bold; color:#0000ff;">Email ID</label>
        <input type="email" name="emailid" placeholder="Email Id"
          style="width:100%; padding:12px; border:2px solid #ff0000; border-radius:8px; font-size:14px; background:#f9f9f9;"/>
      </div>

      <div style="margin-bottom: 18px;">
        <label style="display:block; margin-bottom: 6px; font-weight: bold; color:#0000ff;">Age</label>
        <input type="text" name="age" id="age" placeholder="Age" required
          style="width:100%; padding:12px; border:2px solid #ff0000; border-radius:8px; font-size:14px; background:#f9f9f9;"/>
      </div>

      <div style="margin-bottom: 18px;">
        <label style="display:block; margin-bottom: 6px; font-weight: bold; color:#0000ff;">Gender</label>
        <select name="gender" required
          style="width:100%; padding:12px; border:2px solid #ff0000; border-radius:8px; font-size:14px; background:#fff;">
          <option value="">Select</option>
          <option value="Male">Male</option>
          <option value="Female">Female</option>
        </select>
      </div>

      <div style="margin-bottom: 18px;">
        <label style="display:block; margin-bottom: 6px; font-weight: bold; color:#0000ff;">Blood Group</label>
        <select name="bloodgroup" required
          style="width:100%; padding:12px; border:2px solid #ff0000; border-radius:8px; font-size:14px; background:#fff;">
          <?php 
          $sql = "SELECT * from tblbloodgroup";
          $query = $dbh -> prepare($sql);
          $query->execute();
          $results=$query->fetchAll(PDO::FETCH_OBJ);
          if($query->rowCount() > 0) {
            foreach($results as $result) { ?>  
              <option value="<?php echo htmlentities($result->BloodGroup);?>">
                <?php echo htmlentities($result->BloodGroup);?>
              </option>
          <?php }} ?>
        </select>
      </div>

      <div style="margin-bottom: 18px;">
        <label style="display:block; margin-bottom: 6px; font-weight: bold; color:#0000ff;">Address</label>
        <input type="text" name="address" id="address" placeholder="Address" required
          style="width:100%; padding:12px; border:2px solid #ff0000; border-radius:8px; font-size:14px; background:#f9f9f9;"/>
      </div>

      <div style="margin-bottom: 18px;">
        <label style="display:block; margin-bottom: 6px; font-weight: bold; color:#0000ff;">Message</label>
        <textarea name="message" required
          style="width:100%; padding:12px; border:2px solid #ff0000; border-radius:8px; font-size:14px; min-height:80px; background:#f9f9f9;"></textarea>
      </div>

      <div style="margin-bottom: 25px;">
        <label style="display:block; margin-bottom: 6px; font-weight: bold; color:#0000ff;">Password</label>
        <input type="password" name="password" id="password" required
          style="width:100%; padding:12px; border:2px solid #ff0000; border-radius:8px; font-size:14px; background:#f9f9f9;"/>
      </div>

      <button type="submit" name="submit"
        style="width:100%; background:linear-gradient(45deg, #ff0000, #0000ff); color:#fff; border:none; padding:14px; border-radius:8px; font-size:16px; font-weight:bold; cursor:pointer; transition:0.3s;">
        Register
      </button>

      <p style="text-align:center; margin-top:20px; color:#333; font-size:14px;">
        Already Registered?
        <a href="login.php" style="color:#0000ff; font-weight:bold; text-decoration:none;">Signin now</a>
      </p>
    </form>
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