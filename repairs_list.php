
<?php
include 'includes/header.php';
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ตรวจสอบสิทธิ์ admin เท่านั้น
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}


include 'includes/db.php';

// ดึงข้อมูลทั้งหมด
$sql = "SELECT r.*, u.username 
        FROM repairs r 
        JOIN users u ON r.user_id = u.id 
        ORDER BY r.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายการแจ้งซ่อม</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 40px;
        }
        .card {
            border-radius: 1rem;
            box-shadow: 0 0.25rem 0.75rem rgba(0,0,0,0.1);
        }
        h3 {
            color: #0d6efd;
            font-weight: 600;
        }
        table th {
            background-color: #0d6efd;
            color: white;
            text-align: center;
            vertical-align: middle;
        }
        table td {
            text-align: center;
            vertical-align: middle;
        }
        .images {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            justify-content: center;
        }
        .images img {
            width: 70px;
            height: 70px;
            border-radius: 5px;
            object-fit: cover;
            border: 1px solid #ddd;
            cursor: pointer;
            transition: transform 0.2s ease-in-out;
        }
        .images img:hover {
            transform: scale(1.25);
        }
        textarea.repair-details {
            width: 100%;
            min-height: 70px;
            font-size: 14px;
            padding: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        select.status-dropdown {
            width: 100%;
            border-radius: 6px;
            padding: 6px;
        }
        .btn-update {
            width: 100%;
            margin-top: 6px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>รายการแจ้งซ่อมทั้งหมด</h3>
            <a href="index.php" class="btn btn-secondary btn-sm">⬅ กลับหน้าแรก</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>ผู้แจ้ง</th>
                        <th>หน่วยงาน</th>
                        <th>ประเภท</th>
                        <th>ยี่ห้อ</th>
                        <th>เลขครุภัณฑ์</th>
                        <th>อาการเสีย</th>
                        <th>รูปประกอบ</th>
                        <th>วันที่แจ้ง</th>
                        <th>สถานะซ่อม</th>
                        <th>รายละเอียดการซ่อม</th>
                    </tr>
                </thead>
                <tbody>
                <?php if($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr data-id="<?= $row['id']; ?>">
                            <td><?= htmlspecialchars($row['fullname']); ?></td>
                            <td><?= htmlspecialchars($row['department']); ?></td>
                            <td><?= htmlspecialchars($row['repair_type']); ?></td>
                            <td><?= htmlspecialchars($row['brand']); ?></td>
                            <td><?= htmlspecialchars($row['asset_no']); ?></td>
                            <td><?= nl2br(htmlspecialchars($row['issue'])); ?></td>
                            <td>
                                <?php
                                if (!empty($row['images'])) {
                                    $images = json_decode($row['images'], true);
                                    if (is_array($images)) {
                                        echo "<div class='images'>";
                                        foreach ($images as $img) {
                                            echo "<a href='{$img}' target='_blank'><img src='{$img}'></a>";
                                        }
                                        echo "</div>";
                                    }
                                } else {
                                    echo "-";
                                }
                                ?>
                            </td>
                            <td><?= date("d/m/Y H:i", strtotime($row['created_at'])); ?></td>
                            <td>
                                <select class="status-dropdown">
                                    <option value="รอซ่อม" <?= $row['status']=="รอซ่อม"?"selected":""; ?>>รอซ่อม</option>
                                    <option value="กำลังซ่อม" <?= $row['status']=="กำลังซ่อม"?"selected":""; ?>>กำลังซ่อม</option>
                                    <option value="ซ่อมเสร็จแล้ว" <?= $row['status']=="ซ่อมเสร็จแล้ว"?"selected":""; ?>>ซ่อมเสร็จแล้ว</option>
                                    <option value="ไม่สามารถซ่อมได้" <?= $row['status']=="ไม่สามารถซ่อมได้"?"selected":""; ?>>ไม่สามารถซ่อมได้</option>
                                </select>
                            </td>
                            <td>
                                <textarea class="repair-details"><?= htmlspecialchars($row['repair_details']); ?></textarea>
                                <button class="btn btn-success btn-sm btn-update">💾 บันทึก</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="10">ไม่มีข้อมูลการแจ้งซ่อม</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.status-dropdown').forEach(select => {
    select.addEventListener('change', function() {
        updateRepair(this.closest('tr'));
    });
});

document.querySelectorAll('.btn-update').forEach(btn => {
    btn.addEventListener('click', function() {
        updateRepair(this.closest('tr'));
    });
});

function updateRepair(row) {
    const id = row.getAttribute('data-id');
    const status = row.querySelector('.status-dropdown').value;
    const repairDetails = row.querySelector('.repair-details').value;

    fetch('update_status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + id + '&status=' + encodeURIComponent(status) + '&repair_details=' + encodeURIComponent(repairDetails)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            row.style.backgroundColor = "#d4edda";
            setTimeout(() => row.style.backgroundColor = "", 800);
        } else {
            alert("❌ บันทึกไม่สำเร็จ: " + data.error);
        }
    })
    .catch(err => alert("❌ AJAX Error: " + err));
}
</script>

</body>
</html>
<?php $conn->close(); ?>
<?php include 'includes/footer.php'; ?>
