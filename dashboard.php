<?php
// dashboard.php
include 'includes/header.php';   // header จะเริ่ม session ให้แล้ว
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}
include 'includes/db.php';

// รับค่าจาก GET
$top_n = isset($_GET['top_n']) ? intval($_GET['top_n']) : 10;
if ($top_n <= 0) $top_n = 10;

// วันที่จาก-ถึง (รูปแบบ expected: YYYY-MM-DD)
$from_date = isset($_GET['from_date']) ? trim($_GET['from_date']) : '';
$to_date   = isset($_GET['to_date']) ? trim($_GET['to_date']) : '';

// ฟังก์ชันตรวจรูปแบบวันที่อย่างง่าย (YYYY-MM-DD)
function is_valid_date($d) {
    return (bool)preg_match('/^\d{4}-\d{2}-\d{2}$/', $d);
}

// ถ้าไม่มีวันที่ ให้ตั้ง default: จาก 30 วันที่แล้ว ถึง วันนี้
if ($from_date === '' && $to_date === '') {
    $to_date = date('Y-m-d');
    $from_date = date('Y-m-d', strtotime('-365 days')); // last 30 days inclusive
}

// ตรวจสอบความถูกต้อง ถ้าผิดให้เคลียร์ตัวที่ผิด
if ($from_date !== '' && !is_valid_date($from_date)) $from_date = '';
if ($to_date !== '' && !is_valid_date($to_date)) $to_date = '';

// สร้างเงื่อนไข WHERE สำหรับวันที่ (ถ้ามี)
$where_date_sql = "";
if ($from_date !== '' && $to_date !== '') {
    // รวมทั้งวัน to_date ให้ครอบคลุมทั้งวันโดยใช้ < (to_date +1) หรือใช้ BETWEEN with end of day.
    // เราจะใช้ BETWEEN 'from 00:00:00' AND 'to 23:59:59'
    $where_date_sql = "WHERE r.created_at BETWEEN '{$from_date} 00:00:00' AND '{$to_date} 23:59:59'";
} elseif ($from_date !== '') {
    $where_date_sql = "WHERE r.created_at >= '{$from_date} 00:00:00'";
} elseif ($to_date !== '') {
    $where_date_sql = "WHERE r.created_at <= '{$to_date} 23:59:59'";
}

// LIMIT
$limit = intval($top_n);
if ($limit <= 0) $limit = 10;

// Helper: execute SQL that returns label,cnt
function get_ranking_simple($conn, $sql) {
    $res = $conn->query($sql);
    $labels = [];
    $counts = [];
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $labels[] = $r['label'];
            $counts[] = (int)$r['cnt'];
        }
    }
    return ['labels' => $labels, 'counts' => $counts];
}

// Build SQLs with $where_date_sql and LIMIT
$sql_users = "
    SELECT CONCAT(u.firstname, ' ', u.lastname) AS label, COUNT(r.id) AS cnt
    FROM repairs r
    JOIN users u ON r.user_id = u.id
    $where_date_sql
    GROUP BY r.user_id
    ORDER BY cnt DESC
    LIMIT $limit
";
$users_rank = get_ranking_simple($conn, $sql_users);

$sql_dept = "
    SELECT COALESCE(r.department,'(ไม่ระบุ)') AS label, COUNT(r.id) AS cnt
    FROM repairs r
    $where_date_sql
    GROUP BY r.department
    ORDER BY cnt DESC
    LIMIT $limit
";
$dept_rank = get_ranking_simple($conn, $sql_dept);

$sql_type = "
    SELECT COALESCE(r.repair_type,'(ไม่ระบุ)') AS label, COUNT(r.id) AS cnt
    FROM repairs r
    $where_date_sql
    GROUP BY r.repair_type
    ORDER BY cnt DESC
    LIMIT $limit
";
$type_rank = get_ranking_simple($conn, $sql_type);

$sql_brand = "
    SELECT COALESCE(r.brand,'(ไม่ระบุ)') AS label, COUNT(r.id) AS cnt
    FROM repairs r
    $where_date_sql
    GROUP BY r.brand
    ORDER BY cnt DESC
    LIMIT $limit
";
$brand_rank = get_ranking_simple($conn, $sql_brand);

// 5) Top issues (อาการเสียที่พบบ่อยที่สุด)
// เราใช้ GROUP BY issue ทั้งข้อความ (เก็บครบ) แต่แสดง label ตัดให้ไม่ยาวเกิน
$sql_issue = "
    SELECT issue AS full_issue, COUNT(id) AS cnt
    FROM repairs r
    $where_date_sql
    GROUP BY full_issue
    ORDER BY cnt DESC
    LIMIT $limit
