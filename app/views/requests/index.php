<?php
$title = 'Request Jadwal Ronda';
$requests = isset($requests) ? $requests : array();
$csrf = isset($csrf) ? $csrf : '';
$user = isset($user) ? $user : null;

$userName = 'User';
if ($user && isset($user['name']) && $user['name'] !== '') {
    $userName = $user['name'];
} elseif ($user && isset($user['username'])) {
    $userName = $user['username'];
}

// Indonesian month names
$bulan = array(
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
);

// Day names
$hariNames = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');

// Status labels
$statusLabels = array(
    'pending' => array('label' => 'Menunggu', 'class' => 'bg-warning text-dark'),
    'approved' => array('label' => 'Disetujui', 'class' => 'bg-success'),
    'rejected' => array('label' => 'Ditolak', 'class' => 'bg-danger')
);

// Flash messages
$flashError = isset($_SESSION['flash_error']) ? $_SESSION['flash_error'] : '';
$flashSuccess = isset($_SESSION['flash_success']) ? $_SESSION['flash_success'] : '';
unset($_SESSION['flash_error'], $_SESSION['flash_success']);
?>

<div class="row g-3">
  <?php if ($flashSuccess): ?>
    <div class="col-12">
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i><?php echo htmlspecialchars($flashSuccess); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    </div>
  <?php endif; ?>
  
  <?php if ($flashError): ?>
    <div class="col-12">
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($flashError); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    </div>
  <?php endif; ?>

  <!-- Header -->
  <div class="col-12">
    <div class="card card-soft" style="border-left: 4px solid #667eea;">
      <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
          <div>
            <h1 class="h5 mb-1"><i class="bi bi-calendar-plus me-2 text-primary"></i>Request Jadwal</h1>
            <div class="text-muted small">Ajukan tanggal ronda yang Anda inginkan untuk bulan depan</div>
          </div>
          <a href="<?php echo htmlspecialchars($baseUrl); ?>/requests/create" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Ajukan
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Content -->
  <div class="col-12">
    <?php if (count($requests) === 0): ?>
      <div class="card card-soft">
        <div class="card-body text-center py-5">
          <div class="icon-circle primary mx-auto mb-3">
            <i class="bi bi-inbox"></i>
          </div>
          <h5>Belum Ada Request</h5>
          <p class="text-muted mb-3">Anda belum mengajukan request jadwal ronda.</p>
          <a href="<?php echo htmlspecialchars($baseUrl); ?>/requests/create" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Ajukan Request Pertama
          </a>
        </div>
      </div>
    <?php else: ?>
      <div class="card card-soft">
        <div class="card-body p-0">
          <!-- Mobile-friendly list view -->
          <div class="d-md-none">
            <?php foreach ($requests as $r):
              $status = isset($r['status']) ? $r['status'] : '';
              $statusInfo = isset($statusLabels[$status]) ? $statusLabels[$status] : array('label' => $status, 'class' => 'bg-secondary');
              
              $reqDate = isset($r['requested_date']) ? $r['requested_date'] : '';
              $ts = strtotime($reqDate);
              $dayNum = (int)date('w', $ts);
              $dayOfMonth = (int)date('d', $ts);
              $monthNum = (int)date('n', $ts);
              $yearNum = date('Y', $ts);
              $formattedDate = $hariNames[$dayNum] . ', ' . $dayOfMonth . ' ' . $bulan[$monthNum];
              
              $reason = isset($r['reason']) && $r['reason'] ? $r['reason'] : '-';
            ?>
              <div class="p-3 border-bottom">
                <div class="d-flex justify-content-between align-items-start mb-2">
                  <div>
                    <div class="fw-semibold"><?php echo htmlspecialchars($formattedDate); ?></div>
                    <div class="small text-muted"><?php echo htmlspecialchars($reason); ?></div>
                  </div>
                  <span class="badge <?php echo $statusInfo['class']; ?>"><?php echo $statusInfo['label']; ?></span>
                </div>
                <?php if ($status === 'pending'): ?>
                  <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/requests/delete" class="d-inline" onsubmit="return confirm('Batalkan request ini?');">
                    <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
                    <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                      <i class="bi bi-x-lg me-1"></i>Batalkan
                    </button>
                  </form>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
          
          <!-- Desktop table view -->
          <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
              <thead style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                <tr>
                  <th>Tanggal</th>
                  <th>Alasan</th>
                  <th>Status</th>
                  <th>Catatan</th>
                  <th style="width: 80px">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($requests as $r):
                  $status = isset($r['status']) ? $r['status'] : '';
                  $statusInfo = isset($statusLabels[$status]) ? $statusLabels[$status] : array('label' => $status, 'class' => 'bg-secondary');
                  
                  $reqDate = isset($r['requested_date']) ? $r['requested_date'] : '';
                  $ts = strtotime($reqDate);
                  $dayNum = (int)date('w', $ts);
                  $dayOfMonth = (int)date('d', $ts);
                  $monthNum = (int)date('n', $ts);
                  $yearNum = date('Y', $ts);
                  $formattedDate = $hariNames[$dayNum] . ', ' . $dayOfMonth . ' ' . $bulan[$monthNum] . ' ' . $yearNum;
                  
                  $createdAt = isset($r['created_at']) ? date('d/m/Y H:i', strtotime($r['created_at'])) : '-';
                  $reason = isset($r['reason']) && $r['reason'] ? $r['reason'] : '-';
                  $reviewNote = isset($r['review_note']) && $r['review_note'] ? $r['review_note'] : '-';
                  $reviewerName = isset($r['reviewer_name']) && $r['reviewer_name'] ? $r['reviewer_name'] : 'Admin';
                  $reviewedAt = isset($r['reviewed_at']) ? $r['reviewed_at'] : '';
                ?>
                  <tr>
                    <td>
                      <div class="fw-semibold"><?php echo htmlspecialchars($formattedDate); ?></div>
                      <div class="small text-muted">Diajukan: <?php echo htmlspecialchars($createdAt); ?></div>
                    </td>
                    <td><?php echo htmlspecialchars($reason); ?></td>
                    <td>
                      <span class="badge <?php echo $statusInfo['class']; ?>"><?php echo $statusInfo['label']; ?></span>
                    </td>
                    <td>
                      <?php if ($reviewedAt): ?>
                        <div class="small"><?php echo htmlspecialchars($reviewNote); ?></div>
                        <div class="small text-muted">oleh <?php echo htmlspecialchars($reviewerName); ?></div>
                      <?php else: ?>
                        <span class="text-muted">-</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($status === 'pending'): ?>
                        <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/requests/delete" class="d-inline" onsubmit="return confirm('Batalkan request ini?');">
                          <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
                          <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                          <button type="submit" class="btn btn-sm btn-outline-danger" title="Batalkan">
                            <i class="bi bi-x-lg"></i>
                          </button>
                        </form>
                      <?php else: ?>
                        <span class="text-muted">-</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>
