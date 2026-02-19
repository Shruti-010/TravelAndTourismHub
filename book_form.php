<?php

$conn = mysqli_connect('localhost','root','','book_form');

if(!$conn){
   die("Database connection failed: " . mysqli_connect_error());
}

if(isset($_POST['submit'])){
   $name = $_POST['name'];
   $email = $_POST['email'];
   $phone = $_POST['phone'];
   $address = $_POST['address'];
   $location = $_POST['location'];
   $guests = $_POST['guests'];
   $arrivals = $_POST['arrivals'];
   $message = $_POST['message'];

   $request = "INSERT INTO book_form(name, email, phone, address, location, guests, arrivals, message) 
               VALUES('$name','$email','$phone','$address','$location','$guests','$arrivals','$message')";

   if(mysqli_query($conn, $request)){
      echo "Booking submitted successfully!";
   } else {
      echo "Error: " . mysqli_error($conn);
   }

} else {
   echo "Form was not submitted!";
}

?>

