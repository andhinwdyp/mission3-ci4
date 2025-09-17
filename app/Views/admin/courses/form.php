<div class="container">
  <?php $isEdit = isset($course); ?>
  <h3><?= $isEdit ? 'Edit' : 'Tambah' ?> Mata Kuliah</h3>
  <form action="<?= $isEdit ? base_url('admin/courses/update/'.$course['id']) : base_url('admin/courses/store') ?>" method="post">
    <?= csrf_field() ?>
    <div class="mb-3">
      <label>Kode</label>
      <input type="text" name="code" class="form-control" value="<?= $isEdit ? esc($course['code']) : '' ?>" required>
    </div>
    <div class="mb-3">
      <label>Judul</label>
      <input type="text" name="title" class="form-control" value="<?= $isEdit ? esc($course['title']) : '' ?>" required>
    </div>
    <div class="mb-3">
      <label>Deskripsi</label>
      <textarea name="description" class="form-control"><?= $isEdit ? esc($course['description']) : '' ?></textarea>
    </div>
    <div class="mb-3">
      <label>SKS</label>
      <input type="number" name="credits" class="form-control" value="<?= $isEdit ? esc($course['credits']) : 3 ?>">
    </div>
    <button class="btn btn-primary"><?= $isEdit ? 'Update' : 'Simpan' ?></button>
  </form>
</div>
