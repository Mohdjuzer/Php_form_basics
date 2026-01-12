<?php
$insert = false;
if (isset($_POST['name'])){
  $server = "localhost";
  $username = "root";
  $password = "";

  $con = mysqli_connect($server, $username, $password);
  if(!$con){
      die("Connection to this database failed due to " . mysqli_connect_error());
  }  

    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $desc = $_POST['desc'];

  $query = "INSERT INTO `trip`.`trip` (`name`, `age`, `gender`, `email`, `phone`, `other`, `date`) VALUES ('$name', '$age', '$gender', '$email', '$phone', '$desc', current_timestamp())";
  if($con->query($query) ==  true){

    $insert = true;
  }else{
  echo "ERROR: $query <br> $con->error";
  $con->close();
  }
}
 ?>
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Travel Form</title>
</head>
<body>
    <img src="https://www.mhssce.ac.in/images/about/2.jpg" alt="MHSSP" class="bg">
    <div class="container">
        <h3>Welcome to M.H Saboo Sidiq Travel Form</h3>
        <p>Enter Your Details</p>
      <?php 
      if ($insert == true){

      echo "<p class='submitmsg'>Thanks for Submitting your form</p>}"; } ?>

    <form action="index.php" method="post">
        <input type="text" name="name" id="name" placeholder="Enter Your name">
        <input type="text" name="age" id="age" placeholder="Enter Your age">
        <input type="text" name="gender" id="gender" placeholder="Enter Your gender">
        <input type="email" name="email" id="email" placeholder="Enter Your email">
        <input type="phone" name="phone" id="phone" placeholder="Enter Your phone">
        <textarea name="desc" id="desc" cols="30" rows="10" placeholder="Enter your query"></textarea>
        <button class="btn">Submit</button>
    </form>
    </div>

</body>
</html>

