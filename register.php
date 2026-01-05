<?php
require_once 'includes/functions.php';
include 'includes/header.php';
?>

<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert"><?= h($_SESSION['error']); unset($_SESSION['error']); ?></div>
<?php endif; ?>
<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= h($_SESSION['success']); unset($_SESSION['success']); ?></div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header text-center">ลงทะเบียนผู้ใช้งาน</div>
            <div class="card-body">
                <form method="POST" action="process_register.php">
                    <div class="mb-3">
                        <label class="form-label">ชื่อ</label>
                        <input type="text" name="firstname" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">นามสกุล</label>
                        <input type="text" name="lastname" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ตำแหน่ง</label>
                        <input type="text" name="position" class="form-control">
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

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-person-plus"></i> ลงทะเบียน
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