";
$issue_labels = [];
$issue_counts = [];
if ($res = $conn->query($sql_issue)) {
    while ($r = $res->fetch_assoc()) {
        // แสดง label สั้น ๆ (max 80 ตัวอักษร) ในกราฟ/ตาราง
        $lab = trim($r['full_issue']);
        if ($lab === '') $lab = '(ไม่ระบุ)';
        // ตัดความยาวเพื่อไม่ให้กราฟล้น
        $short = mb_strimwidth($lab, 0, 80, '...');
        $issue_labels[] = $short;
        $issue_counts[] = (int)$r['cnt'];
    }
}


// total summary in range (or total if no range)
$total_where = $where_date_sql ? $where_date_sql : "";
$total_repairs = $conn->query("SELECT COUNT(*) AS c FROM repairs r $total_where")->fetch_assoc()['c'];
$total_users   = $conn->query("SELECT COUNT(DISTINCT r.user_id) AS c FROM repairs r $total_where")->fetch_assoc()['c'];

?>
<div class="container my-4">
  <div class="card shadow-sm p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <h4 class="mb-0">📊 Dashboard สรุปรายงานการแจ้งซ่อม</h4>

      <div class="d-flex">
        <form class="d-flex align-items-center me-2" method="GET">
          <label class="me-2 mb-0 text-muted">วันที่</label>
          <input type="date" name="from_date" class="form-control form-control-sm me-2" value="<?= htmlspecialchars($from_date) ?>">
          <span class="me-2">ถึง</span>
          <input type="date" name="to_date" class="form-control form-control-sm me-2" value="<?= htmlspecialchars($to_date) ?>">
          <label class="me-2 mb-0 text-muted">Top</label>
          <select name="top_n" class="form-select form-select-sm me-2">
            <?php foreach ([5,10,15,20] as $v): ?>
              <option value="<?= $v ?>" <?= $v == $top_n ? 'selected' : '' ?>><?= $v ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn btn-sm btn-primary" type="submit">แสดง</button>
        </form>
         <a class="btn btn-sm btn-outline-secondary" href="dashboard.php">รีเซ็ต</a>
      </div>
    </div>

    <div class="text-muted small">
      ช่วงเวลา: <?= $from_date ? htmlspecialchars($from_date) : 'ทั้งหมด' ?> — <?= $to_date ? htmlspecialchars($to_date) : 'ทั้งหมด' ?> ;
      รวมแจ้งซ่อม: <strong><?= number_format($total_repairs) ?></strong> — จำนวนผู้แจ้ง (ในช่วง): <strong><?= number_format($total_users) ?></strong>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-lg-6">
      <div class="card p-3 h-100">
        <h6>อันดับผู้แจ้ง (Top <?= $top_n ?>)</h6>
        <canvas id="chartUsers" height="220"></canvas>
        <div class="mt-2">
          <table class="table table-sm table-borderless mb-0">
            <thead><tr><th>อันดับ</th><th>ผู้ใช้งาน</th><th class="text-end">จำนวน</th></tr></thead>
            <tbody>
              <?php foreach ($users_rank['labels'] as $i => $label): ?>
                <tr>
                  <td><?= $i+1 ?></td>
                  <td><?= htmlspecialchars($label) ?></td>
                  <td class="text-end"><?= $users_rank['counts'][$i] ?></td>
                </tr>
              <?php endforeach; ?>
              <?php if(empty($users_rank['labels'])): ?>
                <tr><td colspan="3" class="text-center text-muted">ไม่มีข้อมูล</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card p-3 h-100">
        <h6>อันดับกลุ่มงาน (Top <?= $top_n ?>)</h6>
        <canvas id="chartDept" height="220"></canvas>
        <div class="mt-2">
          <table class="table table-sm table-borderless mb-0">
            <thead><tr><th>อันดับ</th><th>กลุ่มงาน</th><th class="text-end">จำนวน</th></tr></thead>
            <tbody>
              <?php foreach ($dept_rank['labels'] as $i => $label): ?>
                <tr>
                  <td><?= $i+1 ?></td>
                  <td><?= htmlspecialchars($label) ?></td>
                  <td class="text-end"><?= $dept_rank['counts'][$i] ?></td>
                </tr>
              <?php endforeach; ?>
              <?php if(empty($dept_rank['labels'])): ?>
                <tr><td colspan="3" class="text-center text-muted">ไม่มีข้อมูล</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card p-3 h-100">
        <h6>อันดับประเภทอุปกรณ์ (Top <?= $top_n ?>)</h6>
        <canvas id="chartType" height="220"></canvas>
        <div class="mt-2">
          <table class="table table-sm table-borderless mb-0">
            <thead><tr><th>อันดับ</th><th>ประเภท</th><th class="text-end">จำนวน</th></tr></thead>
            <tbody>
              <?php foreach ($type_rank['labels'] as $i => $label): ?>
                <tr>
                  <td><?= $i+1 ?></td>
                  <td><?= htmlspecialchars($label) ?></td>
                  <td class="text-end"><?= $type_rank['counts'][$i] ?></td>
                </tr>
              <?php endforeach; ?>
              <?php if(empty($type_rank['labels'])): ?>
                <tr><td colspan="3" class="text-center text-muted">ไม่มีข้อมูล</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card p-3 h-100">
        <h6>อันดับยี่ห้อ (Top <?= $top_n ?>)</h6>
        <canvas id="chartBrand" height="220"></canvas>
        <div class="mt-2">
          <table class="table table-sm table-borderless mb-0">
            <thead><tr><th>อันดับ</th><th>ยี่ห้อ</th><th class="text-end">จำนวน</th></tr></thead>
            <tbody>
              <?php foreach ($brand_rank['labels'] as $i => $label): ?>
                <tr>
                  <td><?= $i+1 ?></td>
                  <td><?= htmlspecialchars($label) ?></td>
                  <td class="text-end"><?= $brand_rank['counts'][$i] ?></td>
                </tr>
              <?php endforeach; ?>
              <?php if(empty($brand_rank['labels'])): ?>
                <tr><td colspan="3" class="text-center text-muted">ไม่มีข้อมูล</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <!-- ===== อาการเสียที่พบบ่อยที่สุด ===== -->
