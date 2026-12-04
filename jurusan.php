<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = get_db();
$q = trim($_GET['q'] ?? '');

if ($q !== '') {
    $stmt = $pdo->prepare(
        'SELECT * FROM majors
         WHERE name LIKE :q1 OR code LIKE :q2 OR tagline LIKE :q3 OR description LIKE :q4
         ORDER BY is_featured DESC, id ASC'
    );
    $like = '%' . $q . '%';
    $stmt->execute(['q1' => $like, 'q2' => $like, 'q3' => $like, 'q4' => $like]);
    $majors = $stmt->fetchAll();
} else {
    $majors = $pdo->query('SELECT * FROM majors ORDER BY is_featured DESC, id ASC')->fetchAll();
}

$pageTitle = 'Program Jurusan';
$pageDescription = 'Daftar program keahlian dan kompetensi jurusan di ' . SCHOOL_NAME;
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Beranda</a>
      <span>/</span>
      <span>Program Jurusan</span>
    </div>
    <h1>Kompetensi Keahlian (Jurusan)</h1>
    <p>Kenali seluruh program keahlian di <?= e(SCHOOL_NAME) ?>, lengkap dengan materi kompetensi, fasilitas praktik, dan prospek karir lulusan.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="toolbar">
      <div style="font-size:14.5px;color:var(--text-secondary);">
        Menampilkan <strong><?= count($majors) ?></strong> program keahlian
        <?= $q !== '' ? ' untuk pencarian "<strong>' . e($q) . '</strong>"' : '' ?>
      </div>
      <form method="get" action="<?= e(url('jurusan.php')) ?>" class="search-box">
        <input type="search" name="q" value="<?= e($q) ?>" class="search-input" placeholder="Cari jurusan (mis. PPLG, Otomotif)...">
        <button type="submit" class="btn btn-primary btn-sm">Cari</button>
        <?php if ($q !== ''): ?>
          <a href="<?= e(url('jurusan.php')) ?>" class="btn btn-outline btn-sm">Reset</a>
        <?php endif; ?>
      </form>
    </div>

    <?php if (!empty($majors)): ?>
      <div class="grid-3">
        <?php foreach ($majors as $major): ?>
          <article class="major-card" style="--major-color: <?= e($major['accent_color'] ?: '#2563eb') ?>;">
            <div class="major-head">
              <span class="major-code"><?= e($major['code']) ?></span>
              <span class="major-quota">Kuota <?= (int) $major['student_quota'] ?> Siswa</span>
            </div>
            <h2 class="major-title">
              <a href="<?= e(url('jurusan-detail.php?slug=' . urlencode($major['slug']))) ?>">
                <?= e($major['name']) ?>
              </a>
            </h2>
            <p class="major-tagline"><?= e($major['tagline']) ?></p>

            <div style="font-size:13px;color:var(--text-muted);margin-bottom:16px;">
              <?php if (!empty($major['head_of_program'])): ?>
                <div>Kaprog: <strong style="color:var(--text-secondary);"><?= e($major['head_of_program']) ?></strong></div>
              <?php endif; ?>
            </div>

            <div class="major-meta">
              <span>Durasi: <strong><?= e($major['study_duration']) ?></strong></span>
              <a href="<?= e(url('jurusan-detail.php?slug=' . urlencode($major['slug']))) ?>" class="major-link">
                Pelajari Detail &rarr;
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <h3>Jurusan Tidak Ditemukan</h3>
        <p>Coba kata kunci lain atau lihat seluruh program keahlian kami.</p>
        <a href="<?= e(url('jurusan.php')) ?>" class="btn btn-primary btn-sm" style="margin-top:12px;">Tampilkan Semua</a>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
