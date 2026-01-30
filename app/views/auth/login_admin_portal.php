<?php

$title = 'Login Admin';
$csrf = isset($csrf) ? $csrf : '';

?>

<div class="row justify-content-center py-5">
  <div class="col-12 col-md-7 col-lg-5">
    <div class="card shadow-lg border-0" style="border-radius: 16px; overflow: hidden;">
      <!-- Header Admin - Emas/Gold -->
      <div class="card-header text-center py-4" style="background: linear-gradient(135deg, #C5A028, #D4AF37); border: none;">
        <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
          <i class="bi bi-gear-fill" style="font-size: 2rem; color: #C5A028;"></i>
        </div>
        <h3 class="text-white mb-1 fw-bold">Portal Administrator</h3>
        <p class="text-white-50 mb-0">Kelola Sistem Ronda Almadani</p>
      </div>
      
      <div class="card-body p-4 p-md-5">
        <div class="text-center mb-4">
          <h4 class="fw-bold text-dark mb-1">Login Administrator</h4>
          <p class="text-muted small">Akses penuh ke panel administrasi</p>
        </div>

        <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/coordinator/admin/login" class="vstack gap-3">
          <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
          
          <div>
            <label class="form-label fw-semibold"><i class="bi bi-person-lock me-1"></i>Username Admin</label>
            <input class="form-control form-control-lg" name="username" autocomplete="username" placeholder="Username administrator" required style="border-radius: 10px;">
          </div>
          
          <div>
            <label class="form-label fw-semibold"><i class="bi bi-key me-1"></i>Password</label>
            <input type="password" class="form-control form-control-lg" name="password" autocomplete="current-password" placeholder="Masukkan password" required style="border-radius: 10px;">
          </div>
          
          <button class="btn btn-lg w-100 mt-3 fw-bold text-white" type="submit" style="border-radius: 10px; background: linear-gradient(135deg, #C5A028, #D4AF37);">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk sebagai Admin
          </button>
        </form>
        
        <hr class="my-4">
        
        <div class="text-center small">
          <a href="<?php echo htmlspecialchars($baseUrl); ?>/warga" class="text-decoration-none">Login Warga</a>
          <span class="text-muted mx-2">|</span>
          <a href="<?php echo htmlspecialchars($baseUrl); ?>/coordinator" class="text-decoration-none">Login Koordinator</a>
        </div>
      </div>
    </div>
    
    <div class="text-center mt-3">
      <small class="text-muted">
        <i class="bi bi-shield-lock me-1"></i>Ronda Almadani &copy; <?php echo date('Y'); ?>
      </small>
    </div>
  </div>
</div>