<div class="col-12">
  <div class="card p-3 mb-3">
    <h6>อาการเสียที่พบบ่อยที่สุด (Top <?= $top_n ?>)</h6>
    <canvas id="chartIssue" height="360"></canvas>

    <div class="mt-2">
      <table class="table table-sm table-borderless mb-0">
        <thead><tr><th>อันดับ</th><th>อาการ (ตัวอย่าง)</th><th class="text-end">จำนวน</th></tr></thead>
        <tbody>
          <?php if (!empty($issue_labels)): ?>
            <?php foreach ($issue_labels as $i => $lab): ?>
              <tr>
                <td><?= $i+1 ?></td>
                <td title="<?= htmlspecialchars($lab) ?>"><?= htmlspecialchars($lab) ?></td>
                <td class="text-end"><?= $issue_counts[$i] ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="3" class="text-center text-muted">ไม่มีข้อมูล</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

  </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const usersChart = new Chart(document.getElementById('chartUsers'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($users_rank['labels'], JSON_UNESCAPED_UNICODE) ?>,
    datasets: [{ label: 'จำนวนแจ้ง', data: <?= json_encode($users_rank['counts']) ?>, backgroundColor: '#0d6efd' }]
  },
  options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } } }
});

const deptChart = new Chart(document.getElementById('chartDept'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($dept_rank['labels'], JSON_UNESCAPED_UNICODE) ?>,
    datasets: [{ label: 'จำนวน', data: <?= json_encode($dept_rank['counts']) ?>, backgroundColor: '#198754' }]
  },
  options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } } }
});

const typeChart = new Chart(document.getElementById('chartType'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($type_rank['labels'], JSON_UNESCAPED_UNICODE) ?>,
    datasets: [{ label: 'จำนวน', data: <?= json_encode($type_rank['counts']) ?>, backgroundColor: '#ffc107' }]
  },
  options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } } }
});

const brandChart = new Chart(document.getElementById('chartBrand'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($brand_rank['labels'], JSON_UNESCAPED_UNICODE) ?>,
    datasets: [{ label: 'จำนวน', data: <?= json_encode($brand_rank['counts']) ?>, backgroundColor: '#6f42c1' }]
  },
  options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } } }
});
const issueChart = new Chart(document.getElementById('chartIssue'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($issue_labels, JSON_UNESCAPED_UNICODE) ?>,
    datasets: [{ label: 'จำนวน', data: <?= json_encode($issue_counts) ?>, backgroundColor: '#dc3545' }]
  },
  options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } } }
});

</script>

<?php include 'includes/footer.php'; ?>
