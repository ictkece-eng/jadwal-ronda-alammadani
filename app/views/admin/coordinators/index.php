<?php

$title = 'Admin - Koordinator Ronda';
$items = isset($items) ? $items : array();
$csrf = isset($csrf) ? $csrf : '';
$error = isset($error) ? $error : null;

?>

<?php require __DIR__ . '/../_nav.php'; ?>

<div class="d-flex align-items-center justify-content-between gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">Koordinator Ronda</h1>
    <div class="text-muted">Daftar warga yang menjadi koordinator.</div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin">Dashboard</a>
  </div>
</div>

<?php if ($error): ?>
  <div class="alert alert-danger">
    <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
  </div>
<?php endif; ?>

<div class="alert alert-info">
  <i class="bi bi-info-circle"></i> 
  Untuk menambah koordinator, buka menu <strong>Users</strong> lalu centang "Jadikan sebagai Koordinator" saat menambah/edit user.
</div>

<div class="card card-soft">
  <div class="card-body">
    <?php if (count($items) === 0): ?>
      <div class="text-muted">Belum ada koordinator. Tambahkan melalui menu Users.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-sm align-middle">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Username</th>
              <th>Blok</th>
              <th>No HP</th>
              <th style="width: 100px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $it): 
              $name = isset($it['name']) ? $it['name'] : '';
              $username = isset($it['username']) ? $it['username'] : '';
              $blok = isset($it['blok']) ? $it['blok'] : '';
              $phone = isset($it['phone']) ? $it['phone'] : '';
              $id = isset($it['id']) ? (int)$it['id'] : 0;
            ?>
              <tr>
                <td class="fw-semibold"><?php echo htmlspecialchars($name); ?></td>
                <td><code class="text-primary"><?php echo htmlspecialchars($username); ?></code></td>
                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($blok); ?></span></td>
                <td><?php echo htmlspecialchars($phone); ?></td>
                <td>
                  <a class="btn btn-sm btn-outline-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users/edit?id=<?php echo $id; ?>">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="text-muted small mt-2">Total: <?php echo count($items); ?> koordinator</div>
    <?php endif; ?>
  </div>
</div>
