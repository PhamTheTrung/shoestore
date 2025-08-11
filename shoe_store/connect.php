<?php
$servername = "localhost"; //default
$username = "root"; //default
$password = ""; //default
$database = "shoe_store_db"; //Database name

// Kết nối MySQL
//$conn
$conn = mysqli_connect($servername, $username, $password, $database);

// Kiểm tra kết nối
if (!$conn) {
    die('Không thể kết nối tới cơ sở dữ liệu: ' . mysqli_connect_error());
}
?>