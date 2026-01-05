<?php
session_start();

// ถ้าไม่มีการล็อกอิน ให้กลับไปหน้า login
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ตรวจสอบว่ามาจากฟอร์มหรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname   = $_SESSION['fullname'];
    $department = $_SESSION['department'];
    $issue      = trim($_POST['issue']);
    $repair_type = $_POST['repair_type'];
    $brand       = $_POST['brand'];
    $asset_no    = trim($_POST['asset_no']);

    // ตรวจสอบว่ากรอก issue หรือไม่
    if (empty($issue)) {
        die("กรุณากรอกอาการเสีย");
    }

    // โฟลเดอร์สำหรับเก็บรูป
    $uploadDir = __DIR__ . "/uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $uploadedFiles = [];

    // ตรวจสอบว่ามีไฟล์อัปโหลดหรือไม่
    if (!empty($_FILES['images']['name'][0])) {
        $totalFiles = count($_FILES['images']['name']);

        if ($totalFiles > 5) {
            die("อัปโหลดได้สูงสุด 5 รูปเท่านั้น");
        }

        for ($i = 0; $i < $totalFiles; $i++) {
            $fileName = basename($_FILES['images']['name'][$i]);
            $fileTmp  = $_FILES['images']['tmp_name'][$i];
            $fileSize = $_FILES['images']['size'][$i];
            $fileType = mime_content_type($fileTmp);

            // ตรวจสอบว่าเป็นไฟล์รูป
            if (strpos($fileType, "image/") !== 0) {
                die("ไฟล์ที่อัปโหลดต้องเป็นรูปภาพเท่านั้น");
            }

            // ตั้งชื่อไฟล์ใหม่กันซ้ำ
            $newName = uniqid("img_", true) . "." . pathinfo($fileName, PATHINFO_EXTENSION);
            $targetPath = $uploadDir . $newName;

            if (move_uploaded_file($fileTmp, $targetPath)) {
                $uploadedFiles[] = "uploads/" . $newName;
            }
        }
    }

    // บันทึกข้อมูลลงฐานข้อมูล
    include 'includes/db.php'; // เชื่อมต่อ DB

     $stmt = $conn->prepare("INSERT INTO repairs 
        (user_id, fullname, department, repair_type, brand, asset_no, issue, images, status, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'รอซ่อม', NOW())");

    $stmt->bind_param(
        "isssssss", // ✅ แก้เป็น 8 ตัว (i + 7 s)
        $_SESSION['user_id'],
        $fullname,
        $department,
        $repair_type,
        $brand,
        $asset_no,
        $issue,
        json_encode($uploadedFiles)
    );

    if ($stmt->execute()) {
        echo "<script>alert('บันทึกการแจ้งซ่อมเรียบร้อยแล้ว'); window.location='index.php';</script>";
    } else {
        echo "เกิดข้อผิดพลาด: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: index.php");
    exit();
}
?>
