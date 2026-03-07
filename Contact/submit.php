<?php

$host     = "localhost";   
$dbuser   = "root";        
$dbpass   = "";            
$dbname   = "evaluation"; 
$conn = new mysqli($host, $dbuser, $dbpass, $dbname);

if ($conn->connect_error) {
    die("❌ เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . $conn->connect_error);
}
$name    = $conn->real_escape_string(trim($_POST['name']   ?? ''));
$email   = $conn->real_escape_string(trim($_POST['email']  ?? ''));
$comment = $conn->real_escape_string(trim($_POST['comment'] ?? ''));

if (empty($name) || empty($email) || empty($comment)) {
    echo "⚠️ กรุณากรอกข้อมูลให้ครบทุกช่อง";
    exit;
}
$sql = "INSERT INTO responses (name, email, comment)
        VALUES ('$name', '$email', '$comment')";
if ($conn->query($sql) === TRUE) {
    // กลับไปหน้าฟอร์มพร้อมข้อความสำเร็จ
    header("Location: index.html?status=success");
    exit;
} else {
    echo "❌ เกิดข้อผิดพลาด: " . $conn->error;
}
$conn->close();
?>
