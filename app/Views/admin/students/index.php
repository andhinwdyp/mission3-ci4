<div class="container">
  <h3>Daftar Mahasiswa</h3>
  <a href="<?= base_url('admin/students/create') ?>" class="btn btn-success mb-2">Tambah Mahasiswa</a>

  <?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
  <?php endif; ?>

  <table class="table table-bordered">
    <thead>
      <tr><th>ID</th><th>NIM</th><th>Nama</th><th>Email</th><th>Prodi</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      <?php foreach($students as $s): ?>
        <tr>
          <td><?= $s['id'] ?></td>
          <td><?= esc($s['nim']) ?></td>
          <td><?= esc($s['full_name']) ?></td>
          <td><?= esc($s['email'] ?? '-') ?></td>
          <td><?= esc($s['major']) ?></td>
          <td>
            <a href="<?= base_url('admin/students/edit/'.$s['id']) ?>" class="btn btn-sm btn-primary">Edit</a>
            <a href="<?= base_url('admin/students/delete/'.$s['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
