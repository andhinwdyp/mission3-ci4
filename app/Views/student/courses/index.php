<div class="container">
  <h3>Daftar Mata Kuliah</h3>

  <?php if(session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
  <?php endif; ?>
  <?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
  <?php endif; ?>

  <table class="table table-bordered">
    <thead><tr><th>ID</th><th>Kode</th><th>Judul</th><th>SKS</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php foreach($courses as $c): ?>
        <tr>
          <td><?= $c['id'] ?></td>
          <td><?= esc($c['code']) ?></td>
          <td><?= esc($c['title']) ?></td>
          <td><?= esc($c['credits']) ?></td>
          <td>
            <form action="<?= base_url('student/courses/enroll/'.$c['id']) ?>" method="post" style="display:inline">
              <?= csrf_field() ?>
              <button class="btn btn-sm btn-primary" onclick="return confirm('Enroll mata kuliah ini?')">Enroll</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
