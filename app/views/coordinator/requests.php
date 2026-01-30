<?php
$title = 'Koordinator - Request Jadwal';
$requests = isset($requests) ? $requests : array();
$pendingCount = isset($pendingCount) ? $pendingCount : 0;
$currentStatus = isset($currentStatus) ? $currentStatus : null;
$csrf = isset($csrf) ? $csrf : '';
$baseUrl = isset($baseUrl) ? $baseUrl : '';
$user = isset($user) ? $user : null;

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

function formatDateIdCoord($date, $bulan, $hariNames) {
    $ts = strtotime($date);
    $day = (int)date('d', $ts);
    $month = (int)date('n', $ts);
    $year = date('Y', $ts);
    $dayName = $hariNames[(int)date('w', $ts)];
    return $dayName . ', ' . $day . ' ' . $bulan[$month] . ' ' . $year;
}
?>

<div class="row g-3">
  <div class="col-12">
    <div class="card card-soft">
      <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
          <div>
            <h1 class="h4 mb-1"><i class="bi bi-calendar-check"></i> Request Jadwal Ronda</h1>
            <div class="text-muted">
              Kelola permintaan jadwal dari warga
              <?php if ($pendingCount > 0): ?>
                <span class="badge bg-warning text-dark ms-1"><?php echo $pendingCount; ?> menunggu</span>
              <?php endif; ?>
            </div>
          </div>
          <a href="<?php echo htmlspecialchars($baseUrl); ?>/" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Filter Tabs -->
  <div class="col-12">
    <div class="card card-soft">
      <div class="card-body py-2">
        <div class="d-flex flex-wrap gap-2">
          <a href="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/requests" 
             class="btn btn-sm <?php echo !$currentStatus ? 'btn-primary' : 'btn-outline-secondary'; ?>">
            Semua
          </a>
          <a href="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/requests?status=pending" 
             class="btn btn-sm <?php echo $currentStatus === 'pending' ? 'btn-warning' : 'btn-outline-warning'; ?>">
            Menunggu
            <?php if ($pendingCount > 0): ?>
              <span class="badge bg-dark"><?php echo $pendingCount; ?></span>
            <?php endif; ?>
          </a>
          <a href="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/requests?status=approved" 
             class="btn btn-sm <?php echo $currentStatus === 'approved' ? 'btn-success' : 'btn-outline-success'; ?>">
            Disetujui
          </a>
          <a href="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/requests?status=rejected" 
             class="btn btn-sm <?php echo $currentStatus === 'rejected' ? 'btn-danger' : 'btn-outline-danger'; ?>">
            Ditolak
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Requests Table -->
  <div class="col-12">
    <div class="card card-soft">
      <div class="card-body p-0">
        <?php if (count($requests) === 0): ?>
          <div class="text-center py-5">
            <div class="mb-3"><i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i></div>
            <div class="text-muted">Tidak ada request.</div>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Warga</th>
                  <th>Tanggal</th>
                  <th class="hide-mobile">Alasan</th>
                  <th>Status</th>
                  <th style="width: 120px">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($requests as $r):
                  $status = $r['status'];
                  $statusInfo = isset($statusLabels[$status]) ? $statusLabels[$status] : array('label' => $status, 'class' => 'bg-secondary');
                  $userName = isset($r['user_name']) && $r['user_name'] ? $r['user_name'] : (isset($r['username']) ? $r['username'] : '');
                  $blok = isset($r['blok']) && $r['blok'] ? $r['blok'] : '-';
                  $phone = isset($r['phone']) ? $r['phone'] : '';
                  $reason = isset($r['reason']) && $r['reason'] ? $r['reason'] : '-';
                  $reviewNote = isset($r['review_note']) ? $r['review_note'] : '';
                  $reviewerName = isset($r['reviewer_name']) && $r['reviewer_name'] ? $r['reviewer_name'] : 'Koordinator';
                ?>
                  <tr>
                    <td>
                      <div class="fw-semibold"><?php echo htmlspecialchars($userName); ?></div>
                      <div class="small text-muted d-none d-sm-block">
                        Blok <?php echo htmlspecialchars($blok); ?>
                        <?php if ($phone): ?>
                          · <?php echo htmlspecialchars($phone); ?>
                        <?php endif; ?>
                      </div>
                    </td>
                    <td>
                      <div class="fw-semibold"><?php echo date('d/m', strtotime($r['requested_date'])); ?><span class="d-none d-sm-inline">/<?php echo date('Y', strtotime($r['requested_date'])); ?></span></div>
                      <div class="small text-muted d-none d-sm-block"><?php echo $hariNames[(int)date('w', strtotime($r['requested_date']))]; ?></div>
                    </td>
                    <td class="hide-mobile">
                      <div class="small"><?php echo htmlspecialchars($reason); ?></div>
                    </td>
                    <td>
                      <span class="badge <?php echo $statusInfo['class']; ?>"><?php echo $statusInfo['label']; ?></span>
                      <?php if (isset($r['reviewed_at']) && $r['reviewed_at']): ?>
                        <div class="small text-muted mt-1">
                          <?php echo htmlspecialchars($reviewerName); ?>
                        </div>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($status === 'pending'): ?>
                        <!-- Approve Button -->
                        <button type="button" class="btn btn-sm btn-success me-1" 
                                data-bs-toggle="modal" data-bs-target="#approveModal<?php echo $r['id']; ?>" title="Setujui">
                          <i class="bi bi-check-lg"></i><span class="d-none d-sm-inline"> Setujui</span>
                        </button>
                        
                        <!-- Reject Button -->
                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                data-bs-toggle="modal" data-bs-target="#rejectModal<?php echo $r['id']; ?>" title="Tolak">
                          <i class="bi bi-x-lg"></i><span class="d-none d-sm-inline"> Tolak</span>
                        </button>
                      <?php else: ?>
                        <?php if ($reviewNote): ?>
                          <span class="small text-muted"><?php echo htmlspecialchars($reviewNote); ?></span>
                        <?php else: ?>
                          <span class="text-muted">-</span>
                        <?php endif; ?>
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

