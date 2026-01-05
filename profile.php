<?php include 'includes/header.php'; ?>
<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/db.php';
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT username, firstname, lastname, department FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white text-center">
                    <h5>จัดการโปรไฟล์ของฉัน</h5>
                </div>
                <div class="card-body">
                    <form action="update_profile.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">ชื่อผู้ใช้ (Username)</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']); ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">ชื่อ</label>
                            <input type="text" name="firstname" class="form-control" value="<?= htmlspecialchars($user['firstname']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">นามสกุล</label>
                            <input type="text" name="lastname" class="form-control" value="<?= htmlspecialchars($user['lastname']); ?>" required>
                        </div>

                        <div class="mb-3">
                        <label class="form-label">กลุ่มงาน/งาน</label>
                        <select name="department" class="form-select" required>
                            <option value="">-- กรุณาเลือกกลุ่มงาน --</option>
                            <option value="สุขภาพดิจิทัล">สุขภาพดิจิทัล</option>
                            <option value="พัฒนายุทธศาสตร์">พัฒนายุทธศาสตร์</option>
                            <option value="ควบคุมโรคติดต่อ">ควบคุมโรคติดต่อ</option>
                            <option value="พัฒนาคุณภาพและรูปแบบบริการ">พัฒนาคุณภาพและรูปแบบบริการ</option>
                            <option value="อนามัยสิ่งแวดล้อมและอาชีวอนามัย">อนามัยสิ่งแวดล้อมและอาชีวอนามัย</option>
                            <option value="ควบคุมโรคไม่ติดต่อ สุขภาพจิตและยาเสพติด">ควบคุมโรคไม่ติดต่อ สุขภาพจิตและยาเสพติด</option>
                            <option value="การเงินและบัญชี">การเงินและบัญชี</option>
                            <option value="ตรวจสอบภายใน">ตรวจสอบภายใน</option>
                            <option value="ทรัพยากรบุคคล">ทรัพยากรบุคคล</option>
                            <option value="ส่งเสริมสุขภาพ">ส่งเสริมสุขภาพ</option>
                            <option value="เลขานุการ">เลขานุการ</option>
                            <option value="ทันตสาธารณสุข">ทันตสาธารณสุข</option>
                            <option value="ประกันสุขภาพ">ประกันสุขภาพ</option>
                            <option value="การแพทย์แผนไทยและการแพทย์ทางเลือก">การแพทย์แผนไทยและการแพทย์ทางเลือก</option>
                            <option value="ปฐมภูมิและภาคีเครือข่าย">ปฐมภูมิและภาคีเครือข่าย</option>
                            <option value="คุ้มครองผู้บริโภคฯ">คุ้มครองผู้บริโภคฯ</option>
                            <option value="พัสดุ">พัสดุ</option>
                            <option value="กฎหมาย">กฎหมาย</option>
                        </select>
                    </div>

                        <hr>
                        <h6 class="text-primary">🔒 เปลี่ยนรหัสผ่าน</h6>
                        <div class="mb-3">
                            <label class="form-label">รหัสผ่านใหม่</label>
                            <input type="password" name="new_password" class="form-control" placeholder="">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ยืนยันรหัสผ่านใหม่</label>
                            <input type="password" name="confirm_password" class="form-control" placeholder="">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">บันทึกการเปลี่ยนแปลง</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
