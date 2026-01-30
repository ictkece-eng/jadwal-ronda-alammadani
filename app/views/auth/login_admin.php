<?php

$title = 'Login Admin';
$csrf = isset($csrf) ? $csrf : '';

?>

<div class="row justify-content-center">
  <div class="col-12 col-md-7 col-lg-5">
    <div class="card card-soft">
      <div class="card-body p-4">
        <h1 class="h4 mb-1">Login Admin</h1>
        <div class="text-muted mb-3">Masuk untuk akses dashboard.</div>

        <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/admin/login" class="vstack gap-3">
          <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
          <div>
            <label class="form-label">Username</label>
            <input class="form-control" name="username" autocomplete="username" required>
          </div>
          <div>
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" autocomplete="current-password" required>
          </div>
          <button class="btn btn-primary w-100" type="submit">Login</button>
        </form>

        <div class="mt-3 small text-muted">
          User Almadani? <a href="<?php echo htmlspecialchars($baseUrl); ?>/login">Login User</a>
        </div>
      </div>
    </div>
  </div>
</div>
