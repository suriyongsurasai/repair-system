<?php include 'includes/header.php'; ?>
<?php if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); } ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">แจ้งซ่อมคอมพิวเตอร์</div>
            <div class="card-body">
                <p><strong>ชื่อ-นามสกุล:</strong> <?= $_SESSION['fullname'] ?></p>
                <p><strong>กลุ่มงาน:</strong> <?= $_SESSION['department'] ?></p>
                <form action="process_repair.php" method="POST" enctype="multipart/form-data">
                    <!-- ✅ เพิ่มช่องประเภทการแจ้งซ่อม -->
                    <div class="mb-3">
                        <label class="form-label">ประเภทการแจ้งซ่อม</label>
                        <select name="repair_type" class="form-select" required>
                            <option value="">-- เลือกประเภท --</option>
                            <option value="คอมพิวเตอร์ตั้งโต๊ะ">คอมพิวเตอร์ตั้งโต๊ะ</option>
                            <option value="คอมพิวเตอร์ออลอินวัน">คอมพิวเตอร์ออลอินวัน</option>
                            <option value="คอมพิวเตอร์โน้ตบุ๊ก">คอมพิวเตอร์โน้ตบุ๊ก</option>
                            <option value="คอมพิวเตอร์แท๊บเล็ต">คอมพิวเตอร์แท๊บเล็ต</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ยี่ห้อคอมพิวเตอร์</label>
                        <select name="brand" class="form-select" required>
                            <option value="">-- กรุณาเลือกยี่ห้อ --</option>
                            <option value="Acer">Acer</option>
                            <option value="HP">HP</option>
                            <option value="Lenovo">Lenovo</option>
                            <option value="Dell">Dell</option>
                            <option value="Asus">Asus</option>
                            <option value="MSI">MSI</option>
                            <option value="MS Surface">MS Surface</option>
                            <option value="Apple">Apple</option>
                            <option value="อื่นๆ">อื่นๆ</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">หมายเลขครุภัณฑ์</label>
                        <input type="text" name="asset_no" class="form-control" placeholder="" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">อาการเสีย</label>
                        <textarea name="issue" class="form-control" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">แนบรูปภาพ (สูงสุด 5 รูป)</label>
                        <input type="file" name="images[]" id="images" class="form-control" accept="image/*" multiple onchange="previewImages()">
                    <div id="preview" class="mt-2 d-flex flex-wrap"></div>
                    </div>
                        <button type="submit" class="btn btn-primary w-100">แจ้งซ่อม</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewImages() {
    var preview = document.getElementById('preview');
    preview.innerHTML = "";
    var files = document.getElementById('images').files;
    if(files.length > 5) {
        alert("อัพโหลดได้สูงสุด 5 รูป");
        document.getElementById('images').value = "";
        return;
    }
    for (var i = 0; i < files.length; i++) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.createElement("img");
            img.src = e.target.result;
            img.style.width = "120px";
            img.style.margin = "5px";
            preview.appendChild(img);
        }
        reader.readAsDataURL(files[i]);
    }
}
</script>

<?php include 'includes/footer.php'; ?>
