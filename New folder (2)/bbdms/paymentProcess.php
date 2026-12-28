<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bbdms";
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


    $amt = $_POST['amt'];
    $name = $_POST['name'];
   
    $payment_status = "Successful";
   
   
    // $deleteusers="delete from users where email='$email'";
    // if ($conn->query($deleteusers) === TRUE) {
    //     echo "Deleted successfully!";
    // } else {
    //     echo "Error: " . $conn->error;
    // }
    // $deleterecepient="delete from recepient where email='$email'";
    // if ($conn->query($deleterecepient) === TRUE) {
    //     echo "Deleted successfully!";
    // } else {
    //     echo "Error: " . $conn->error;
    // }
    
    // Insert order into the database
    $query = "INSERT INTO payment (name, amount,payment_status) 
              VALUES ('$name', '$amt', '$payment_status')";

    if ($conn->query($query) === TRUE) {
        echo "Payment Successfully!";
    } else {
        echo "Error: " . $conn->error;
    }

?>
