<?php

$title = 'Admin - Jadwal Ronda';
$items = isset($items) ? $items : array();
$users = isset($users) ? $users : array();
$month = isset($month) ? $month : date('Y-m');
$csrf = isset($csrf) ? $csrf : '';
$approvedCount = isset($approvedCount) ? (int)$approvedCount : 0;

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

// Day names
$hariNames = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');

?>

<?php require __DIR__ . '/../_nav.php'; ?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Jadwal Ronda</h1>
    <div class="text-muted">Generate jadwal bulanan untuk warga</div>
  </div>
</div>

<!-- Month Navigation -->
<div class="card card-soft mb-3">
  <div class="card-body">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
      <a class="btn btn-outline-secondary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/schedules?month=<?php echo $prevMonth; ?>">
        &larr; Sebelumnya
      </a>
      <h5 class="mb-0 text-primary"><?php echo htmlspecialchars($monthNameId); ?></h5>
      <a class="btn btn-outline-secondary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/schedules?month=<?php echo $nextMonth; ?>">
        Berikutnya &rarr;
      </a>
    </div>
  </div>
</div>

<!-- Actions -->
<div class="card card-soft mb-3">
  <div class="card-body">
    <?php if ($approvedCount > 0): ?>
      <div class="alert alert-info mb-3">
        <i class="bi bi-info-circle"></i> 
        <strong><?php echo $approvedCount; ?> request jadwal sudah disetujui</strong> untuk bulan ini.
        Jadwal dari request yang disetujui akan tetap dipertahankan saat generate ulang.
      </div>
    <?php endif; ?>
    <div class="d-flex flex-wrap gap-2">
      <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/admin/schedules/generate" class="d-inline">
        <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
        <input type="hidden" name="month" value="<?php echo htmlspecialchars($month); ?>">
        <button type="submit" class="btn btn-primary" onclick="return confirm('Generate jadwal untuk <?php echo htmlspecialchars($monthNameId); ?>?<?php echo $approvedCount > 0 ? ' (' . $approvedCount . ' jadwal dari request yang disetujui akan dipertahankan)' : ' Jadwal lama akan dihapus.'; ?>');">
          <i class="bi bi-magic"></i> Generate Jadwal <?php echo htmlspecialchars($monthNameId); ?>
        </button>
      </form>
      
      <?php if (count($items) > 0): ?>
      <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/admin/schedules/clear" class="d-inline">
        <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
        <input type="hidden" name="month" value="<?php echo htmlspecialchars($month); ?>">
        <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Hapus semua jadwal bulan <?php echo htmlspecialchars($monthNameId); ?>?');">
          <i class="bi bi-trash"></i> Hapus Semua
        </button>
      </form>
      <?php endif; ?>
    </div>
    
    <?php if (count($users) === 0): ?>
      <div class="alert alert-warning mt-3 mb-0">
        <strong>Perhatian:</strong> Belum ada warga (user non-admin). 
        <a href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users/create">Tambah user</a> dulu sebelum generate jadwal.
      </div>
    <?php else: ?>
      <div class="text-muted small mt-2">
        <?php echo count($users); ?> warga terdaftar: 
        <?php 
        $names = array();
        foreach ($users as $u) {
            $names[] = $u['name'] ? $u['name'] : $u['username'];
        }
        echo htmlspecialchars(implode(', ', $names));
        ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Schedule Table -->
<div class="card card-soft">
  <div class="card-body">
    <?php if (count($items) === 0): ?>
      <div class="text-center text-muted py-4">
        <div class="mb-2"><i class="bi bi-calendar-x" style="font-size: 3rem;"></i></div>
        <div>Belum ada jadwal untuk bulan ini.</div>
        <div class="small">Klik tombol "Generate Jadwal" untuk membuat jadwal otomatis.</div>
      </div>
    <?php else: 
      // Group items by date
      $grouped = array();
      foreach ($items as $it) {
        $date = $it['schedule_date'];
        if (!isset($grouped[$date])) {
          $grouped[$date] = array();
        }
        $grouped[$date][] = $it;
      }
    ?>
      <div class="table-responsive">
        <table class="table table-sm align-middle table-hover">
          <thead class="table-dark">
            <tr>
              <th>Tanggal</th>
              <th class="hide-mobile">Hari</th>
              <th>Warga Bertugas</th>
              <th style="width: 60px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($grouped as $date => $dayItems): 
              $dayNum = (int)date('w', strtotime($date));
              $dayName = $hariNames[$dayNum];
              $isToday = ($date === date('Y-m-d'));
              $isPast = ($date < date('Y-m-d'));
              $rowClass = $isToday ? 'table-primary' : ($isPast ? 'text-muted' : '');
            ?>
              <tr class="<?php echo $rowClass; ?>">
                <td>
                  <span class="fw-semibold"><?php echo date('d', strtotime($date)); ?></span>
                  <span class="d-inline d-sm-none text-muted"><?php echo substr($dayName, 0, 3); ?></span>
                  <?php if ($isToday): ?>
                    <span class="badge bg-success ms-1">Hari Ini</span>
                  <?php endif; ?>
                </td>
                <td class="hide-mobile"><?php echo htmlspecialchars($dayName); ?></td>
                <td>
                  <?php foreach ($dayItems as $it): 
                    $userName = isset($it['user_name']) && $it['user_name'] ? $it['user_name'] : $it['username'];
                    $blok = isset($it['blok']) ? $it['blok'] : '-';
                  ?>
                    <span class="badge bg-primary me-1 mb-1">
                      <?php echo htmlspecialchars($userName); ?>
                      <small class="opacity-75">(<?php echo htmlspecialchars($blok); ?>)</small>
                    </span>
                  <?php endforeach; ?>
                </td>
                <td>
                  <?php foreach ($dayItems as $it): 
                    $userName = isset($it['user_name']) && $it['user_name'] ? $it['user_name'] : $it['username'];
                  ?>
                  <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/admin/schedules/delete" class="d-inline" onsubmit="return confirm('Hapus jadwal <?php echo htmlspecialchars($userName); ?>?');">
                    <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
                    <input type="hidden" name="id" value="<?php echo (int)$it['id']; ?>">
                    <input type="hidden" name="month" value="<?php echo htmlspecialchars($month); ?>">
                    <button class="btn btn-sm btn-outline-danger mb-1" type="submit" title="Hapus <?php echo htmlspecialchars($userName); ?>"><i class="bi bi-trash"></i></button>
                  </form>
                  <?php endforeach; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
