<?php
$conn = mysqli_connect("localhost", "root", "", "drezen");

if ($conn) {
    echo "";
} else {
    echo ": " . mysqli_connect_error();
}
?>