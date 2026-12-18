
<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "online_shop";

try {
    $kn = new mysqli(
        $host,
        $username,
        $password,
        $database
    );

    $kn->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {
    die("Không thể kết nối cơ sở dữ liệu.");
}
?>
