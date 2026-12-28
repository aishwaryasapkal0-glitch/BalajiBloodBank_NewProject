<?php error_reporting(0);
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
	<div class="agileits-contact py-5">
		<div class="py-xl-5 py-lg-3">
			<form name="donar" method="post" style="padding: 30px; background:white; border-radius:10px; box-shadow:0px 4px 10px rgba(0,0,0,0.2); max-width:100%; margin:auto;">

  <div class="row">
    <div class="col-lg-4 mb-4">
      <div class="font-italic" style="color:red; font-weight:bold;">Blood Group <span style="color:red">*</span></div>
      <div>
        <select name="bloodgroup" class="form-control" required 
          style="width:100%; padding:10px; border:2px solid blue; border-radius:6px; background:#f9f9f9; color:#333; font-weight:500;">
          <?php 
          $sql = "SELECT * from  tblbloodgroup ";
          $query = $dbh -> prepare($sql);
          $query->execute();
          $results=$query->fetchAll(PDO::FETCH_OBJ);
          if($query->rowCount() > 0) {
            foreach($results as $result) { ?>  
              <option value="<?php echo htmlentities($result->BloodGroup);?>"><?php echo htmlentities($result->BloodGroup);?></option>
          <?php }} ?>
        </select>
      </div>
    </div>

    <div class="col-lg-4 mb-4">
      <div class="font-italic" style="color:blue; font-weight:bold;">Location</div>
      <div>
        <textarea class="form-control" name="location" 
          style="width:100%; padding:10px; border:2px solid red; border-radius:6px; background:#f9f9f9; color:#333;"></textarea>
      </div>
    </div>
  </div>

  <div class="row" style="margin-top:20px;">
    <div class="col-lg-4 mb-4">
      <div>
        <input type="submit" name="sub" class="btn btn-primary" value="Submit" 
          style="cursor:pointer; background:red; border:none; color:white; font-weight:bold; padding:10px 25px; border-radius:6px; transition:0.3s;">
      </div>
    </div>
  </div>
</form>



	<div class="agileits-contact py-5">
		<div class="py-xl-5 py-lg-3">
			<div class="w3ls-titles text-center mb-5">
				<h3 class="title">Blood Donar List</h3>
				<span>
					<i class="fas fa-user-md"></i>
				</span>
				<p class="mt-2">Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
			</div>
			<div class="d-flex">
				
				<div class="row package-grids mt-5" style="padding-left: 50px;">
				<?php
				if(isset($_POST['sub']))
{
$status=1;
$bloodgroup=$_POST['bloodgroup'];
$location=$_POST['location']; 

$sql = "SELECT * from tblblooddonars where (status=:status and BloodGroup=:bloodgroup) ||  (Address=:location)";
$query = $dbh -> prepare($sql);
$query->bindParam(':status',$status,PDO::PARAM_STR);
$query->bindParam(':bloodgroup',$bloodgroup,PDO::PARAM_STR);
$query->bindParam(':location',$location,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{ ?>
					<div class="col-md-4 pricing" style="margin-bottom:30px;">
  <div style="background:#fff; border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,0.15); overflow:hidden; transition:0.3s;
              border-top:5px solid #ff4d4d;"
       onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.25)';"
       onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 6px 18px rgba(0,0,0,0.15)';">

    <div style="text-align:center; padding:15px; background:linear-gradient(135deg, #ff4d4d, #ffffff);">
      <a href="single.html">
        <img src="images/blood-donor.jpg" alt="Blood Donor" 
             style="width:120px; height:120px; object-fit:cover; border-radius:50%; border:3px solid #007bff;" />
      </a>
      <h3 style="margin-top:12px; color:#c82333; font-size:20px; font-weight:bold;">
        <?php echo htmlentities($result->FullName); ?>
      </h3>
      <p style="color:#555; font-size:14px;">Reliable blood donor ready to help in emergencies</p>
    </div>

    <div style="padding:20px; font-size:14px; color:#333;">
      <p><b>Gender:</b> <?php echo htmlentities($result->Gender); ?></p>
      <p><b>Blood Group:</b> <span style="color:#007bff;"><?php echo htmlentities($result->BloodGroup); ?></span></p>
      <p><b>Mobile No:</b> <?php echo htmlentities($result->MobileNumber); ?></p>
      <p><b>Email ID:</b> <?php echo htmlentities($result->EmailId); ?></p>
      <p><b>Age:</b> <?php echo htmlentities($result->Age); ?></p>
      <p><b>Address:</b> <?php echo htmlentities($result->Address); ?></p>
      <p><b>Message:</b> <?php echo htmlentities($result->Message); ?></p>
    </div>

    <div style="text-align:center; padding-bottom:15px;">
      <a href="contact-blood.php?cid=<?php echo $result->id;?>" 
         style="display:inline-block; padding:12px 25px; background:#007bff; color:#fff; border-radius:8px; font-weight:bold; text-decoration:none; transition:0.3s;"
         onmouseover="this.style.background='#0056b3';"
         onmouseout="this.style.background='#007bff';">
        Request
      </a>
    </div>
  </div>
</div>
 <?php }}
else
{
echo htmlentities("No Record Found");

}


            } ?>
			
			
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