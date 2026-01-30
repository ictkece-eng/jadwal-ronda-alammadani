<?php

$title = 'Login Warga';
$csrf = isset($csrf) ? $csrf : '';

?>

<div class="row justify-content-center py-5">
  <div class="col-12 col-md-7 col-lg-5">
    <div class="card shadow-lg border-0" style="border-radius: 16px; overflow: hidden;">
      <!-- Header Warga - Hijau -->
      <div class="card-header text-center py-4" style="background: linear-gradient(135deg, #28a745, #20c997); border: none;">
        <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
          <i class="bi bi-house-door-fill text-success" style="font-size: 2rem;"></i>
        </div>
        <h3 class="text-white mb-1 fw-bold">Portal Warga</h3>
        <p class="text-white-50 mb-0">Sistem Ronda RT 08 / RW 20</p>
      </div>
      
      <div class="card-body p-4 p-md-5">
        <div class="text-center mb-4">
          <h4 class="fw-bold text-dark mb-1">Selamat Datang</h4>
          <p class="text-muted small">Masuk untuk melihat jadwal ronda Anda</p>
        </div>

        <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/warga/login" class="vstack gap-3">
          <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
          
          <div>
            <label class="form-label fw-semibold"><i class="bi bi-person me-1"></i>Username</label>
            <input class="form-control form-control-lg" name="username" autocomplete="username" placeholder="Masukkan username Anda" required style="border-radius: 10px;">
          </div>
          
          <div>
            <label class="form-label fw-semibold"><i class="bi bi-lock me-1"></i>Password</label>
            <input type="password" class="form-control form-control-lg" name="password" autocomplete="current-password" placeholder="Masukkan password" required style="border-radius: 10px;">
          </div>
          
          <button class="btn btn-success btn-lg w-100 mt-3 fw-bold" type="submit" style="border-radius: 10px;">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk sebagai Warga
          </button>
        </form>
        
        <hr class="my-4">
        
        <div class="text-center small">
          <span class="text-muted">Bukan warga?</span>
          <a href="<?php echo htmlspecialchars($baseUrl); ?>/coordinator" class="text-decoration-none ms-1">Login Koordinator</a>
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
