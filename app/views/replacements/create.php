<?php
$title = 'Minta Pengganti Ronda';
$schedule = isset($schedule) ? $schedule : array();
$csrf = isset($csrf) ? $csrf : '';
$baseUrl = isset($baseUrl) ? $baseUrl : '';

$bulan = array(
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
);

$hariNames = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');

$scheduleDate = isset($schedule['schedule_date']) ? $schedule['schedule_date'] : '';
$ts = strtotime($scheduleDate);
$formattedDate = $hariNames[(int)date('w', $ts)] . ', ' . (int)date('d', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
?>

<div class="row g-3">
  <div class="col-12">
    <div class="card card-soft">
      <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
          <div>
            <h1 class="h4 mb-1"><i class="bi bi-arrow-repeat"></i> Minta Pengganti</h1>
            <div class="text-muted">Ajukan permintaan pengganti untuk jadwal ronda Anda</div>
          </div>
          <a href="<?php echo htmlspecialchars($baseUrl); ?>/" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-8">
    <div class="card card-soft">
      <div class="card-body">
        <div class="alert alert-info mb-4">
          <i class="bi bi-info-circle me-1"></i>
          Anda akan mengajukan permintaan pengganti untuk jadwal ronda pada:
          <div class="fw-bold mt-1" style="font-size: 1.1rem;"><?php echo htmlspecialchars($formattedDate); ?></div>
        </div>

        <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/replacements/create">
          <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
          <input type="hidden" name="schedule_id" value="<?php echo (int)$schedule['id']; ?>">

          <div class="mb-3">
            <label for="reason" class="form-label">Alasan Minta Pengganti <span class="text-danger">*</span></label>
            <textarea class="form-control" id="reason" name="reason" rows="3" required
                      placeholder="Contoh: Ada acara keluarga, sedang sakit, dinas luar kota, dll."></textarea>
            <div class="form-text">Jelaskan alasan Anda tidak bisa ronda pada tanggal tersebut.</div>
          </div>

          <div class="alert alert-warning mb-4">
            <i class="bi bi-exclamation-triangle me-1"></i>
            <strong>Perhatian:</strong> Request pengganti akan diproses oleh Koordinator. 
            Koordinator akan memilihkan pengganti dari daftar warga backup yang tersedia.
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-send"></i> Kirim Request
            </button>
            <a href="<?php echo htmlspecialchars($baseUrl); ?>/" class="btn btn-outline-secondary">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
