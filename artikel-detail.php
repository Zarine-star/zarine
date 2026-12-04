<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = get_db();
$slug = trim($_GET['slug'] ?? '');

$stmt = $pdo->prepare("SELECT * FROM articles WHERE slug = :slug AND status = 'published' LIMIT 1");
$stmt->execute(['slug' => $slug]);
$article = $stmt->fetch();

if (!$article) {
    http_response_code(404);
    $pageTitle = 'Artikel Tidak Ditemukan';
    require __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container"><div class="empty-state"><h2>Artikel Tidak Ditemukan</h2><p>Artikel yang Anda cari tidak tersedia atau masih berstatus draft.</p><a href="' . e(url('artikel.php')) . '" class="btn btn-primary btn-sm" style="margin-top:12px;">Kembali ke Daftar Artikel</a></div></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

// Tambah counter pembaca
$updateView = $pdo->prepare('UPDATE articles SET views = views + 1 WHERE id = :id');
$updateView->execute(['id' => $article['id']]);
$article['views'] = (int) $article['views'] + 1;

$relatedStmt = $pdo->prepare(
    "SELECT title, slug, category, published_at FROM articles WHERE id != :id AND status = 'published' ORDER BY published_at DESC LIMIT 4"
);
$relatedStmt->execute(['id' => $article['id']]);
$relatedArticles = $relatedStmt->fetchAll();

$pageTitle = $article['title'];
$pageDescription = $article['excerpt'];
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Beranda</a>
      <span>/</span>
      <a href="<?= e(url('artikel.php')) ?>">Artikel</a>
      <span>/</span>
      <span><?= e($article['category']) ?></span>
    </div>
    <span class="badge badge-blue" style="margin-bottom:12px;"><?= e($article['category']) ?></span>
    <h1><?= e($article['title']) ?></h1>
    <p>
      Oleh <strong><?= e($article['author_name']) ?></strong> &bull;
      <?= e(format_date_id($article['published_at'], true)) ?> &bull;
      <?= (int) $article['views'] ?> kali dibaca
    </p>
  </div>
</section>

<section class="section">
  <div class="container detail-layout">
    <article class="detail-article">
      <?php if (!empty($article['image'])): ?>
        <div class="detail-cover">
          <img src="<?= e(url($article['image'])) ?>" alt="<?= e($article['title']) ?>">
        </div>
      <?php endif; ?>

      <p style="font-size:17px;font-weight:600;color:var(--text-main);margin-top:0;margin-bottom:22px;padding:16px 20px;background:var(--bg-muted);border-left:4px solid var(--primary);border-radius:0 12px 12px 0;">
        <?= e($article['excerpt']) ?>
      </p>

      <div class="prose">
        <?= nl2paragraphs($article['content']) ?>
      </div>

      <div style="margin-top:32px;padding-top:20px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
        <a href="<?= e(url('artikel.php')) ?>" class="btn btn-outline btn-sm">&larr; Kembali ke Semua Artikel</a>
        <a href="<?= e(url('artikel.php?category=' . urlencode($article['category']))) ?>" class="badge badge-blue" style="padding:7px 14px;">
          Kategori: <?= e($article['category']) ?>
        </a>
      </div>
    </article>

    <aside>
      <?php if (!empty($relatedArticles)): ?>
        <div class="sidebar-card">
          <h3>Artikel Lainnya</h3>
          <div style="display:flex;flex-direction:column;gap:14px;">
            <?php foreach ($relatedArticles as $rel): ?>
              <a href="<?= e(url('artikel-detail.php?slug=' . urlencode($rel['slug']))) ?>" style="display:block;padding-bottom:12px;border-bottom:1px dashed var(--border);">
                <span class="badge badge-blue" style="margin-bottom:6px;"><?= e($rel['category']) ?></span>
                <div style="font-size:14px;font-weight:600;color:var(--text-main);line-height:1.4;"><?= e($rel['title']) ?></div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:4px;"><?= e(format_date_id($rel['published_at'])) ?></div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <div class="sidebar-card" style="background:linear-gradient(135deg,#1d4ed8,#0f172a);color:#fff;border:none;">
        <h3 style="color:#fff;border-bottom-color:rgba(255,255,255,0.16);">Info PPDB 2026/2027</h3>
        <p style="font-size:13.5px;color:#dbeafe;margin-top:0;">
          Tertarik bergabung menjadi bagian dari siswa berprestasi di <?= e(SCHOOL_NAME) ?>?
        </p>
        <a href="<?= e(url('informasi.php?type=PPDB')) ?>" class="btn btn-accent btn-block btn-sm">Cek Jadwal PPDB</a>
      </div>
    </aside>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
