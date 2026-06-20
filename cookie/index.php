<?php
// create cookie
setcookie("user" ,"Ali" , time()+ 3600 ,"/");

// access cookie

if(isset($_COOKIE['user'])){
    echo "welcome". $_COOKIE['user'];
}
// delete cookie
setcookie("user" , "" , time()-3600);
?>