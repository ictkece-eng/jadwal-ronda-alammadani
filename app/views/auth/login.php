<?php

$title = 'Login';
$csrf = isset($csrf) ? $csrf : '';

?>

<div class="row justify-content-center py-4">
  <div class="col-12 col-md-7 col-lg-5">
    <div class="card card-soft card-login">
      <div class="card-body p-4 p-md-5">
        <div class="text-center mb-4">
          <div class="icon-circle primary mx-auto mb-3">
            <i class="bi bi-shield-lock"></i>
          </div>
          <h1 class="h4 mb-1 fw-bold">Selamat Datang</h1>
          <div class="text-muted">Masuk ke aplikasi Ronda Almadani</div>
        </div>

        <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/login" class="vstack gap-3">
          <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
          
          <div>
            <label class="form-label fw-semibold">Username</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0"><i class="bi bi-person"></i></span>
              <input class="form-control form-control-lg border-start-0" name="username" autocomplete="username" placeholder="Masukkan username" required>
            </div>
          </div>
          
          <div>
            <label class="form-label fw-semibold">Password</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock"></i></span>
              <input type="password" class="form-control form-control-lg border-start-0" name="password" autocomplete="current-password" placeholder="Masukkan password" required>
            </div>
          </div>
          
          <button class="btn btn-primary btn-lg w-100 mt-2" type="submit">
            <i class="bi bi-box-arrow-in-right me-2"></i>Login
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