<!-- Modals Container (di luar tabel untuk mencegah goyang) -->
<?php foreach ($requests as $r):
  if ($r['status'] !== 'pending') continue;
  $userName = isset($r['user_name']) && $r['user_name'] ? $r['user_name'] : (isset($r['username']) ? $r['username'] : '');
?>
<!-- Approve Modal -->
<div class="modal fade" id="approveModal<?php echo $r['id']; ?>" tabindex="-1" aria-labelledby="approveModalLabel<?php echo $r['id']; ?>" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/requests/approve">
        <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
        <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
        <div class="modal-header">
          <h5 class="modal-title" id="approveModalLabel<?php echo $r['id']; ?>">Setujui Request</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>Setujui request dari <strong><?php echo htmlspecialchars($userName); ?></strong> 
             untuk tanggal <strong><?php echo formatDateIdCoord($r['requested_date'], $bulan, $hariNames); ?></strong>?</p>
          <div class="mb-3">
            <label class="form-label">Catatan (opsional)</label>
            <input type="text" class="form-control" name="note" placeholder="Catatan untuk warga">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success">
            <i class="bi bi-check-lg"></i> Setujui
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal<?php echo $r['id']; ?>" tabindex="-1" aria-labelledby="rejectModalLabel<?php echo $r['id']; ?>" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/requests/reject">
        <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
        <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
        <div class="modal-header">
          <h5 class="modal-title" id="rejectModalLabel<?php echo $r['id']; ?>">Tolak Request</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>Tolak request dari <strong><?php echo htmlspecialchars($userName); ?></strong>?</p>
          <div class="mb-3">
            <label class="form-label">Alasan Penolakan</label>
            <input type="text" class="form-control" name="note" placeholder="Contoh: Tanggal sudah penuh">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">
            <i class="bi bi-x-lg"></i> Tolak
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endforeach; ?>
