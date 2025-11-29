<?php
require 'function.php';

$result = mysqli_query($conn, "SELECT * FROM kategori");
$rows = [];
while( $row = mysqli_fetch_assoc($result) ) {
    $rows[] = $row;
}

echo "<pre>";
var_dump($rows);
echo "</pre>";
?>
