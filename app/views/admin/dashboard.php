<?php

$title = 'Dashboard Admin';
$activityLog = isset($activityLog) ? $activityLog : array();
$stats = isset($stats) ? $stats : array('pending' => 0, 'approved' => 0, 'rejected' => 0, 'total' => 0);
$userCount = isset($userCount) ? $userCount : 0;
$coordinatorCount = isset($coordinatorCount) ? $coordinatorCount : 0;

// Indonesian month names
$bulan = array(
    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
    5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
    9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
);

function formatDateShort($date, $bulan) {
    $ts = strtotime($date);
    return (int)date('d', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}

function timeAgo($datetime) {
    $ts = strtotime($datetime);
    $diff = time() - $ts;
    
    if ($diff < 60) return 'Baru saja';
    if ($diff < 3600) return floor($diff / 60) . ' menit lalu';
    if ($diff < 86400) return floor($diff / 3600) . ' jam lalu';
    if ($diff < 604800) return floor($diff / 86400) . ' hari lalu';
    return date('d/m/Y H:i', $ts);
}

?>

<div class="row g-3">
  <div class="col-12">
    <div class="card card-soft card-welcome">
      <div class="card-body">
        <h1 class="h4 mb-1"><i class="bi bi-speedometer2 me-2"></i>Dashboard Admin</h1>
        <div class="text-muted">Selamat datang di panel administrasi Ronda Almadani</div>
      </div>
    </div>
  </div>

  <div class="col-12">
    <?php require __DIR__ . '/_nav.php'; ?>
  </div>

  <!-- Stats Cards -->
  <div class="col-6 col-md-3">
    <div class="card card-soft h-100">
      <div class="card-body text-center py-4">
        <div class="icon-circle primary mx-auto mb-2" style="width: 50px; height: 50px; font-size: 20px;">
          <i class="bi bi-people"></i>
        </div>
        <div class="h2 mb-0" style="color: #667eea;"><?php echo $userCount; ?></div>
        <div class="small text-muted">Total Warga</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card card-soft h-100">
      <div class="card-body text-center py-4">
        <div class="icon-circle success mx-auto mb-2" style="width: 50px; height: 50px; font-size: 20px;">
          <i class="bi bi-person-badge"></i>
        </div>
        <div class="h2 mb-0" style="color: #11998e;"><?php echo $coordinatorCount; ?></div>
        <div class="small text-muted">Koordinator</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card card-soft h-100">
      <div class="card-body text-center py-4">
        <div class="icon-circle warning mx-auto mb-2" style="width: 50px; height: 50px; font-size: 20px;">
          <i class="bi bi-hourglass-split"></i>
        </div>
        <div class="h2 mb-0" style="color: #f5576c;"><?php echo $stats['pending']; ?></div>
        <div class="small text-muted">Request Pending</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="card card-soft h-100">
      <div class="card-body text-center py-4">
        <div class="mx-auto mb-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-size: 20px; background: var(--info-gradient); color: white;">
          <i class="bi bi-clipboard-data"></i>
        </div>
        <div class="h2 mb-0" style="color: #4facfe;"><?php echo $stats['total']; ?></div>
        <div class="small text-muted">Total Request</div>
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="col-12 col-lg-4">
    <div class="card card-soft h-100" style="border-left: 4px solid #667eea;">
      <div class="card-header bg-transparent border-0">
        <h2 class="h6 mb-0"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Aksi Cepat</h2>
      </div>
      <div class="card-body pt-0">
        <div class="d-grid gap-2">
          <a class="btn btn-outline-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/">
            <i class="bi bi-house me-2"></i>Lihat Beranda
          </a>
          <a class="btn btn-outline-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/schedules">
            <i class="bi bi-calendar3 me-2"></i>Kelola Jadwal
          </a>
          <a class="btn btn-outline-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users">
            <i class="bi bi-people me-2"></i>Kelola Users
          </a>
          <a class="btn btn-warning text-white" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/requests">
            <i class="bi bi-clipboard-check me-2"></i>Request Jadwal
            <?php if ($stats['pending'] > 0): ?>
              <span class="badge bg-light text-danger"><?php echo $stats['pending']; ?></span>
            <?php endif; ?>
          </a>
          <a class="btn btn-outline-danger" href="<?php echo htmlspecialchars($baseUrl); ?>/logout">
            <i class="bi bi-box-arrow-right me-2"></i>Logout
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Activity Log -->
  <div class="col-12 col-lg-8">
    <div class="card card-soft h-100" style="border-left: 4px solid #11998e;">
      <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
        <h2 class="h6 mb-0"><i class="bi bi-clock-history text-success me-2"></i>Log Aktivitas Request</h2>
        <a href="<?php echo htmlspecialchars($baseUrl); ?>/admin/requests" class="btn btn-sm btn-outline-secondary">
          Lihat Semua
        </a>
      </div>
      <div class="card-body p-0">
        <?php if (count($activityLog) === 0): ?>
          <div class="text-center py-4 text-muted">
            <i class="bi bi-inbox" style="font-size: 2rem;"></i>
            <div class="mt-2">Belum ada aktivitas review request.</div>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Waktu</th>
                  <th>Reviewer</th>
                  <th>Aksi</th>
                  <th>Warga</th>
                  <th>Tanggal Request</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($activityLog as $log):
                  $reviewerName = isset($log['reviewer_name']) && $log['reviewer_name'] ? $log['reviewer_name'] : 'Unknown';
                  $reviewerRole = isset($log['reviewer_role']) ? $log['reviewer_role'] : 'admin';
                  $userName = isset($log['user_name']) && $log['user_name'] ? $log['user_name'] : (isset($log['username']) ? $log['username'] : '-');
                  $blok = isset($log['blok']) ? $log['blok'] : '-';
                  $status = isset($log['status']) ? $log['status'] : '';
                  $reviewedAt = isset($log['reviewed_at']) ? $log['reviewed_at'] : '';
                  $requestedDate = isset($log['requested_date']) ? $log['requested_date'] : '';
                  $note = isset($log['review_note']) && $log['review_note'] ? $log['review_note'] : '';
                ?>
                  <tr>
                    <td class="small text-muted" title="<?php echo htmlspecialchars($reviewedAt); ?>">
                      <?php echo timeAgo($reviewedAt); ?>
                    </td>
                    <td>
                      <span class="fw-semibold"><?php echo htmlspecialchars($reviewerName); ?></span>
                      <span class="badge <?php echo $reviewerRole === 'coordinator' ? 'bg-success' : 'bg-danger'; ?> ms-1" style="font-size: 0.65rem;">
                        <?php echo $reviewerRole === 'coordinator' ? 'Koordinator' : 'Admin'; ?>
                      </span>
                    </td>
                    <td>
                      <?php if ($status === 'approved'): ?>
                        <span class="badge bg-success"><i class="bi bi-check-lg"></i> Setujui</span>
                      <?php else: ?>
                        <span class="badge bg-danger"><i class="bi bi-x-lg"></i> Tolak</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <div><?php echo htmlspecialchars($userName); ?></div>
                      <div class="small text-muted">Blok <?php echo htmlspecialchars($blok); ?></div>
                    </td>
                    <td>
                      <div><?php echo formatDateShort($requestedDate, $bulan); ?></div>
                      <?php if ($note): ?>
                        <div class="small text-muted fst-italic">"<?php echo htmlspecialchars($note); ?>"</div>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
