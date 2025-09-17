<div class="container">
  <?php $isEdit = isset($student); ?>
  <h3><?= $isEdit ? 'Edit' : 'Tambah' ?> Mahasiswa</h3>
  <form action="<?= $isEdit ? base_url('admin/students/update/'.$student['id']) : base_url('admin/students/store') ?>" method="post">
    <?= csrf_field() ?>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" value="<?= $isEdit ? esc($user['email'] ?? '') : '' ?>" required>
    </div>
    <div class="mb-3">
      <label>Password <?= $isEdit ? '(kosongkan jika tidak ingin mengganti)' : '' ?></label>
      <input type="password" name="password" class="form-control" <?= $isEdit ? '' : 'required' ?>>
    </div>
    <div class="mb-3">
      <label>NIM</label>
      <input type="text" name="nim" class="form-control" value="<?= $isEdit ? esc($student['nim']) : '' ?>" required>
    </div>
    <div class="mb-3">
      <label>Nama Lengkap</label>
      <input type="text" name="full_name" class="form-control" value="<?= $isEdit ? esc($student['full_name']) : '' ?>" required>
    </div>
    <div class="mb-3">
      <label>Prodi</label>
      <input type="text" name="major" class="form-control" value="<?= $isEdit ? esc($student['major']) : '' ?>">
    </div>
    <button class="btn btn-primary"><?= $isEdit ? 'Update' : 'Simpan' ?></button>
  </form>
</div>
