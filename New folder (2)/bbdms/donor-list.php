<?php
error_reporting(0);
include('includes/config.php');
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Donar Management System | Blood Donor List </title>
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
				<li class="breadcrumb-item active" aria-current="page">Blood Donar List</li>
			</ol>
		</div>
	</div>
	<!-- //page details -->

	<!-- contact -->
	
		
			
<div style="max-width: 100%; margin: 50px auto; padding: 50px; background: linear-gradient(135deg,#dff9fb,#f0f8ff); border-radius: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.15); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.8;">
  
  <!-- Section Title -->
  <h2 style="color:#023e8a; margin-bottom:10px; text-align:center; font-size:32px; font-weight:800; letter-spacing:1px;">
    🌍 Our Donor Community
  </h2>
  <p style="text-align:center; font-size:16px; color:#444; margin-bottom:30px;">
    Together we build a network of hope, strength, and compassion.
  </p>

  <!-- Quick Impact Stats -->
  <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:25px; margin-bottom:40px; text-align:center;">
    <div style="flex:1; min-width:200px; background:#ffffff; border-radius:14px; padding:20px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
      <h3 style="color:#d62828; font-size:26px; margin:0;">25,000+</h3>
      <p style="color:#444; font-size:15px; margin:5px 0 0;">Lives Saved</p>
    </div>
    <div style="flex:1; min-width:200px; background:#ffffff; border-radius:14px; padding:20px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
      <h3 style="color:#0077b6; font-size:26px; margin:0;">300+</h3>
      <p style="color:#444; font-size:15px; margin:5px 0 0;">Hospitals Supported</p>
    </div>
    <div style="flex:1; min-width:200px; background:#ffffff; border-radius:14px; padding:20px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
      <h3 style="color:#38b000; font-size:26px; margin:0;">50,000+</h3>
      <p style="color:#444; font-size:15px; margin:5px 0 0;">Registered Donors</p>
    </div>
  </div>

  <!-- Two-column layout -->
  <div style="display:flex; flex-wrap:wrap; gap:30px; align-items:center; justify-content:center;">

    <!-- Left: Paragraphs -->
    <div style="flex:1; min-width:300px;">
      <p style="font-size: 16px; color: #333; margin-bottom:20px; text-align:justify;">
        The donor community is the heartbeat of our mission — a vibrant network of individuals who believe in the 
        power of kindness and collective responsibility. Each donor, no matter how big or small the contribution, 
        becomes a torchbearer of compassion, helping us extend support to those who need it the most. 
      </p>

      <div style="background:#ffffff; border-left:6px solid #0077b6; padding:18px; margin:20px 0; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.07);">
        <p style="font-size: 15px; color:#444; margin:0;">
          🤝 Their generosity not only fuels essential resources but also inspires others to step forward, 
          creating a ripple effect of goodwill. Together, these efforts build stronger communities where 
          no one feels left behind.
        </p>
      </div>

      <p style="font-size: 16px; color: #333; margin-bottom:20px; text-align:justify;">
        Every donation carries a message of hope, empathy, and unity. It reminds us that positive change 
        is possible when people come together for a common cause. With each contribution, we move closer 
        to a future where compassion becomes the foundation of society.
      </p>

      <p style="font-size: 16px; color: #333; text-align:justify;">
        💡 <b>Our Promise:</b> This space is dedicated to appreciating every donor’s invaluable support. 
        Your kindness creates real impact — uplifting lives, enabling education, ensuring healthcare, 
        and spreading happiness across countless families. 
      </p>
    </div>

    <!-- Right: Donor Highlights -->
    <div style="flex:1; min-width:280px; display:flex; flex-direction:column; gap:20px;">

      <div style="background:#ffffff; padding:22px; border-radius:14px; box-shadow:0 4px 18px rgba(0,0,0,0.1); border-top:5px solid #0096c7; text-align:center; transition:0.3s;"
           onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.2)';"
           onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 18px rgba(0,0,0,0.1)';">
        <h3 style="color:#0077b6; margin-bottom:10px;">💉 10,000+ Donations</h3>
        <p style="color:#555; font-size:15px;">Every drop counts — thousands of donors have joined hands with us.</p>
      </div>

      <div style="background:#ffffff; padding:22px; border-radius:14px; box-shadow:0 4px 18px rgba(0,0,0,0.1); border-top:5px solid #00b4d8; text-align:center; transition:0.3s;"
           onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.2)';"
           onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 18px rgba(0,0,0,0.1)';">
        <h3 style="color:#0077b6; margin-bottom:10px;">🏥 Partner Hospitals</h3>
        <p style="color:#555; font-size:15px;">We work closely with hospitals to ensure timely blood availability.</p>
      </div>

      <div style="background:#ffffff; padding:22px; border-radius:14px; box-shadow:0 4px 18px rgba(0,0,0,0.1); border-top:5px solid #48cae4; text-align:center; transition:0.3s;"
           onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.2)';"
           onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 18px rgba(0,0,0,0.1)';">
        <h3 style="color:#0077b6; margin-bottom:10px;">🌟 Inspiring Lives</h3>
        <p style="color:#555; font-size:15px;">Your contribution helps not just patients but entire families to heal.</p>
      </div>
    </div>
  </div>

  <!-- Testimonial / Quote -->
  <div style="margin:40px auto; padding:20px; max-width:700px; background:#ffffff; border-radius:14px; border-left:6px solid #d62828; box-shadow:0 4px 15px rgba(0,0,0,0.08); text-align:center; font-style:italic;">
    <p style="color:#444; font-size:15px; margin:0;">
      “A single pint can save three lives, but the hope it spreads is immeasurable. Thank you for being a hero without a cape.”  
    </p>
  </div>

  <!-- Closing line -->
  <h3 style="color:#0077b6; margin-top:35px; text-align:center; font-size:22px; font-weight:600;">
    🌟 Thank you for being the strength behind our mission!
  </h3>

  <!-- CTA Buttons -->
  <div style="margin-top:25px; text-align:center; display:flex; flex-wrap:wrap; gap:15px; justify-content:center;">
    <a href="contact.php" 
       style="background:linear-gradient(135deg,#d62828,#f94144); color:#fff; padding:15px 35px; border:none; border-radius:30px; font-size:17px; font-weight:bold; cursor:pointer; text-decoration:none; display:inline-block; box-shadow:0 8px 18px rgba(0,0,0,0.2); transition:0.3s;"
       onmouseover="this.style.opacity='0.9'; this.style.transform='scale(1.07)';" 
       onmouseout="this.style.opacity='1'; this.style.transform='scale(1)'">
      ❤️ Join Our Community
    </a>

    <a href="donate.php" 
       style="background:linear-gradient(135deg,#0096c7,#00b4d8); color:#fff; padding:15px 35px; border:none; border-radius:30px; font-size:17px; font-weight:bold; cursor:pointer; text-decoration:none; display:inline-block; box-shadow:0 8px 18px rgba(0,0,0,0.2); transition:0.3s;"
       onmouseover="this.style.opacity='0.9'; this.style.transform='scale(1.07)';" 
       onmouseout="this.style.opacity='1'; this.style.transform='scale(1)'">
      💉 Donate Now
    </a>
  </div>

