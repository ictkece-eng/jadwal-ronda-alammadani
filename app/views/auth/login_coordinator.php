<?php

$title = 'Login Koordinator';
$csrf = isset($csrf) ? $csrf : '';

?>

<div class="row justify-content-center py-5">
  <div class="col-12 col-md-7 col-lg-5">
    <div class="card shadow-lg border-0" style="border-radius: 16px; overflow: hidden;">
      <!-- Header Koordinator - Biru -->
      <div class="card-header text-center py-4" style="background: linear-gradient(135deg, #0d6efd, #0dcaf0); border: none;">
        <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
          <i class="bi bi-person-badge-fill text-primary" style="font-size: 2rem;"></i>
        </div>
        <h3 class="text-white mb-1 fw-bold">Portal Koordinator</h3>
        <p class="text-white-50 mb-0">Kelola Jadwal & Request Pengganti</p>
      </div>
      
      <div class="card-body p-4 p-md-5">
        <div class="text-center mb-4">
          <h4 class="fw-bold text-dark mb-1">Login Koordinator</h4>
          <p class="text-muted small">Akses panel koordinator untuk mengelola ronda</p>
        </div>

        <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/login" class="vstack gap-3">
          <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
          
          <div>
            <label class="form-label fw-semibold"><i class="bi bi-person me-1"></i>Username</label>
            <input class="form-control form-control-lg" name="username" autocomplete="username" placeholder="Username koordinator" required style="border-radius: 10px;">
          </div>
          
          <div>
            <label class="form-label fw-semibold"><i class="bi bi-lock me-1"></i>Password</label>
            <input type="password" class="form-control form-control-lg" name="password" autocomplete="current-password" placeholder="Masukkan password" required style="border-radius: 10px;">
          </div>
          
          <button class="btn btn-primary btn-lg w-100 mt-3 fw-bold" type="submit" style="border-radius: 10px;">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk sebagai Koordinator
          </button>
        </form>
        
        <hr class="my-4">
        
        <div class="text-center small">
          <a href="<?php echo htmlspecialchars($baseUrl); ?>/warga" class="text-decoration-none">Login Warga</a>
          <span class="text-muted mx-2">|</span>
          <a href="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/admin" class="text-decoration-none">Login Admin</a>
        </div>
      </div>
    </div>
    
    <div class="text-center mt-3">
      <small class="text-muted">
        <i class="bi bi-shield-check me-1"></i>Ronda Almadani &copy; <?php echo date('Y'); ?>
      </small>
    </div>
  </div>
</div>
