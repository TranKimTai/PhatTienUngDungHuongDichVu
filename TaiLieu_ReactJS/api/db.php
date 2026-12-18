<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "ql_tailieu";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $kn = new mysqli($host, $username, $password, $database);
    $kn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['message' => 'Không thể kết nối CSDL: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
    exit;
}
