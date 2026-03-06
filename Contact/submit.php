<?php
// =====================================================
//  submit.php — รับข้อมูลจากฟอร์มแล้วบันทึกลง MySQL
//  วางไฟล์นี้ใน: C:\xampp\htdocs\evaluation\submit.php
// =====================================================

// ── 1. ตั้งค่าการเชื่อมต่อฐานข้อมูล ──────────────────
$host     = "localhost";   // XAMPP ใช้ localhost
$dbuser   = "root";        // ค่าเริ่มต้นของ XAMPP
$dbpass   = "";            // ค่าเริ่มต้นของ XAMPP (ไม่มีรหัสผ่าน)
$dbname   = "evaluation"; // ชื่อ database ที่เราสร้าง

// ── 2. เชื่อมต่อ MySQL ───────────────────────────────
$conn = new mysqli($host, $dbuser, $dbpass, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("❌ เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . $conn->connect_error);
}

// ── 3. รับข้อมูลจากฟอร์ม + ป้องกัน SQL Injection ────
$name    = $conn->real_escape_string(trim($_POST['name']   ?? ''));
$email   = $conn->real_escape_string(trim($_POST['email']  ?? ''));
$comment = $conn->real_escape_string(trim($_POST['comment'] ?? ''));

// ── 4. ตรวจสอบว่าข้อมูลครบ ───────────────────────────
if (empty($name) || empty($email) || empty($comment)) {
    echo "⚠️ กรุณากรอกข้อมูลให้ครบทุกช่อง";
    exit;
}

// ── 5. บันทึกลงฐานข้อมูล ─────────────────────────────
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
