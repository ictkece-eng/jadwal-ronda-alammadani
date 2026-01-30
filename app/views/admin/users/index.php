<?php
/**
 * @var string $baseUrl
 * @var array $items
 * @var array $pagination
 * @var string $search
 * @var string $csrf
 */

$baseUrl = isset($baseUrl) ? $baseUrl : '';
$items = isset($items) ? $items : array();
$pagination = isset($pagination) ? $pagination : array('total' => 0, 'page' => 1, 'perPage' => 10, 'totalPages' => 0);
$search = isset($search) ? $search : '';
$csrf = isset($csrf) ? $csrf : '';

$currentPage = isset($pagination['page']) ? (int)$pagination['page'] : 1;
$totalPages = isset($pagination['totalPages']) ? (int)$pagination['totalPages'] : 0;
$total = isset($pagination['total']) ? (int)$pagination['total'] : 0;
$perPage = isset($pagination['perPage']) ? (int)$pagination['perPage'] : 10;

// Calculate row number start
$startNum = ($currentPage - 1) * $perPage;
?>

<?php include __DIR__ . '/../_nav.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0"><i class="bi bi-people me-2"></i>Data Warga</h4>
  <a class="btn btn-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users/create">
    <i class="bi bi-plus-lg"></i> Tambah Warga
  </a>
</div>

<!-- Search Box -->
<div class="card card-soft mb-3">
  <div class="card-body py-2">
    <form method="get" action="<?php echo htmlspecialchars($baseUrl); ?>/admin/users" class="d-flex align-items-center gap-2">
      <div class="input-group flex-grow-1">
        <span class="input-group-text bg-white border-end-0">
          <i class="bi bi-search"></i>
        </span>
        <input type="text" class="form-control border-start-0" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Cari nama, blok, atau no HP...">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-search"></i><span class="d-none d-sm-inline"> Cari</span>
        </button>
        <?php if ($search !== ''): ?>
          <a href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users" class="btn btn-outline-secondary">
            <i class="bi bi-x-lg"></i><span class="d-none d-sm-inline"> Reset</span>
          </a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<?php if ($search !== ''): ?>
  <div class="alert alert-info py-2 mb-3">
    <i class="bi bi-info-circle me-1"></i>
    Menampilkan hasil pencarian untuk: <strong>"<?php echo htmlspecialchars($search); ?>"</strong>
    (<?php echo $total; ?> hasil)
  </div>
<?php endif; ?>

<?php if (empty($items)): ?>
  <div class="alert alert-warning">
    <?php if ($search !== ''): ?>
      <i class="bi bi-exclamation-circle me-1"></i>
      Tidak ada warga yang cocok dengan pencarian "<?php echo htmlspecialchars($search); ?>".
    <?php else: ?>
      <i class="bi bi-info-circle me-1"></i>
      Belum ada data warga.
    <?php endif; ?>
  </div>
