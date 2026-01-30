<?php
/**
 * @var string $baseUrl
 * @var array $item
 * @var string $csrf
 */

$baseUrl = isset($baseUrl) ? $baseUrl : '';
$item = isset($item) ? $item : array();
$csrf = isset($csrf) ? $csrf : '';

$itemId = isset($item['id']) ? (int)$item['id'] : 0;
$itemName = isset($item['name']) ? $item['name'] : '';
$itemBlok = isset($item['blok']) ? $item['blok'] : '';
$itemPhone = isset($item['phone']) ? $item['phone'] : '';
$itemRole = isset($item['role']) ? $item['role'] : 'user';
$isCoordinator = $itemRole === 'coordinator';
$isBackup = $itemRole === 'backup';
$isBackupAvailable = isset($item['is_backup_available']) ? (bool)$item['is_backup_available'] : false;
?>

<?php include __DIR__ . '/../_nav.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Edit Warga</h4>
  <a class="btn btn-outline-secondary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/admin/users/edit" class="row g-3">
      <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
      <input type="hidden" name="id" value="<?php echo $itemId; ?>">

      <div class="col-md-6">
        <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="name" name="name" required
               value="<?php echo htmlspecialchars($itemName); ?>">
      </div>

      <div class="col-md-3">
        <label for="blok" class="form-label">Blok <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="blok" name="blok" required
               value="<?php echo htmlspecialchars($itemBlok); ?>" placeholder="A1, B2, C3">
      </div>

      <div class="col-md-3">
        <label for="phone" class="form-label">No HP <span class="text-danger">*</span></label>
        <input type="tel" class="form-control" id="phone" name="phone" required
               value="<?php echo htmlspecialchars($itemPhone); ?>" placeholder="08xxxxxxxxxx">
      </div>

      <!-- Role Selection -->
      <div class="col-12">
        <label class="form-label">Role</label>
        <div class="d-flex flex-wrap gap-3">
          <div class="form-check">
            <input class="form-check-input" type="radio" name="user_role" id="role_user" value="user"<?php echo (!$isCoordinator && !$isBackup) ? ' checked' : ''; ?>>
            <label class="form-check-label" for="role_user">
              <i class="bi bi-person"></i> Warga
            </label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="user_role" id="role_coordinator" value="coordinator"<?php echo $isCoordinator ? ' checked' : ''; ?>>
            <label class="form-check-label" for="role_coordinator">
              <i class="bi bi-person-badge"></i> Koordinator
            </label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="user_role" id="role_backup" value="backup"<?php echo $isBackup ? ' checked' : ''; ?>>
            <label class="form-check-label" for="role_backup">
              <i class="bi bi-person-plus"></i> Khusus Backup
            </label>
          </div>
        </div>
        <small class="text-muted d-block mt-1">
          <strong>Warga:</strong> Warga biasa yang ikut jadwal ronda. <br>
          <strong>Koordinator:</strong> Dapat mengatur jadwal ronda dan juga ikut dalam jadwal ronda. <br>
          <strong>Khusus Backup:</strong> Hanya sebagai pengganti ronda (tidak ikut jadwal normal).
        </small>
      </div>

      <!-- Backup Availability (for Warga & Koordinator) -->
      <div class="col-12" id="backup_available_section"<?php echo $isBackup ? ' style="display:none;"' : ''; ?>>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" role="switch" id="is_backup_available" name="is_backup_available" value="1"<?php echo $isBackupAvailable ? ' checked' : ''; ?>>
          <label class="form-check-label" for="is_backup_available">
            <i class="bi bi-person-plus text-warning"></i> Juga tersedia sebagai Backup/Pengganti
          </label>
        </div>
        <small class="text-muted">Centang jika warga ini juga bersedia menjadi pengganti ronda warga lain yang berhalangan.</small>
      </div>

      <div class="col-12">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-check-lg"></i> Simpan
        </button>
      </div>
    </form>
  </div>
</div>
