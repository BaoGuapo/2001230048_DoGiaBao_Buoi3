<?php
$host = '127.0.0.1';
$dbname = 'qlytaikhoan';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Loi ket noi CSDL: " . $e->getMessage());
}

// Sửa lại đoạn này: Điền "REQUEST_METHOD" vào bên trong ngoặc vuông
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (empty($name) || empty($email) || empty($password)) {
        die("Vui lòng nhập lại đầy đủ");
    }
    
    $id = uniqid('usr_');
    $hash_password = md5($password);
    
    $sql = "INSERT INTO User (ID, NAME, email, password) VALUES (:id, :name, :email, :password)";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([
            ':id' => $id,
            ':name' => $name,
            ':email' => $email,
            ':password' => $hash_password 
        ]);
        echo "<h3>Đăng ký tài khoản thành công</h3>";
        echo "<p>Quay lại trang đăng nhập</p>";
    } catch (PDOException $e) {
        echo "<h3> Lỗi khi lưu dữ liệu: " . $e->getMessage() . "</h3>";
    }
} else {
    echo "Lỗi gửi lại! (Không nhận được dữ liệu POST)";
}
?>