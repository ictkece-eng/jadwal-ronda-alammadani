<?php

$title = 'Edit Koordinator';
$item = isset($item) ? $item : array();
$csrf = isset($csrf) ? $csrf : '';

$itemId = isset($item['id']) ? (int)$item['id'] : 0;
$itemName = isset($item['name']) ? $item['name'] : '';
$itemPhone = isset($item['phone']) ? $item['phone'] : '';
$itemArea = isset($item['area']) ? $item['area'] : '';

?>

<?php require __DIR__ . '/../_nav.php'; ?>

<div class="d-flex align-items-center justify-content-between gap-2 mb-3">
  <h1 class="h4 mb-0">Edit Koordinator</h1>
  <a class="btn btn-outline-secondary" href="<?php echo htmlspecialchars($baseUrl); ?>/admin/coordinators">Kembali</a>
</div>

<div class="card card-soft">
  <div class="card-body">
    <form method="post" action="<?php echo htmlspecialchars($baseUrl); ?>/admin/coordinators/edit" class="row g-3">
      <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrf); ?>">
      <input type="hidden" name="id" value="<?php echo $itemId; ?>">

      <div class="col-12 col-md-6">
        <label class="form-label">Nama <span class="text-danger">*</span></label>
        <input class="form-control" name="name" value="<?php echo htmlspecialchars($itemName); ?>" required>
      </div>

      <div class="col-12 col-md-6">
        <label class="form-label">No HP</label>
        <input class="form-control" name="phone" value="<?php echo htmlspecialchars($itemPhone); ?>" placeholder="0812xxxx">
      </div>

      <div class="col-12">
        <label class="form-label">Wilayah</label>
        <input class="form-control" name="area" value="<?php echo htmlspecialchars($itemArea); ?>" placeholder="Blok A">
      </div>

      <div class="col-12">
        <button class="btn btn-primary" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>
