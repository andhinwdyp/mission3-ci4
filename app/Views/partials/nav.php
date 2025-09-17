<?php $role = session()->get('role'); ?>
<nav class="navbar navbar-expand-lg navbar-light bg-light mb-3">
  <div class="container">
    <a class="navbar-brand" href="<?= base_url() ?>">Akademik</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <?php if($role === 'admin'): ?>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/courses') ?>">Mata Kuliah</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/students') ?>">Mahasiswa</a></li>
        <?php elseif($role === 'student'): ?>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('student/dashboard') ?>">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('student/courses') ?>">Daftar Mata Kuliah</a></li>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav">
        <?php if(session()->get('isLoggedIn')): ?>
          <li class="nav-item"><span class="nav-link">Halo, <?= esc(session()->get('name')) ?></span></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('logout') ?>">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('login') ?>">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
