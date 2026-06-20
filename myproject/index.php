 
    <?php
//    set timezone (important)
date_default_timezone_set("Asia/Karachi");

// get current hour(0-23)
$currentHour = date("H");
    if($currentHour>12) {
    echo"Good morning";
    }
    else {
        echo"Good afternoon"."<br>";
    }
?>

<?php
// loops
for ($i=1; $i < 40; $i++) { 
    echo $i."<br>";
}


$b=7;
while ($b <= 10) {
    echo $b."<br>";
    $b++;
}


$c=45;
do {
    echo $c."<br>";
    $c--;
} while ($c >= 40);


$colors=['red','green','blue'];
foreach ($colors as $color) {
   echo $color ."<br>";
}

?>



