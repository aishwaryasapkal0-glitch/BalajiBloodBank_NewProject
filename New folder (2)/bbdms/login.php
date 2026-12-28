<?php session_start();
error_reporting(0);
include('includes/config.php');
if(isset($_POST['login'])) 
  {
    $email=$_POST['email'];
    $password=md5($_POST['password']);
    $sql ="SELECT id FROM tblblooddonars WHERE EmailId=:email and Password=:password";
    $query=$dbh->prepare($sql);
    $query->bindParam(':email',$email,PDO::PARAM_STR);
$query-> bindParam(':password', $password, PDO::PARAM_STR);
    $query-> execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
    if($query->rowCount() > 0)
{
foreach ($results as $result) {
$_SESSION['bbdmsdid']=$result->id;
}
$_SESSION['login']=$_POST['email'];
echo "<script type='text/javascript'> document.location ='index.php'; </script>";
} else{
echo "<script>alert('Invalid Details');</script>";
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
				<li class="breadcrumb-item active" aria-current="page">Login</li>
			</ol>
		</div>
	</div>
	<!-- //page details -->

	<!-- about -->
<section style="background: linear-gradient(135deg, #ff4d4d, #ffffff, #0077b6); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 40px;">
  <div style="background: #fff; border-radius: 14px; box-shadow: 0 6px 20px rgba(0,0,0,0.2); width: 100%; max-width: 800px; padding: 40px;">

    <!-- Title -->
    <h2 style="text-align:center; margin-bottom: 10px; color:#ff4d4d; font-weight:800; font-size: 30px;">
      🔐 Login Now
    </h2>
    <p style="text-align:center; margin-bottom: 25px; font-size:14px; color:#0077b6;">
      Welcome back! Please enter your details.
    </p>

    <!-- Login Form -->
    <form action="#" method="post" name="login">
      
      <div style="margin-bottom: 18px;">
        <label style="font-weight:600; display:block; margin-bottom: 6px; color:#333;">Email ID</label>
        <input type="email" name="email" placeholder="Enter your email" required
               style="width:100%; padding:12px; border:1px solid #ccc; border-radius:8px; outline:none; font-size:15px;">
      </div>

      <div style="margin-bottom: 18px;">
        <label style="font-weight:600; display:block; margin-bottom: 6px; color:#333;">Password</label>
        <input type="password" name="password" placeholder="Enter your password" required
               style="width:100%; padding:12px; border:1px solid #ccc; border-radius:8px; outline:none; font-size:15px;">
      </div>

      <!-- Login Button -->
      <button type="submit" name="login"
              style="width:100%; padding:12px; background:linear-gradient(135deg, #ff4d4d, #0077b6); color:#fff; border:none; border-radius:8px; font-size:16px; font-weight:600; cursor:pointer; transition:0.3s;">
        Login
      </button>

      <!-- Extra Links -->
      <p style="text-align:center; margin-top:18px; color:#444; font-size:14px;">
        Don’t have an account? 
        <a href="sign-up.php" style="color:#0077b6; font-weight:600; text-decoration:none;">Create one now</a>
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