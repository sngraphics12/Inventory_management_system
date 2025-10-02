<?php

$conn = mysqli_connect("localhost", "root", "", "inventory_saira");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, "SET time_zone = '+05:00';");
?>