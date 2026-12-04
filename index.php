<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pdo = get_db();

// Ambil jurusan unggulan (maksimal 6)
$majors = $pdo->query(
    'SELECT * FROM majors ORDER BY is_featured DESC, id ASC LIMIT 6'
)->fetchAll();

// Ambil informasi terbaru & tersemat untuk hero dan section informasi
$heroInfos = $pdo->query(
    "SELECT * FROM informations WHERE status = 'active' ORDER BY is_pinned DESC, event_date ASC, created_at DESC LIMIT 3"
)->fetchAll();

$latestInfos = $pdo->query(
    "SELECT * FROM informations WHERE status = 'active' ORDER BY is_pinned DESC, created_at DESC LIMIT 4"
)->fetchAll();

// Ambil 3 artikel terbaru yang dipublikasikan
$latestArticles = $pdo->query(
    "SELECT * FROM articles WHERE status = 'published' ORDER BY published_at DESC, id DESC LIMIT 3"
)->fetchAll();

$totalMajors = (int) $pdo->query('SELECT COUNT(*) FROM majors')->fetchColumn();

$pageTitle = 'Beranda';
$pageDescription = SCHOOL_NAME . ' — ' . SCHOOL_TAGLINE;
require __DIR__ . '/includes/header.php';
?>

<!-- HERO SECTION -->
<section class="hero">
  <div class="container hero-grid">
    <div>
      <div class="hero-eyebrow">
        <span>SMK Pusat Keunggulan &bull; Akreditasi <?= e(SCHOOL_ACCREDITATION) ?></span>
      </div>
      <h1 class="hero-title">
        Mencetak Generasi <span>Vokasi Cerdas</span>, Terampil &amp; Siap Industri
      </h1>
      <p class="hero-desc">
        <?= e(SCHOOL_NAME) ?> menghadirkan pendidikan kejuruan modern berbasis Teaching Factory, sertifikasi kompetensi BNSP, dan kemitraan erat bersama puluhan perusahaan nasional.
      </p>
      <div class="hero-actions">
        <a href="<?= e(url('jurusan.php')) ?>" class="btn btn-accent">
          Jelajahi <?= $totalMajors ?> Jurusan
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
        <a href="<?= e(url('informasi.php?type=PPDB')) ?>" class="btn btn-ghost-light">
          Info PPDB 2026/2027
        </a>
      </div>

      <div class="hero-stats">
        <div>
          <div class="stat-value"><?= $totalMajors ?>+</div>
          <div class="stat-label">Program Keahlian</div>
        </div>
        <div>
          <div class="stat-value">40+</div>
          <div class="stat-label">Mitra Industri</div>
        </div>
        <div>
          <div class="stat-value">94%</div>
          <div class="stat-label">Terserap Kerja &amp; Kuliah</div>
        </div>
      </div>
    </div>

    <!-- Papan Informasi Cepat -->
    <aside class="hero-panel" aria-label="Papan Informasi Terkini">
      <div class="hero-panel-head">
        <span class="hero-panel-title">Papan Informasi Sekolah</span>
        <a href="<?= e(url('informasi.php')) ?>" style="font-size:13px;color:#93c5fd;font-weight:600;">Lihat Semua &rarr;</a>
      </div>

      <div class="hero-info-list">
        <?php if (!empty($heroInfos)): ?>
          <?php foreach ($heroInfos as $info): ?>
            <a href="<?= e(url('informasi-detail.php?slug=' . urlencode($info['slug']))) ?>" class="hero-info-item">
              <div class="hero-info-top">
                <span class="badge <?= e(info_badge_class($info['type'])) ?>"><?= e($info['type']) ?></span>
                <span class="hero-info-date">
                  <?= $info['event_date'] ? e(format_date_id($info['event_date'])) : e(format_date_id($info['created_at'])) ?>
                </span>
              </div>
              <h4><?= e($info['title']) ?></h4>
              <p><?= e(truncate_text($info['summary'], 90)) ?></p>
            </a>
          <?php endforeach; ?>
        <?php else: ?>
          <p style="color:#cbd5e1;font-size:14px;margin:0;">Belum ada informasi terbaru saat ini.</p>
        <?php endif; ?>
      </div>
    </aside>
  </div>
</section>

