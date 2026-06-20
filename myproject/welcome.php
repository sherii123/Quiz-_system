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
    echo "<h3>Your data</h3>";
    echo  "Name:".$name. "<br>";
    echo  "Email:".$email."<br>";
     echo  "Password:".$password."<br>";


}
}





?>