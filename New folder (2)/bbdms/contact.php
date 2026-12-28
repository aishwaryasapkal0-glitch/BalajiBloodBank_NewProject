<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(isset($_POST['send']))
  {
$name=$_POST['fullname'];
$email=$_POST['email'];
$contactno=$_POST['contactno'];
$message=$_POST['message'];
$sql="INSERT INTO  tblcontactusquery(name,EmailId,ContactNumber,Message) VALUES(:name,:email,:contactno,:message)";
$query = $dbh->prepare($sql);
$query->bindParam(':name',$name,PDO::PARAM_STR);
$query->bindParam(':email',$email,PDO::PARAM_STR);
$query->bindParam(':contactno',$contactno,PDO::PARAM_STR);
$query->bindParam(':message',$message,PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{

echo '<script>alert("Query Sent. We will contact you shortly.")</script>';
}
else 
{
echo "<script>alert('Something went wrong. Please try again.');</script>";  
}

}
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Donar Management System | Contact Us </title>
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
				<li class="breadcrumb-item active" aria-current="page">Contact Us</li>
			</ol>
		</div>
	</div>
	<!-- //page details -->

	<!-- contact -->
	<div class="agileits-contact py-5">
  <div class="wrapper" style="
      max-width: 100%; 
      margin: 50px auto; 
      padding: 40px; 
      background: linear-gradient(135deg, #fdfbfb, #ebedee); 
      border-radius: 12px; 
      box-shadow: 0 10px 25px rgba(0,0,0,0.15); 
      font-family: Arial, sans-serif; 
      line-height: 1.7;
  ">

    <!-- Header -->
    <h1 style="text-align:center; color:#d63031; font-size:36px; margin-bottom:20px; letter-spacing:1px;">
      📞 Contact Us - BloodLink
    </h1>
    <p style="font-size:17px; color:#444; text-align:center; max-width:850px; margin:auto; margin-bottom:30px;">
      We are here to <b>connect donors, patients, and hospitals</b> in one trusted platform.  
      Every drop counts — together we can save lives. Reach out to us for support, queries, or collaboration.
    </p>

    <!-- Two column layout -->
    <div style="display:flex; flex-wrap:wrap; gap:30px; margin-top:30px; justify-content:center;">
      
      <!-- Left: Objectives -->
      <div style="flex:1; min-width:300px; background:#fff; padding:25px; border-radius:12px; 
                  box-shadow:0 6px 18px rgba(0,0,0,0.1); transition:0.3s; cursor:default;"
           onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.2)';"
           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 6px 18px rgba(0,0,0,0.1)';">
        <h2 style="color:#0984e3; font-size:24px; margin-bottom:20px; text-align:center;">✨ Our Objectives</h2>
        <ul style="padding-left:15px; font-size:16px; color:#555; line-height:1.9; list-style:none;">
          <li>✅ Maintain a secure and updated blood donor database.</li>
          <li>✅ Connect donors with patients instantly and efficiently.</li>
          <li>✅ Support hospitals with real-time blood availability.</li>
          <li>✅ Promote awareness about voluntary blood donation.</li>
          <li>✅ Encourage community participation in life-saving initiatives.</li>
        </ul>
      </div>

      <!-- Right: Contact Info -->
      <div style="flex:1; min-width:300px; background:#fff; padding:25px; border-radius:12px; 
                  box-shadow:0 6px 18px rgba(0,0,0,0.1); text-align:center; transition:0.3s;"
           onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.2)';"
           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 6px 18px rgba(0,0,0,0.1)';">
        <h2 style="color:#0984e3; font-size:24px; margin-bottom:15px;">📍 Contact Information</h2>
        <p style="font-size:16px; color:#333; line-height:2;">
          <b>Address:</b> Balaji Blood Center, Satara <br>
          <b>Phone:</b> +91 99219 92298 <br>
          <b>Email:</b> balajibbsatara@gmail.com
        </p>
        <!-- Map -->
        <div style="margin-top:15px; border-radius:10px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.15);">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3782.524916986939!2d74.0060!3d17.6805!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTfCsDQwJzUwLjAiTiA3NMKwMDAnMjIuMCJF!5e0!3m2!1sen!2sin!4v1681123456789" 
                  width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
      </div>
    </div>

    <!-- Extra: Working Hours & Support -->
    <div style="margin-top:40px; background:#fff; padding:25px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1); text-align:center;">
      <h2 style="color:#0984e3; font-size:24px; margin-bottom:10px;">⏰ Working Hours</h2>
      <p style="font-size:16px; color:#444; line-height:1.8;">
        Monday – Friday: 9:00 AM – 7:00 PM <br>
        Saturday: 10:00 AM – 5:00 PM <br>
        Sunday: Emergency Services Only
      </p>
      <h3 style="color:#d63031; font-size:20px; margin-top:15px;">💡 24/7 Emergency Support Available</h3>
    </div>

    <!-- CTA Button -->
    <div style="margin-top:35px; text-align:center;">
      <a href="about.php" 
         style="
            background:#d63031; 
            color:#fff; 
            padding:14px 40px; 
            border:none; 
            border-radius:30px; 
            font-size:18px; 
            font-weight:bold;
            cursor:pointer; 
            text-decoration:none; 
            display:inline-block;
            box-shadow:0 6px 18px rgba(0,0,0,0.25);
            transition:0.3s;
        " 
         onmouseover="this.style.background='#ff4757'; this.style.transform='scale(1.08)';" 
         onmouseout="this.style.background='#d63031'; this.style.transform='scale(1)'">
        Learn More
      </a>
    </div>

  </div>
</div>



		<div class="py-xl-5 py-lg-3">
			
			<div class="d-flex">
				<div class="col-lg-5 w3_agileits-contact-left">
				</div>
				<div class="col-lg-7 contact-right-w3l">
					<h5 class="title-w3 text-center mb-5">Get In Touch</h5>
					<form action="#" method="post">
						<div class="d-flex space-d-flex">
							<div class="form-group grid-inputs">
								 <input type="text" class="form-control" id="name" name="fullname" placeholder="Please enter your name.">
							</div>
							<div class="form-group grid-inputs">
								<input type="tel" class="form-control" id="phone" name="contactno"  placeholder="Please enter your phone number.">
							</div>
						</div>
						<div class="form-group">
							<input type="email" class="form-control" id="email" name="email" required placeholder="Please enter your email address.">
						</div>
						

						<div class="form-group">
							<textarea rows="10" cols="100" class="form-control" id="message" name="message" placeholder="Please enter your message" maxlength="999" style="resize:none"></textarea>
						</div>
						<div class="form-group">
							<input type="submit" value="Send Message" name="send">
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<!-- //contact -->

	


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