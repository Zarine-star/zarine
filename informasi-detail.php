<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = get_db();
$slug = trim($_GET['slug'] ?? '');

$stmt = $pdo->prepare("SELECT * FROM informations WHERE slug = :slug AND status = 'active' LIMIT 1");
$stmt->execute(['slug' => $slug]);
$info = $stmt->fetch();

if (!$info) {
    http_response_code(404);
    $pageTitle = 'Informasi Tidak Ditemukan';
    require __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container"><div class="empty-state"><h2>Informasi Tidak Ditemukan</h2><p>Informasi yang Anda cari tidak tersedia atau telah diarsipkan.</p><a href="' . e(url('informasi.php')) . '" class="btn btn-primary btn-sm" style="margin-top:12px;">Kembali ke Daftar Informasi</a></div></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$otherStmt = $pdo->prepare("SELECT title, slug, type, event_date, created_at FROM informations WHERE id != :id AND status = 'active' ORDER BY is_pinned DESC, created_at DESC LIMIT 5");
$otherStmt->execute(['id' => $info['id']]);
$otherInfos = $otherStmt->fetchAll();

$pageTitle = $info['title'];
$pageDescription = $info['summary'];
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Beranda</a>
      <span>/</span>
      <a href="<?= e(url('informasi.php')) ?>">Informasi</a>
      <span>/</span>
      <span><?= e($info['type']) ?></span>
    </div>
    <span class="badge <?= e(info_badge_class($info['type'])) ?>" style="margin-bottom:12px;"><?= e($info['type']) ?></span>
    <h1><?= e($info['title']) ?></h1>
    <p><?= e($info['summary']) ?></p>
  </div>
</section>

<section class="section">
  <div class="container detail-layout">
    <article class="detail-article">
      <div style="display:flex;flex-wrap:wrap;gap:18px;padding-bottom:18px;margin-bottom:22px;border-bottom:1px solid var(--border);font-size:13.5px;color:var(--text-muted);">
        <?php if (!empty($info['event_date'])): ?>
          <span>Tanggal Pelaksanaan: <strong style="color:var(--text-main);"><?= e(format_date_id($info['event_date'])) ?></strong></span>
        <?php endif; ?>
        <?php if (!empty($info['location'])): ?>
          <span>Lokasi: <strong style="color:var(--text-main);"><?= e($info['location']) ?></strong></span>
        <?php endif; ?>
        <span>Dipublikasikan: <strong style="color:var(--text-main);"><?= e(format_date_id($info['created_at'])) ?></strong></span>
      </div>

      <div class="prose">
        <?= nl2paragraphs($info['content']) ?>
      </div>

      <div style="margin-top:30px;padding-top:20px;border-top:1px solid var(--border);">
        <a href="<?= e(url('informasi.php')) ?>" class="btn btn-outline btn-sm">&larr; Kembali ke Semua Informasi</a>
      </div>
    </article>

    <aside>
      <div class="sidebar-card">
        <h3>Kontak Layanan Sekolah</h3>
        <p style="font-size:13.5px;color:var(--text-secondary);margin-top:0;">
          Memerlukan konfirmasi lebih lanjut terkait informasi ini? Hubungi sekretariat <?= e(SCHOOL_NAME) ?>.
        </p>
        <ul class="spec-list">
          <li><span style="color:var(--text-muted);">Telepon</span><strong><?= e(SCHOOL_PHONE) ?></strong></li>
          <li><span style="color:var(--text-muted);">Email</span><strong style="word-break:break-all;"><?= e(SCHOOL_EMAIL) ?></strong></li>
        </ul>
      </div>

      <?php if (!empty($otherInfos)): ?>
        <div class="sidebar-card">
          <h3>Informasi Lainnya</h3>
          <div style="display:flex;flex-direction:column;gap:12px;">
            <?php foreach ($otherInfos as $item): ?>
              <a href="<?= e(url('informasi-detail.php?slug=' . urlencode($item['slug']))) ?>" style="display:block;padding-bottom:12px;border-bottom:1px dashed var(--border);">
                <span class="badge <?= e(info_badge_class($item['type'])) ?>" style="margin-bottom:6px;"><?= e($item['type']) ?></span>
                <div style="font-size:14px;font-weight:600;color:var(--text-main);line-height:1.4;"><?= e($item['title']) ?></div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">
                  <?= e(format_date_id($item['event_date'] ?: $item['created_at'])) ?>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </aside>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
