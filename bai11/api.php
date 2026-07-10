<?php
// Báo cho trình duyệt biết dữ liệu trả về là JSON
header('Content-Type: application/json');

// URL của API tỷ giá thật (Lấy USD làm mốc)
$apiUrl = "https://api.frankfurter.app/latest?from=USD";

// Dùng @ để bỏ qua cảnh báo lỗi của PHP nếu rớt mạng, thay vào đó ta tự xử lý
$response = @file_get_contents($apiUrl);

if ($response === FALSE) {
    // Trả về chuỗi JSON báo lỗi nếu không gọi được API
    echo json_encode(["status" => "error", "message" => "Không thể kết nối đến API tỷ giá."]);
} else {
    // Trả thẳng dữ liệu nguyên bản từ API về cho Client
    echo $response;
}
?>