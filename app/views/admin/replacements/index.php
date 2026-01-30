<?php
$title = 'Admin - Request Pengganti';
$requests = isset($requests) ? $requests : array();
$pendingCount = isset($pendingCount) ? $pendingCount : 0;
$currentStatus = isset($currentStatus) ? $currentStatus : null;
$csrf = isset($csrf) ? $csrf : '';
$baseUrl = isset($baseUrl) ? $baseUrl : '';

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

function formatDateIdAdmin($date, $bulan, $hariNames) {
    $ts = strtotime($date);
    $day = (int)date('d', $ts);
    $month = (int)date('n', $ts);
    $year = date('Y', $ts);
    $dayName = $hariNames[(int)date('w', $ts)];
    return $dayName . ', ' . $day . ' ' . $bulan[$month] . ' ' . $year;
}
?>

<?php require __DIR__ . '/../../admin/_nav.php'; ?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Request Pengganti</h1>
    <div class="text-muted">
      Kelola permintaan pengganti ronda dari warga
      <?php if ($pendingCount > 0): ?>
        <span class="badge bg-warning text-dark ms-1"><?php echo $pendingCount; ?> menunggu</span>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Table of replacement requests -->
<div class="card card-soft mb-3">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Tanggal</th>
            <th>Nama Warga</th>
            <th>Blok</th>
            <th>No HP</th>
            <th>Alasan</th>
            <th>Status</th>
            <th>Backup</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($requests)): ?>
            <tr><td colspan="8" class="text-center text-muted">Belum ada request pengganti.</td></tr>
          <?php else: ?>
            <?php foreach ($requests as $req): ?>
              <tr>
                <td><?php echo htmlspecialchars(formatDateIdAdmin($req['schedule_date'], $bulan, $hariNames)); ?></td>
                <td><?php echo htmlspecialchars($req['requester_name']); ?></td>
                <td><?php echo htmlspecialchars($req['requester_blok']); ?></td>
                <td><?php echo htmlspecialchars($req['requester_phone']); ?></td>
                <td><?php echo htmlspecialchars($req['reason']); ?></td>
                <td><span class="badge <?php echo $statusLabels[$req['status']]['class']; ?>"><?php echo $statusLabels[$req['status']]['label']; ?></span></td>
                <td><?php echo $req['backup_name'] ? htmlspecialchars($req['backup_name']) : '<span class="text-muted">-</span>'; ?></td>
                <td>
                  <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/admin/replacements/delete" class="d-inline">
                    <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
                    <input type="hidden" name="id" value="<?php echo (int)$req['id']; ?>">
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus request ini?')">
                      <i class="bi bi-trash"></i> Hapus
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
