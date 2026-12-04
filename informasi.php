<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = get_db();

$validTypes = ['Pengumuman', 'Agenda', 'PPDB', 'Akademik'];
$type = trim($_GET['type'] ?? '');
if (!in_array($type, $validTypes, true)) {
    $type = '';
}
$q = trim($_GET['q'] ?? '');

$where = ["status = 'active'"];
$params = [];

if ($type !== '') {
    $where[] = 'type = :type';
    $params['type'] = $type;
}
if ($q !== '') {
    $where[] = '(title LIKE :q1 OR summary LIKE :q2 OR content LIKE :q3)';
    $like = '%' . $q . '%';
    $params['q1'] = $like;
    $params['q2'] = $like;
    $params['q3'] = $like;
}

$sql = 'SELECT * FROM informations WHERE ' . implode(' AND ', $where) . ' ORDER BY is_pinned DESC, event_date ASC, created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$informations = $stmt->fetchAll();

$pageTitle = $type !== '' ? 'Informasi ' . $type : 'Informasi Sekolah';
$pageDescription = 'Pengumuman resmi, agenda kegiatan, info PPDB, dan kalender akademik ' . SCHOOL_NAME;
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <div class="breadcrumb">
      <a href="<?= e(url('index.php')) ?>">Beranda</a>
      <span>/</span>
      <span>Informasi</span>
    </div>
    <h1>Informasi &amp; Pengumuman Sekolah</h1>
    <p>Pusat informasi resmi <?= e(SCHOOL_NAME) ?> seputar pengumuman akademik, agenda kegiatan, PPDB, dan pengumuman penting lainnya.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="toolbar">
      <div class="filter-pills">
        <a href="<?= e(url('informasi.php' . ($q !== '' ? '?q=' . urlencode($q) : ''))) ?>" class="filter-pill <?= $type === '' ? 'active' : '' ?>">Semua</a>
        <?php foreach ($validTypes as $t): ?>
          <a href="<?= e(url('informasi.php?type=' . urlencode($t) . ($q !== '' ? '&q=' . urlencode($q) : ''))) ?>" class="filter-pill <?= $type === $t ? 'active' : '' ?>">
            <?= e($t) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <form method="get" action="<?= e(url('informasi.php')) ?>" class="search-box">
        <?php if ($type !== ''): ?>
          <input type="hidden" name="type" value="<?= e($type) ?>">
        <?php endif; ?>
        <input type="search" name="q" value="<?= e($q) ?>" class="search-input" placeholder="Cari informasi atau agenda...">
        <button type="submit" class="btn btn-primary btn-sm">Cari</button>
      </form>
    </div>

    <?php if (!empty($informations)): ?>
      <div class="grid-2">
        <?php foreach ($informations as $info): ?>
          <?php
            $dateRef = $info['event_date'] ?: $info['created_at'];
            $ts = strtotime($dateRef) ?: time();
            $dayNum = date('d', $ts);
            $monthShort = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'][(int) date('n', $ts) - 1] ?? date('M', $ts);
          ?>
          <article class="info-card">
            <div class="info-date-box" aria-hidden="true">
              <div class="info-date-day"><?= e($dayNum) ?></div>
              <div class="info-date-month"><?= e($monthShort) ?></div>
            </div>
            <div class="info-content">
              <div class="info-badges">
                <span class="badge <?= e(info_badge_class($info['type'])) ?>"><?= e($info['type']) ?></span>
                <?php if ((int) $info['is_pinned'] === 1): ?>
                  <span class="badge badge-rose">Disematkan</span>
                <?php endif; ?>
              </div>
              <h2 class="info-title">
                <a href="<?= e(url('informasi-detail.php?slug=' . urlencode($info['slug']))) ?>">
                  <?= e($info['title']) ?>
                </a>
              </h2>
              <p class="info-summary"><?= e(truncate_text($info['summary'], 150)) ?></p>
              <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                <?php if (!empty($info['location'])): ?>
                  <span class="info-location">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <?= e($info['location']) ?>
                  </span>
                <?php else: ?>
                  <span></span>
                <?php endif; ?>
                <a href="<?= e(url('informasi-detail.php?slug=' . urlencode($info['slug']))) ?>" class="read-more" style="font-size:13px;">
                  Selengkapnya &rarr;
                </a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <h3>Informasi Tidak Ditemukan</h3>
        <p>Belum ada informasi yang sesuai dengan filter atau kata kunci Anda.</p>
        <a href="<?= e(url('informasi.php')) ?>" class="btn btn-primary btn-sm" style="margin-top:12px;">Lihat Semua Informasi</a>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
