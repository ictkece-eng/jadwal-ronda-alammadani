<?php
$title = 'Setujui Request Pengganti';
$request = isset($request) ? $request : array();
$backups = isset($backups) ? $backups : array();
$csrf = isset($csrf) ? $csrf : '';
$baseUrl = isset($baseUrl) ? $baseUrl : '';

$bulan = array(
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
);

$hariNames = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');

$scheduleDate = isset($request['schedule_date']) ? $request['schedule_date'] : '';
$ts = strtotime($scheduleDate);
$formattedDate = $hariNames[(int)date('w', $ts)] . ', ' . (int)date('d', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);

$requesterName = isset($request['requester_name']) ? $request['requester_name'] : '-';
$requesterBlok = isset($request['requester_blok']) ? $request['requester_blok'] : '-';
$requesterPhone = isset($request['requester_phone']) ? $request['requester_phone'] : '';
$reason = isset($request['reason']) ? $request['reason'] : '-';
?>

<div class="row g-3">
  <div class="col-12">
    <div class="card card-soft">
      <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
          <div>
            <h1 class="h4 mb-1"><i class="bi bi-check-circle"></i> Setujui Request Pengganti</h1>
            <div class="text-muted">Pilih warga backup untuk menggantikan</div>
          </div>
          <a href="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/replacements" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-8">
    <div class="card card-soft">
      <div class="card-body">
        <!-- Request Info -->
        <div class="alert alert-info mb-4">
          <h6 class="alert-heading"><i class="bi bi-info-circle"></i> Detail Request</h6>
          <div class="row">
            <div class="col-sm-6">
              <div class="mb-2">
                <strong>Pemohon:</strong> <?php echo htmlspecialchars($requesterName); ?>
                <span class="text-muted">(Blok <?php echo htmlspecialchars($requesterBlok); ?>)</span>
              </div>
              <?php if ($requesterPhone): ?>
                <div class="mb-2">
                  <strong>No HP:</strong> <?php echo htmlspecialchars($requesterPhone); ?>
                </div>
              <?php endif; ?>
            </div>
            <div class="col-sm-6">
              <div class="mb-2">
                <strong>Tanggal Jadwal:</strong> <?php echo htmlspecialchars($formattedDate); ?>
              </div>
              <div class="mb-2">
                <strong>Alasan:</strong> <?php echo htmlspecialchars($reason); ?>
              </div>
            </div>
          </div>
        </div>

        <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/replacements/approve">
          <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
          <input type="hidden" name="id" value="<?php echo (int)$request['id']; ?>">

          <div class="mb-3">
            <label for="backup_id" class="form-label">Pilih Pengganti (Backup) <span class="text-danger">*</span></label>
            <?php if (count($backups) === 0): ?>
              <div class="alert alert-warning mb-0">
                <i class="bi bi-exclamation-triangle"></i> Tidak ada warga backup tersedia. 
                Silakan tambahkan warga dengan role "Backup" atau centang "Juga tersedia sebagai Backup" di data warga.
              </div>
            <?php else: ?>
              <select class="form-select" id="backup_id" name="backup_id" required>
                <option value="">-- Pilih Pengganti --</option>
                <?php foreach ($backups as $b): 
                  $typeLabel = ($b['role'] === 'backup') ? '[Khusus Backup]' : '[Warga]';
                ?>
                  <option value="<?php echo (int)$b['id']; ?>">
                    <?php echo htmlspecialchars($typeLabel . ' ' . $b['name']); ?> 
                    (Blok <?php echo htmlspecialchars($b['blok'] ? $b['blok'] : '-'); ?>)
                    <?php if ($b['phone']): ?> - <?php echo htmlspecialchars($b['phone']); ?><?php endif; ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <div class="form-text">
                <i class="bi bi-info-circle"></i> [Khusus Backup] = warga yang memang khusus sebagai pengganti. [Warga] = warga biasa yang juga bersedia jadi pengganti.
              </div>
            <?php endif; ?>
          </div>

          <div class="mb-4">
            <label for="note" class="form-label">Catatan (opsional)</label>
            <input type="text" class="form-control" id="note" name="note" placeholder="Catatan untuk pemohon">
          </div>

          <div class="d-flex gap-2">
            <?php if (count($backups) > 0): ?>
              <button type="submit" class="btn btn-success">
                <i class="bi bi-check-lg"></i> Setujui & Assign Pengganti
              </button>
            <?php endif; ?>
            <a href="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/replacements" class="btn btn-outline-secondary">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
