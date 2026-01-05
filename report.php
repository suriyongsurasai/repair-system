<?php include 'includes/header.php'; ?>
<h2>แจ้งซ่อมคอมพิวเตอร์</h2>
<form method="POST" action="report_process.php" enctype="multipart/form-data">
    <label>ชื่อ - นามสกุล:</label>
    <input type="text" name="fullname" required><br><br>
    <label>กลุ่มงาน:</label>
    <input type="text" name="department" required><br><br>
    <label>อาการเสีย:</label><br>
    <textarea name="issue" rows="4" cols="50" required></textarea><br><br>
    <label>แนบรูปภาพ (สูงสุด 5 รูป):</label>
    <input type="file" name="images[]" id="images" multiple accept="image/*" onchange="previewImages()" required><br><br>
    <div id="preview"></div>
    <br>
    <button type="submit">แจ้งซ่อม</button>
</form>

<script>
function previewImages() {
    var preview = document.getElementById('preview');
    preview.innerHTML = '';
    var files = document.getElementById('images').files;
    if (files.length > 5) {
        alert('อัปโหลดได้สูงสุด 5 รูป');
        document.getElementById('images').value = '';
        return;
    }
    for (var i = 0; i < files.length; i++) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.createElement('img');
            img.src = e.target.result;
            img.style.maxWidth = '150px';
            img.style.margin = '5px';
            preview.appendChild(img);
        }
        reader.readAsDataURL(files[i]);
    }
}
</script>
<?php include 'includes/footer.php'; ?>
