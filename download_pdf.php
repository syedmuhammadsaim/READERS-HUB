<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user'])) {
    http_response_code(403);
    exit('Not authorized');
}
if (!isset($_GET['order_id'])) {
    http_response_code(400);
    exit('Missing order id');
}
$orderId = (int)$_GET['order_id'];
$email = mysqli_real_escape_string(connection(), $_SESSION['user']);

$q = "SELECT o.type, b.pdf_file FROM orders o LEFT JOIN books b ON o.book_id = b.id
      WHERE o.id = '$orderId' AND o.user_id = '$email' AND o.type = 'pdf'";
$res = mysqli_query(connection(), $q);
$row = mysqli_fetch_assoc($res);
if (!$row || empty($row['pdf_file'])) {
    http_response_code(404);
    exit('File not found');
}
$file = 'Images/books_pdf/' . basename($row['pdf_file']);
if (!is_file($file)) {
    http_response_code(404);
    exit('File not found');
}
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . basename($file) . '"');
header('Content-Length: ' . filesize($file));
readfile($file);
exit;
?>