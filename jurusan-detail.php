<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = get_db();
$slug = trim($_GET['slug'] ?? '');

$stmt = $pdo->prepare('SELECT * FROM majors WHERE slug = :slug LIMIT 1');
$stmt->execute(['slug' => $slug]);
$major = $stmt->fetch();

if (!$major) {
    http_response_code(404);
    $pageTitle = 'Jurusan Tidak Ditemukan';
    require __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container"><div class="empty-state"><h2>Jurusan Tidak Ditemukan</h2><p>Program keahlian yang Anda cari tidak tersedia atau telah dipindahkan.</p><a href="' . e(url('jurusan.php')) . '" class="btn btn-primary btn-sm" style="margin-top:12px;">Kembali ke Daftar Jurusan</a></div></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$otherMajorsStmt = $pdo->prepare('SELECT code, name, slug FROM majors WHERE id != :id ORDER BY id ASC');
$otherMajorsStmt->execute(['id' => $major['id']]);
$otherMajors = $otherMajorsStmt->fetchAll();

$competencies = lines_to_array($major['competencies']);
$careers      = lines_to_array($major['career_prospects']);
$facilities   = lines_to_array($major['facilities']);

$pageTitle = $major['code'] . ' — ' . $major['name'];
$pageDescription = $major['tagline'];
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner" style="background: linear-gradient(135deg, #0f172a 0%, <?= e($major['accent_color'] ?: '#1e3a8a') ?> 140%);">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Beranda</a>
      <span>/</span>
      <a href="<?= e(url('jurusan.php')) ?>">Jurusan</a>
      <span>/</span>
      <span><?= e($major['code']) ?></span>
    </div>
    <span class="badge" style="background:rgba(255,255,255,0.18);color:#fff;margin-bottom:12px;">
      Kode Kompetensi: <?= e($major['code']) ?>
    </span>
    <h1><?= e($major['name']) ?></h1>
    <p><?= e($major['tagline']) ?></p>
  </div>
</section>

<section class="section">
  <div class="container detail-layout">
    <div class="detail-article">
      <?php if (!empty($major['image'])): ?>
        <div class="detail-cover">
          <img src="<?= e(url($major['image'])) ?>" alt="<?= e($major['name']) ?>">
        </div>
      <?php endif; ?>

      <h2 style="font-size:22px;margin-bottom:14px;">Tentang Program Keahlian</h2>
      <div class="prose">
        <?= nl2paragraphs($major['description']) ?>
      </div>

      <?php if (!empty($competencies)): ?>
        <hr style="border:none;border-top:1px solid var(--border);margin:28px 0;">
        <h3 style="font-size:19px;margin-bottom:14px;">Kompetensi yang Dipelajari</h3>
        <ul class="check-list">
          <?php foreach ($competencies as $item): ?>
            <li>
              <svg class="check-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="20 6 9 17 4 12"/></svg>
              <span><?= e($item) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <?php if (!empty($careers)): ?>
        <hr style="border:none;border-top:1px solid var(--border);margin:28px 0;">
        <h3 style="font-size:19px;margin-bottom:14px;">Prospek Karir Lulusan</h3>
        <div style="display:flex;flex-wrap:wrap;gap:10px;">
          <?php foreach ($careers as $career): ?>
            <span class="badge badge-blue" style="padding:7px 14px;font-size:13px;"><?= e($career) ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($facilities)): ?>
        <hr style="border:none;border-top:1px solid var(--border);margin:28px 0;">
        <h3 style="font-size:19px;margin-bottom:14px;">Fasilitas &amp; Laboratorium Praktik</h3>
        <ul class="check-list">
          <?php foreach ($facilities as $facility): ?>
            <li>
              <svg class="check-icon" style="color:var(--primary);" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 12l2 2 4-4"/></svg>
              <span><?= e($facility) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>

    <aside>
      <div class="sidebar-card">
        <h3>Ringkasan Program</h3>
        <ul class="spec-list">
          <li>
            <span style="color:var(--text-muted);">Kode Program</span>
            <strong><?= e($major['code']) ?></strong>
          </li>
          <li>
            <span style="color:var(--text-muted);">Lama Studi</span>
            <strong><?= e($major['study_duration']) ?></strong>
          </li>
          <li>
            <span style="color:var(--text-muted);">Kuota Penerimaan</span>
            <strong><?= (int) $major['student_quota'] ?> Siswa / Tahun</strong>
          </li>
          <?php if (!empty($major['head_of_program'])): ?>
            <li>
              <span style="color:var(--text-muted);">Ketua Program</span>
              <strong style="text-align:right;"><?= e($major['head_of_program']) ?></strong>
            </li>
          <?php endif; ?>
        </ul>
        <a href="<?= e(url('informasi.php?type=PPDB')) ?>" class="btn btn-primary btn-block" style="margin-top:18px;">
          Daftar Jurusan Ini (PPDB)
        </a>
      </div>

      <?php if (!empty($otherMajors)): ?>
        <div class="sidebar-card">
          <h3>Jurusan Lainnya</h3>
          <div style="display:flex;flex-direction:column;gap:10px;">
            <?php foreach ($otherMajors as $other): ?>
              <a href="<?= e(url('jurusan-detail.php?slug=' . urlencode($other['slug']))) ?>" style="display:flex;align-items:center;justify-content:space-between;padding:10px 12px;border-radius:10px;background:var(--bg-muted);font-size:13.5px;font-weight:600;">
                <span><?= e($other['name']) ?></span>
                <span class="badge badge-blue"><?= e($other['code']) ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </aside>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
