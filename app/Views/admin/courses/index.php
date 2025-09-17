<div class="container">
  <h3>Daftar Mata Kuliah</h3>
  <a href="<?= base_url('admin/courses/create') ?>" class="btn btn-success mb-2">Tambah Mata Kuliah</a>

  <?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
  <?php endif; ?>

  <table class="table table-bordered">
    <thead>
      <tr><th>ID</th><th>Kode</th><th>Judul</th><th>SKS</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      <?php foreach($courses as $c): ?>
        <tr>
          <td><?= $c['id'] ?></td>
          <td><?= esc($c['code']) ?></td>
          <td><?= esc($c['title']) ?></td>
          <td><?= esc($c['credits']) ?></td>
          <td>
            <a href="<?= base_url('admin/courses/edit/'.$c['id']) ?>" class="btn btn-sm btn-primary">Edit</a>
            <a href="<?= base_url('admin/courses/delete/'.$c['id']) ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
