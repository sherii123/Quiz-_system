<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

</body>
</html>
 




<?php
while ($row = mysqli_fetch_assoc($result)) {

echo "Name:" . $row['name']. "<br>";
echo "Email:" . $row['email']. "<br>";
echo "Age:" . $row['age']. "<br>";



}

// fetch data
$result = mysqli_query($)
?>