<!-- SECTION: PROGRAM JURUSAN -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-kicker">Kompetensi Keahlian</span>
        <h2 class="section-title">Pilih Jurusan Sesuai Minat &amp; Bakatmu</h2>
        <p class="section-subtitle">Kurikulum terintegrasi dunia usaha dan industri dengan fasilitas laboratorium praktik modern.</p>
      </div>
      <a href="<?= e(url('jurusan.php')) ?>" class="btn btn-outline btn-sm">Semua Jurusan &rarr;</a>
    </div>

    <?php if (!empty($majors)): ?>
      <div class="grid-3">
        <?php foreach ($majors as $major): ?>
          <article class="major-card" style="--major-color: <?= e($major['accent_color'] ?: '#2563eb') ?>;">
            <div class="major-head">
              <span class="major-code"><?= e($major['code']) ?></span>
              <span class="major-quota">Kuota <?= (int) $major['student_quota'] ?> Siswa</span>
            </div>
            <h3 class="major-title">
              <a href="<?= e(url('jurusan-detail.php?slug=' . urlencode($major['slug']))) ?>">
                <?= e($major['name']) ?>
              </a>
            </h3>
            <p class="major-tagline"><?= e($major['tagline']) ?></p>
            <div class="major-meta">
              <span>Masa Studi: <strong><?= e($major['study_duration']) ?></strong></span>
              <a href="<?= e(url('jurusan-detail.php?slug=' . urlencode($major['slug']))) ?>" class="major-link">
                Detail &rarr;
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <h3>Data Jurusan Belum Tersedia</h3>
        <p>Silakan tambahkan program keahlian melalui panel admin.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- SECTION: INFORMASI & AGENDA -->
<section class="section section-muted">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-kicker">Pusat Informasi</span>
        <h2 class="section-title">Pengumuman, Agenda &amp; Info Akademik</h2>
        <p class="section-subtitle">Ikuti perkembangan jadwal ujian, agenda kegiatan sekolah, bursa kerja, dan informasi PPDB resmi.</p>
      </div>
      <a href="<?= e(url('informasi.php')) ?>" class="btn btn-outline btn-sm">Lihat Semua Informasi &rarr;</a>
    </div>

    <?php if (!empty($latestInfos)): ?>
      <div class="grid-2">
        <?php foreach ($latestInfos as $info): ?>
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
                  <span class="badge badge-rose">Penting</span>
                <?php endif; ?>
              </div>
              <h3 class="info-title">
                <a href="<?= e(url('informasi-detail.php?slug=' . urlencode($info['slug']))) ?>">
                  <?= e($info['title']) ?>
                </a>
              </h3>
              <p class="info-summary"><?= e(truncate_text($info['summary'], 125)) ?></p>
              <?php if (!empty($info['location'])): ?>
                <div class="info-location">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                  <span><?= e($info['location']) ?></span>
                </div>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <h3>Belum Ada Informasi Aktif</h3>
        <p>Pengumuman dan agenda sekolah terbaru akan tampil di sini.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- SECTION: ARTIKEL TERBARU -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="section-kicker">Kabar Sekolah</span>
        <h2 class="section-title">Artikel &amp; Berita Terbaru</h2>
        <p class="section-subtitle">Dokumentasi prestasi siswa, kemitraan dunia industri, dan ragam kegiatan inspiratif di <?= e(SCHOOL_NAME) ?>.</p>
      </div>
      <a href="<?= e(url('artikel.php')) ?>" class="btn btn-outline btn-sm">Semua Artikel &rarr;</a>
    </div>

    <?php if (!empty($latestArticles)): ?>
      <div class="grid-3">
        <?php foreach ($latestArticles as $article): ?>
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
              <h3 class="article-title">
                <a href="<?= e(url('artikel-detail.php?slug=' . urlencode($article['slug']))) ?>">
                  <?= e($article['title']) ?>
                </a>
              </h3>
              <p class="article-excerpt"><?= e(truncate_text($article['excerpt'], 120)) ?></p>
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
    <?php else: ?>
      <div class="empty-state">
        <h3>Belum Ada Artikel</h3>
        <p>Tambahkan artikel pertama melalui dashboard admin.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- CTA BANNER -->
<section class="section" style="padding-top:10px;">
  <div class="container">
    <div class="cta-banner">
      <div>
        <h2>Siap Bergabung Bersama <?= e(SCHOOL_NAME) ?>?</h2>
        <p>Dapatkan informasi jadwal pendaftaran PPDB, jalur prestasi, serta konsultasi pemilihan jurusan bersama tim kami.</p>
      </div>
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <a href="<?= e(url('informasi.php?type=PPDB')) ?>" class="btn btn-accent">Lihat Syarat PPDB</a>
        <a href="<?= e(url('jurusan.php')) ?>" class="btn btn-ghost-light">Bandingkan Jurusan</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
