<?php
header('Content-Type: application/json');
$file = 'todos.json';
if (!file_exists($file))
{
    file_put_contents($file, json_encode([]));
}

$method = $_SERVER['REQUEST_METHOD'];

if($method == 'GET')
{
    $data = file_get_contents($file);
    echo $data;
}
elseif($method == 'POST')
{
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    if(is_array($data))
    {
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
        echo json_encode(["status" => "success","message" => "Đã lưu thành công!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Dữ liệu không hợp lệ"]);
    }
}
?>