<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = get_db();

$category = trim($_GET['category'] ?? '');
$q = trim($_GET['q'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;
$offset = ($page - 1) * $perPage;

// Ambil daftar kategori unik yang aktif
$categories = $pdo->query(
    "SELECT DISTINCT category FROM articles WHERE status = 'published' ORDER BY category ASC"
)->fetchAll(PDO::FETCH_COLUMN);

$where = ["status = 'published'"];
$params = [];

if ($category !== '') {
    $where[] = 'category = :category';
    $params['category'] = $category;
}
if ($q !== '') {
    $where[] = '(title LIKE :q1 OR excerpt LIKE :q2 OR content LIKE :q3)';
    $like = '%' . $q . '%';
    $params['q1'] = $like;
    $params['q2'] = $like;
    $params['q3'] = $like;
}

$whereSql = implode(' AND ', $where);

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE {$whereSql}");
$countStmt->execute($params);
$totalRows = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalRows / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$listStmt = $pdo->prepare(
    "SELECT * FROM articles WHERE {$whereSql} ORDER BY published_at DESC, id DESC LIMIT :limit OFFSET :offset"
);
foreach ($params as $key => $val) {
    $listStmt->bindValue(':' . $key, $val);
}
$listStmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$listStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$listStmt->execute();
$articles = $listStmt->fetchAll();

$pageTitle = 'Artikel & Berita';
$pageDescription = 'Berita terbaru, prestasi siswa, kemitraan industri, dan artikel edukasi ' . SCHOOL_NAME;
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Beranda</a>
      <span>/</span>
      <span>Artikel &amp; Berita</span>
    </div>
    <h1>Artikel &amp; Berita Sekolah</h1>
    <p>Kabar terbaru seputar prestasi siswa, inovasi pembelajaran vokasi, kemitraan industri, dan kegiatan <?= e(SCHOOL_NAME) ?>.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="toolbar">
      <div class="filter-pills">
        <a href="<?= e(url('artikel.php' . ($q !== '' ? '?q=' . urlencode($q) : ''))) ?>" class="filter-pill <?= $category === '' ? 'active' : '' ?>">Semua</a>
        <?php foreach ($categories as $cat): ?>
          <a href="<?= e(url('artikel.php?category=' . urlencode($cat) . ($q !== '' ? '&q=' . urlencode($q) : ''))) ?>" class="filter-pill <?= $category === $cat ? 'active' : '' ?>">
            <?= e($cat) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <form method="get" action="<?= e(url('artikel.php')) ?>" class="search-box">
        <?php if ($category !== ''): ?>
          <input type="hidden" name="category" value="<?= e($category) ?>">
        <?php endif; ?>
        <input type="search" name="q" value="<?= e($q) ?>" class="search-input" placeholder="Cari artikel...">
        <button type="submit" class="btn btn-primary btn-sm">Cari</button>
      </form>
    </div>

    <?php if (!empty($articles)): ?>
      <div class="grid-3">
        <?php foreach ($articles as $article): ?>
          <article class="article-card">
            <a href="<?= e(url('artikel-detail.php?slug=' . urlencode($article['slug']))) ?>" class="article-thumb">
              <?php if (!empty($article['image'])): ?>
                <img src="<?= e(url($article['image'])) ?>" alt="<?= e($article['title']) ?>" loading="lazy">
              <?php else: ?>
                <div class="article-thumb-fallback">
                  <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                  <span><?= e(SCHOOL_SHORT) ?> &bull; <?= e($article['category']) ?></span>
                </div>
              <?php endif; ?>
              <span class="badge badge-blue article-cat-overlay"><?= e($article['category']) ?></span>
            </a>

            <div class="article-body">
              <div class="article-meta">
                <span><?= e(format_date_id($article['published_at'])) ?></span>
                <span>&bull;</span>
                <span><?= (int) $article['views'] ?> dibaca</span>
              </div>
              <h2 class="article-title">
                <a href="<?= e(url('artikel-detail.php?slug=' . urlencode($article['slug']))) ?>">
                  <?= e($article['title']) ?>
                </a>
              </h2>
              <p class="article-excerpt"><?= e(truncate_text($article['excerpt'], 125)) ?></p>
              <div class="article-footer">
                <span style="color:var(--text-muted);"><?= e($article['author_name']) ?></span>
                <a href="<?= e(url('artikel-detail.php?slug=' . urlencode($article['slug']))) ?>" class="read-more">
                  Baca &rarr;
                </a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <?php if ($totalPages > 1): ?>
        <nav aria-label="Navigasi Halaman Artikel" style="display:flex;justify-content:center;gap:8px;margin-top:36px;flex-wrap:wrap;">
          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php
              $query = array_filter([
                  'category' => $category !== '' ? $category : null,
                  'q'        => $q !== '' ? $q : null,
                  'page'     => $i,
              ]);
            ?>
            <a href="<?= e(url('artikel.php?' . http_build_query($query))) ?>"
               class="btn btn-sm <?= $i === $page ? 'btn-primary' : 'btn-outline' ?>">
              <?= $i ?>
            </a>
          <?php endfor; ?>
        </nav>
      <?php endif; ?>
    <?php else: ?>
      <div class="empty-state">
        <h3>Artikel Tidak Ditemukan</h3>
        <p>Belum ada artikel yang cocok dengan filter atau pencarian Anda.</p>
        <a href="<?= e(url('artikel.php')) ?>" class="btn btn-primary btn-sm" style="margin-top:12px;">Tampilkan Semua Artikel</a>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
