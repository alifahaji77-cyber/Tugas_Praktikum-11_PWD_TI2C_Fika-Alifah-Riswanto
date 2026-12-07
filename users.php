<?php
require_once "auth.php";

//Database connection
require_once "koneksi.php";

// Fetch users from the database
$query = "SELECT * FROM users";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}