</div>






			<div class="d-flex">
				
				<div class="row package-grids mt-5" style="padding-left: 50px;">
				<?php
				
$status=1;
 

$sql = "SELECT * from tblblooddonars where status=:status";
$query = $dbh -> prepare($sql);
$query->bindParam(':status',$status,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{ ?>
				<div class="col-md-4 pricing">
					
					<div class="price-top">
					
							<img src="images/blood-donor.jpg" alt="Blood Donot" style="border:1px #000 solid" class="img-fluid" />
				
						<h3><?php echo htmlentities($result->FullName);?>
						</h3>
					</div>
					<div class="price-bottom p-4">


<table class="table table-bordered">

    <tbody>
      <tr>
        <th>Gender</th>
        <td><?php echo htmlentities($result->Gender);?></td>
      </tr>
      <tr>
        <td>Blood Group</td>
        <td><?php echo htmlentities($result->BloodGroup);?></td>
      </tr>
      <tr>
        <td>Mobile No.</td>
        <td><?php echo htmlentities($result->MobileNumber);?></td>
      </tr>

         <tr>
        <td>Email ID</td>
        <td><?php echo htmlentities($result->EmailId);?></td>
      </tr>

               <tr>
        <td>Age</td>
        <td><?php echo htmlentities($result->Age);?></td>
      </tr>

        <tr>
        <td>Address</td>
        <td><?php echo htmlentities($result->Address);?></td>
      </tr>

<tr>
        <td>Message</td>
        <td><?php echo htmlentities($result->Message);?></td>
      </tr>

    </tbody>
</table>
<a class="btn btn-primary" style="color:#fff"  href="contact-blood.php?cid=<?php echo $result->id;?>">Request</a>
					</div>
				</div><br>
			<?php }} ?>
			
			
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