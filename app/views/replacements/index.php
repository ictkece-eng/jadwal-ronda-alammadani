<?php
$title = 'Jadwal & Pengganti Saya';
$requests = isset($requests) ? $requests : array();
$schedules = isset($schedules) ? $schedules : array();
$month = isset($month) ? $month : date('Y-m');
$csrf = isset($csrf) ? $csrf : '';
$baseUrl = isset($baseUrl) ? $baseUrl : '';

// Month navigation
$prevMonth = date('Y-m', strtotime($month . '-01 -1 month'));
$nextMonth = date('Y-m', strtotime($month . '-01 +1 month'));

// Indonesian month names
$bulan = array(
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
);

$monthNum = (int)date('n', strtotime($month . '-01'));
$year = date('Y', strtotime($month . '-01'));
$monthNameId = $bulan[$monthNum] . ' ' . $year;

$hariNames = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');

$statusLabels = array(
    'pending' => array('label' => 'Menunggu', 'class' => 'bg-warning text-dark'),
    'approved' => array('label' => 'Disetujui', 'class' => 'bg-success'),
    'rejected' => array('label' => 'Ditolak', 'class' => 'bg-danger'),
    'cancelled' => array('label' => 'Dibatalkan', 'class' => 'bg-secondary')
);

function formatDateIdRepl($date, $bulan, $hariNames) {
    $ts = strtotime($date);
    $day = (int)date('d', $ts);
    $month = (int)date('n', $ts);
    $year = date('Y', $ts);
    $dayName = $hariNames[(int)date('w', $ts)];
    return $dayName . ', ' . $day . ' ' . $bulan[$month] . ' ' . $year;
}

// Build lookup for pending requests by schedule_id
$pendingByScheduleId = array();
foreach ($requests as $r) {
    if ($r['status'] === 'pending' && isset($r['schedule_id'])) {
        $pendingByScheduleId[(int)$r['schedule_id']] = $r;
    }
}
?>

