<?php
session_start();
$name=$_SESSION['name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<input type="hidden" value=<?php echo $name?> id="name">
     <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
  <script>
  
        var name=jQuery('#user').val();
     
  
        var amt=3000;

       
		
		
        console.log(name+" "+amt);
		jQuery.ajax({
    type: 'post',
    url: 'paymentProcess.php', 
    data: { "amt": amt ,"name":name },  // Sending amount and name
  success: function(result) {
        console.log("AJAX success:", result);  // Log the result
        var options = {
             "key": "rzp_test_HYCG9XE3B6gozQ", 
             "amount": amt * 100, 
             "currency": "INR",
             "name": "",
             "description": "Test Transaction",
            
             "handler": function(response) {
                 jQuery.ajax({
                     type: 'post',
                     url: 'thank_you.php', // Make sure the path is correct
                     data: { "payment_id": response.razorpay_payment_id },
                     success: function(result) {
                         console.log("Payment success:", result);
                         window.location.href = "thank_you.php"; // Redirect after payment success
                     },
                     error: function(xhr, status, error) {
                         console.log("Error during payment processing:", error);
                     }
                 });
             }
         };
         var rzp1 = new Razorpay(options);
         rzp1.open();
     },
     error: function(xhr, status, error) {
         console.log("AJAX error:", error); // Log if the AJAX request failed
     }
});




</script>
</body>
</html>