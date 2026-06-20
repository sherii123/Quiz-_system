<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="welcome.php" method="POST">
       Name:<input type="text"placeholder="Enter your name"><br><br>
       Email: <input type="email" name="email" id="sehrish9917@gmail.com"><br><br>
       Password: <input type="password" name="password"><br><br>
        <input type="submit" value="Submit">

       
    </form>

<?php 
if(isset($_POST['submit'])){
    $name = htmlspecialchars($_POST['name']);
     $email = htmlspecialchars($_POST['email']);
      $password = htmlspecialchars($_POST['password']);



if(empty($name)|| empty($email) ||empty($password)){

echo "<p style='color:red;'>All fields are reqired!</p>";
}
elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    echo "<p style= 'color:red;'>Invalid email format!</p>";
}
else{
    echo "<p style= 'color:green;'>Form submit successfullly!.</p>"
    echo "Name":$name. "<br>";
    echo  "Email":$email."<br>";
    echo "Password":$password."<br>";


}
}
 ?> 


</body>
</html>