<style>
.table-jadwal-mini {
    font-size: 0.85rem;
}
.table-jadwal-mini thead th {
    background: linear-gradient(135deg, #c9a227 0%, #daa520 100%) !important;
    color: #000 !important;
    font-weight: bold;
    border: 1px solid #8b6914 !important;
    padding: 6px 10px;
}
.table-jadwal-mini tbody td {
    border: 1px solid #ddd !important;
    padding: 5px 10px;
    vertical-align: middle;
}
.table-jadwal-mini tbody tr.row-sunday td {
    background-color: #ffebee !important;
    color: #c62828;
}
.table-jadwal-mini tbody tr.row-saturday td {
    background-color: #e3f2fd !important;
    color: #1565c0;
}
.table-jadwal-mini tbody tr.row-today td {
    background-color: #fff3cd !important;
    color: #856404;
}
.periode-badge {
    display: inline-block;
    background: linear-gradient(135deg, #c9a227 0%, #daa520 100%);
    color: #000;
    font-weight: bold;
    padding: 5px 15px;
    border-radius: 4px;
    border: 2px solid #8b6914;
}
</style>

<div class="row g-3">
  <div class="col-12">
    <div class="card card-soft">
      <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
          <div>
            <h1 class="h4 mb-1"><i class="bi bi-arrow-repeat"></i> Jadwal & Pengganti</h1>
            <div class="text-muted">Jadwal ronda dan request pengganti Anda</div>
          </div>
          <a href="<?php echo htmlspecialchars($baseUrl); ?>/" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Jadwal Ronda Saya -->
  <div class="col-12">
    <div class="card card-soft">
      <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
          <h5 class="mb-0"><i class="bi bi-calendar-week text-primary"></i> Jadwal Ronda Saya</h5>
          <div class="d-flex align-items-center gap-2">
            <a class="btn btn-sm btn-outline-secondary" href="?month=<?php echo $prevMonth; ?>">
              <i class="bi bi-chevron-left"></i>
            </a>
            <span class="periode-badge"><?php echo htmlspecialchars($monthNameId); ?></span>
            <a class="btn btn-sm btn-outline-secondary" href="?month=<?php echo $nextMonth; ?>">
              <i class="bi bi-chevron-right"></i>
            </a>
          </div>
        </div>

        <?php if (count($schedules) === 0): ?>
          <div class="text-center py-4 text-muted">
            <i class="bi bi-calendar-x" style="font-size: 2rem;"></i><br>
            Tidak ada jadwal ronda untuk Anda di bulan ini.
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-jadwal-mini table-bordered mb-0">
              <thead>
                <tr>
                  <th style="width: 200px">Hari, Tanggal</th>
                  <th>Nama</th>
                  <th style="width: 60px">Blok</th>
                  <th class="hide-mobile" style="width: 120px">No HP</th>
                  <th style="width: 100px">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($schedules as $s): 
                  $date = $s['schedule_date'];
                  $dayNum = (int)date('w', strtotime($date));
                  $isToday = ($date === date('Y-m-d'));
                  $isPast = ($date < date('Y-m-d'));
                  $isSunday = ($dayNum === 0);
                  $isSaturday = ($dayNum === 6);
                  
                  $rowClass = '';
                  if ($isToday) {
                    $rowClass = 'row-today';
                  } elseif ($isSunday) {
                    $rowClass = 'row-sunday';
                  } elseif ($isSaturday) {
                    $rowClass = 'row-saturday';
                  }
                  
                  $sName = isset($s['user_name']) && $s['user_name'] ? $s['user_name'] : (isset($s['username']) ? $s['username'] : '-');
                  $sBlok = isset($s['blok']) ? $s['blok'] : '-';
                  $sPhone = isset($s['phone']) ? $s['phone'] : '-';
                  $scheduleId = (int)$s['id'];
                  
                  // Check if already has pending request
                  $hasPendingRequest = isset($pendingByScheduleId[$scheduleId]);
                ?>
                <tr class="<?php echo $rowClass; ?>">
                  <td>
                    <?php echo formatDateIdRepl($date, $bulan, $hariNames); ?>
                    <?php if ($isToday): ?>
                      <span class="badge bg-success">Hari Ini</span>
                    <?php elseif ($isSunday): ?>
                      <span class="badge bg-danger">Minggu</span>
                    <?php elseif ($isSaturday): ?>
                      <span class="badge bg-primary">Sabtu</span>
                    <?php endif; ?>
                  </td>
                  <td class="fw-semibold"><?php echo htmlspecialchars($sName); ?></td>
                  <td><?php echo htmlspecialchars($sBlok); ?></td>
                  <td class="hide-mobile"><?php echo htmlspecialchars($sPhone); ?></td>
                  <td>
                    <?php if ($hasPendingRequest): ?>
                      <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split"></i> Pending</span>
                    <?php elseif ($isPast): ?>
                      <button class="btn btn-sm btn-outline-secondary" disabled title="Tanggal sudah lewat">
                        <i class="bi bi-arrow-repeat"></i> Ganti
                      </button>
                    <?php else: ?>
                      <a href="<?php echo htmlspecialchars($baseUrl); ?>/replacements/create?schedule_id=<?php echo $scheduleId; ?>" 
                         class="btn btn-sm btn-outline-warning" title="Minta Pengganti">
                        <i class="bi bi-arrow-repeat"></i> Ganti
                      </a>
                    <?php endif; ?>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div class="text-muted small mt-2">
            Total: <?php echo count($schedules); ?> hari tugas bulan ini
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Riwayat Request Pengganti -->
  <div class="col-12">
    <div class="card card-soft">
      <div class="card-body">
        <h5 class="mb-3"><i class="bi bi-clock-history text-secondary"></i> Riwayat Request Pengganti</h5>
        
        <?php if (count($requests) === 0): ?>
          <div class="text-center py-4 text-muted">
            <i class="bi bi-inbox" style="font-size: 2rem;"></i><br>
            Belum ada riwayat request pengganti.
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Tanggal Jadwal</th>
                  <th class="hide-mobile">Alasan</th>
                  <th>Status</th>
                  <th>Pengganti</th>
                  <th style="width: 100px">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($requests as $r):
                  $status = $r['status'];
                  $statusInfo = isset($statusLabels[$status]) ? $statusLabels[$status] : array('label' => $status, 'class' => 'bg-secondary');
                  $reason = isset($r['reason']) && $r['reason'] ? $r['reason'] : '-';
                  $backupName = isset($r['backup_name']) && $r['backup_name'] ? $r['backup_name'] : '-';
                  $backupBlok = isset($r['backup_blok']) && $r['backup_blok'] ? $r['backup_blok'] : '';
                  $reviewNote = isset($r['review_note']) ? $r['review_note'] : '';
                ?>
                  <tr>
                    <td>
                      <div class="fw-semibold"><?php echo formatDateIdRepl($r['schedule_date'], $bulan, $hariNames); ?></div>
                    </td>
                    <td class="hide-mobile">
                      <div class="small"><?php echo htmlspecialchars($reason); ?></div>
                    </td>
                    <td>
                      <span class="badge <?php echo $statusInfo['class']; ?>"><?php echo $statusInfo['label']; ?></span>
                      <?php if ($reviewNote): ?>
                        <div class="small text-muted mt-1"><?php echo htmlspecialchars($reviewNote); ?></div>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($status === 'approved' && $backupName !== '-'): ?>
                        <div class="fw-semibold"><?php echo htmlspecialchars($backupName); ?></div>
                        <?php if ($backupBlok): ?>
                          <div class="small text-muted">Blok <?php echo htmlspecialchars($backupBlok); ?></div>
                        <?php endif; ?>
                      <?php else: ?>
                        <span class="text-muted">-</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($status === 'pending'): ?>
                        <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/replacements/cancel" 
                              class="d-inline" onsubmit="return confirm('Batalkan request ini?');">
                          <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
                          <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                          <button type="submit" class="btn btn-sm btn-outline-secondary" title="Batalkan">
                            <i class="bi bi-x-lg"></i> Batal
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
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