<?php else: ?>
  <div class="card card-soft">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
            <tr>
              <th style="width: 50px" class="hide-mobile">#</th>
              <th>Nama</th>
              <th class="hide-mobile">Username</th>
              <th>Blok</th>
              <th class="hide-mobile">No HP</th>
              <th>Role</th>
              <th class="text-end" style="width: 100px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            $num = $startNum;
            foreach ($items as $it): 
              $num++;
              $role = isset($it['role']) ? $it['role'] : '';
              $name = isset($it['name']) && $it['name'] ? $it['name'] : '-';
              $username = isset($it['username']) && $it['username'] ? $it['username'] : '-';
              $blok = isset($it['blok']) && $it['blok'] ? $it['blok'] : '-';
              $phone = isset($it['phone']) && $it['phone'] ? $it['phone'] : '-';
              $isBackupAvailable = isset($it['is_backup_available']) ? (bool)$it['is_backup_available'] : false;
            ?>
            <tr>
              <td class="text-muted hide-mobile"><?php echo $num; ?></td>
              <td class="fw-semibold"><?php echo htmlspecialchars($name); ?></td>
              <td class="hide-mobile"><code class="text-primary"><?php echo htmlspecialchars($username); ?></code></td>
              <td><span class="badge bg-secondary"><?php echo htmlspecialchars($blok); ?></span></td>
              <td class="hide-mobile"><?php echo htmlspecialchars($phone); ?></td>
              <td>
                <?php if ($role === 'coordinator'): ?>
                  <span class="badge bg-success"><i class="bi bi-person-badge"></i><span class="d-none d-sm-inline"> Koordinator</span></span>
                <?php elseif ($role === 'backup'): ?>
                  <span class="badge bg-warning text-dark"><i class="bi bi-person-plus"></i><span class="d-none d-sm-inline"> Backup</span></span>
                <?php else: ?>
                  <span class="badge bg-primary"><i class="bi bi-person"></i><span class="d-none d-sm-inline"> Warga</span></span>
                  <?php if ($isBackupAvailable): ?>
                    <span class="badge bg-info text-dark" title="Juga tersedia sebagai backup"><i class="bi bi-arrow-repeat"></i><span class="d-none d-sm-inline"> +Backup</span></span>
                  <?php endif; ?>
                <?php endif; ?>
              </td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users/edit?id=<?php echo (int)$it['id']; ?>" title="Edit">
                  <i class="bi bi-pencil"></i>
                </a>
                <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/admin/users/delete" class="d-inline" onsubmit="return confirm('Hapus warga ini?');">
                  <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
                  <input type="hidden" name="id" value="<?php echo (int)$it['id']; ?>">
                  <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  
  <!-- Pagination Info & Navigation -->
  <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 gap-2">
    <div class="text-muted small">
      Menampilkan <?php echo $startNum + 1; ?> - <?php echo min($startNum + count($items), $total); ?> dari <?php echo $total; ?> warga
    </div>
    
    <?php if ($totalPages > 1): ?>
      <nav aria-label="Page navigation">
        <ul class="pagination pagination-sm mb-0">
          <!-- Previous -->
          <?php if ($currentPage > 1): ?>
            <li class="page-item">
              <a class="page-link" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users?page=<?php echo $currentPage - 1; ?><?php echo $search !== '' ? '&search=' . urlencode($search) : ''; ?>">
                <i class="bi bi-chevron-left"></i>
              </a>
            </li>
          <?php else: ?>
            <li class="page-item disabled">
              <span class="page-link"><i class="bi bi-chevron-left"></i></span>
            </li>
          <?php endif; ?>
          
          <!-- Page Numbers -->
          <?php
          // Show max 5 page numbers
          $startPage = max(1, $currentPage - 2);
          $endPage = min($totalPages, $currentPage + 2);
          
          // Adjust if near start or end
          if ($currentPage <= 3) {
            $endPage = min($totalPages, 5);
          }
          if ($currentPage >= $totalPages - 2) {
            $startPage = max(1, $totalPages - 4);
          }
          
          // First page
          if ($startPage > 1): ?>
            <li class="page-item">
              <a class="page-link" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users?page=1<?php echo $search !== '' ? '&search=' . urlencode($search) : ''; ?>">1</a>
            </li>
            <?php if ($startPage > 2): ?>
              <li class="page-item disabled"><span class="page-link">...</span></li>
            <?php endif; ?>
          <?php endif; ?>
          
          <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
            <li class="page-item <?php echo $i === $currentPage ? 'active' : ''; ?>">
              <a class="page-link" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users?page=<?php echo $i; ?><?php echo $search !== '' ? '&search=' . urlencode($search) : ''; ?>"><?php echo $i; ?></a>
            </li>
          <?php endfor; ?>
          
          <!-- Last page -->
          <?php if ($endPage < $totalPages): ?>
            <?php if ($endPage < $totalPages - 1): ?>
              <li class="page-item disabled"><span class="page-link">...</span></li>
            <?php endif; ?>
            <li class="page-item">
              <a class="page-link" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users?page=<?php echo $totalPages; ?><?php echo $search !== '' ? '&search=' . urlencode($search) : ''; ?>"><?php echo $totalPages; ?></a>
            </li>
          <?php endif; ?>
          
          <!-- Next -->
          <?php if ($currentPage < $totalPages): ?>
            <li class="page-item">
              <a class="page-link" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/users?page=<?php echo $currentPage + 1; ?><?php echo $search !== '' ? '&search=' . urlencode($search) : ''; ?>">
                <i class="bi bi-chevron-right"></i>
              </a>
            </li>
          <?php else: ?>
            <li class="page-item disabled">
              <span class="page-link"><i class="bi bi-chevron-right"></i></span>
            </li>
          <?php endif; ?>
        </ul>
      </nav>
    <?php endif; ?>
  </div>
<?php endif; ?>
