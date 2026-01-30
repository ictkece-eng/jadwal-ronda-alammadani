<?php
$title = 'Ajukan Request Jadwal';
$csrf = isset($csrf) ? $csrf : '';
$user = isset($user) ? $user : null;

$userName = 'User';
if ($user && isset($user['name']) && $user['name'] !== '') {
    $userName = $user['name'];
} elseif ($user && isset($user['username'])) {
    $userName = $user['username'];
}

// Date range: Only next month
$nextMonthStart = date('Y-m-01', strtotime('first day of next month'));
$nextMonthEnd = date('Y-m-t', strtotime('last day of next month'));

// Indonesian month name for next month
$bulan = array(
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
);
$nextMonthNum = (int)date('n', strtotime($nextMonthStart));
$nextMonthYear = date('Y', strtotime($nextMonthStart));
$nextMonthName = $bulan[$nextMonthNum] . ' ' . $nextMonthYear;

// Flash messages
$flashError = isset($_SESSION['flash_error']) ? $_SESSION['flash_error'] : '';
$flashSuccess = isset($_SESSION['flash_success']) ? $_SESSION['flash_success'] : '';
unset($_SESSION['flash_error'], $_SESSION['flash_success']);
?>

<!-- Simple nav for user -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="<?php echo htmlspecialchars($baseUrl); ?>/">
      <i class="bi bi-shield-check"></i> Ronda Almadani
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUser">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navUser">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="<?php echo htmlspecialchars($baseUrl); ?>/">
            <i class="bi bi-house"></i> Beranda
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="<?php echo htmlspecialchars($baseUrl); ?>/requests">
            <i class="bi bi-calendar-plus"></i> Request Jadwal
          </a>
        </li>
      </ul>
      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($userName); ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/logout">
                <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
                <button class="dropdown-item text-danger" type="submit">
                  <i class="bi bi-box-arrow-right"></i> Logout
                </button>
              </form>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <?php if ($flashError): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?php echo htmlspecialchars($flashError); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
      <div class="card card-soft">
        <div class="card-header">
          <h5 class="mb-0"><i class="bi bi-calendar-plus"></i> Ajukan Request Jadwal Ronda</h5>
        </div>
        <div class="card-body">
          <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/requests/store">
            <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">

            <div class="alert alert-info mb-3">
              <i class="bi bi-calendar-month"></i> 
              Request jadwal untuk bulan: <strong><?php echo htmlspecialchars($nextMonthName); ?></strong>
            </div>

            <div class="mb-3">
              <label for="requested_date" class="form-label">Tanggal yang Diinginkan <span class="text-danger">*</span></label>
              <input type="date" class="form-control" id="requested_date" name="requested_date" 
                     min="<?php echo $nextMonthStart; ?>" max="<?php echo $nextMonthEnd; ?>" required>
              <div class="form-text">Pilih tanggal di bulan <?php echo htmlspecialchars($nextMonthName); ?> untuk bertugas ronda.</div>
            </div>

            <div class="mb-4">
              <label for="reason" class="form-label">Alasan (Opsional)</label>
              <textarea class="form-control" id="reason" name="reason" rows="3" 
                        placeholder="Contoh: Saya ingin tukar jadwal dengan tanggal ini"></textarea>
              <div class="form-text">Berikan alasan jika diperlukan.</div>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary">
                <i class="bi bi-send"></i> Kirim Request
              </button>
              <a href="<?php echo htmlspecialchars($baseUrl); ?>/requests" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
              </a>
            </div>
          </form>
        </div>
      </div>

      <div class="card card-soft mt-3">
        <div class="card-body">
          <h6 class="text-muted mb-2"><i class="bi bi-info-circle"></i> Informasi</h6>
          <ul class="mb-0 small text-muted">
            <li>Request jadwal hanya untuk bulan <strong><?php echo htmlspecialchars($nextMonthName); ?></strong>.</li>
            <li>Request akan ditinjau oleh koordinator/admin.</li>
            <li>Anda akan melihat status request di halaman ini.</li>
            <li>Jika disetujui, jadwal akan otomatis ditambahkan.</li>
            <li>Anda bisa membatalkan request selama masih berstatus "Menunggu".</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
