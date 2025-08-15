<?php
if (!isset($_GET['latitude']) || !isset($_GET['longitude'])) {
    echo "no data";
    exit(1);
}
$latitude = $_GET['latitude'];
$longitude = $_GET['longitude'];
$res = file_put_contents('./geoinfo', "${latitude} ${longitude}");
echo $res ? 'done' : 'error';
?>

