document.addEventListener('DOMContentLoaded', () => {
  if (window.ZarineChibi) {
    window.ZarineChibi.init();
  }

  // Toast Helper
  const toastEl = document.getElementById('toast');
  let toastTimer = null;
  function showToast(msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toastEl.classList.remove('show'), 2600);
  }

  // Theme Toggle
  const htmlEl = document.documentElement;
  const themeBtn = document.getElementById('theme-toggle');
  const savedTheme = localStorage.getItem('zarine-theme');
  if (savedTheme === 'dark' || savedTheme === 'light') {
    htmlEl.setAttribute('data-theme', savedTheme);
  }

  themeBtn?.addEventListener('click', () => {
    const next = htmlEl.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    htmlEl.setAttribute('data-theme', next);
    localStorage.setItem('zarine-theme', next);
    showToast(next === 'dark' ? '🌙 Mode Malam Pastel aktif!' : '☀️ Mode Cerah Sakura aktif!');
  });

  // Mobile Nav Toggle
  const mobileMenuBtn = document.getElementById('mobile-menu-btn');
  const navLinks = document.getElementById('nav-links');
  mobileMenuBtn?.addEventListener('click', () => {
    const isOpen = navLinks.classList.toggle('open');
    mobileMenuBtn.setAttribute('aria-expanded', String(isOpen));
  });

  navLinks?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
      navLinks.classList.remove('open');
      mobileMenuBtn?.setAttribute('aria-expanded', 'false');
    });
  });

  // Typewriter Effect
  const roles = [
    'Creative UI/UX Designer',
    'Chibi Digital Illustrator',
    'Frontend Motion Crafter',
    'Pastel Aesthetic Enthusiast'
  ];
  const typeEl = document.getElementById('typewriter-role');
  let roleIdx = 0;
  let charIdx = 0;
  let deleting = false;

  function tickTypewriter() {
    if (!typeEl) return;
    const current = roles[roleIdx];
    if (!deleting) {
      charIdx++;
      typeEl.textContent = current.slice(0, charIdx);
      if (charIdx === current.length) {
        deleting = true;
        setTimeout(tickTypewriter, 1600);
        return;
      }
      setTimeout(tickTypewriter, 70);
    } else {
      charIdx--;
      typeEl.textContent = current.slice(0, charIdx);
      if (charIdx === 0) {
        deleting = false;
        roleIdx = (roleIdx + 1) % roles.length;
        setTimeout(tickTypewriter, 320);
        return;
      }
      setTimeout(tickTypewriter, 38);
    }
  }
  tickTypewriter();

  // Scroll Reveal & Count-up
  const revealEls = document.querySelectorAll('.reveal');
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('visible');

        // Animate stats inside this revealed block
        entry.target.querySelectorAll('.stat-num[data-target]').forEach((numEl) => {
          if (numEl.dataset.done) return;
          numEl.dataset.done = '1';
          const target = Number(numEl.dataset.target);
          const duration = 1100;
          const start = performance.now();

          function updateCount(now) {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            numEl.textContent = Math.round(eased * target);
            if (progress < 1) requestAnimationFrame(updateCount);
          }
          requestAnimationFrame(updateCount);
        });

        observer.unobserve(entry.target);
      });
    },
    { threshold: 0.14 }
  );
  revealEls.forEach((el) => observer.observe(el));

  // Hero Photo & Chibi Interactive Reactions
  const heroPhotoStage = document.getElementById('hero-photo-stage');
  const heroChibiWrap = document.getElementById('hero-chibi-container');
  const heroBubble = document.getElementById('hero-chibi-bubble');
  const stageLabel = document.getElementById('stage-label');
  const chibiQuotes = [
    'Hai! Aku Zarine Zaviera~ ✨',
    'Yuk bikin desain web yang seru! 🎨',
    'Coba klik aksesoris chibi di bawah! 🎀',
    'Jangan lupa istirahat & minum boba~ 🧋',
    'Semangat berkarya hari ini! 💖'
  ];
  let quoteIdx = 0;

  function triggerChibiReaction(targetEl) {
    const el = targetEl || heroPhotoStage || heroChibiWrap;
    if (el) {
      el.classList.remove('boop');
      void el.offsetWidth;
      el.classList.add('boop');
    }

    quoteIdx = (quoteIdx + 1) % chibiQuotes.length;
    if (heroBubble) heroBubble.textContent = chibiQuotes[quoteIdx];
    window.ZarineChibi?.burstChibiStickers(8);
  }

  heroPhotoStage?.addEventListener('click', () => triggerChibiReaction(heroPhotoStage));
  heroPhotoStage?.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      triggerChibiReaction(heroPhotoStage);
    }
  });

  heroChibiWrap?.addEventListener('click', () => triggerChibiReaction(heroChibiWrap));
  heroChibiWrap?.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      triggerChibiReaction(heroChibiWrap);
    }
  });

  // Switch between Photo + Chibi Overlay and Chibi Avatar Mode
  document.querySelectorAll('.stage-switch-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const mode = btn.dataset.stageMode;
      document.querySelectorAll('.stage-switch-btn').forEach((b) => {
        const active = b === btn;
        b.classList.toggle('active', active);
        b.setAttribute('aria-selected', String(active));
      });

      const showPhoto = mode === 'photo';
      heroPhotoStage?.classList.toggle('hidden', !showPhoto);
      heroChibiWrap?.classList.toggle('hidden', showPhoto);
      if (stageLabel) {
        stageLabel.textContent = showPhoto
          ? 'Zarine Zaviera • Chibi Overlay'
          : 'Zarine Chibi v2.0';
      }
    });
  });

  // Accessory & Mood Controls (synced across Hero Pills & Studio)
  document.querySelectorAll('[data-acc]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const key = btn.dataset.acc;
      window.ZarineChibi?.toggleAccessory(key);
    });
  });

  document.querySelectorAll('[data-mood]').forEach((btn) => {
    btn.addEventListener('click', () => {
      window.ZarineChibi?.setMood(btn.dataset.mood);
    });
  });

  document.getElementById('randomize-chibi-btn')?.addEventListener('click', () => {
    window.ZarineChibi?.randomizeChibi();
    showToast('🎲 Gaya chibi Zarine diacak!');
  });

  document.getElementById('burst-stickers-btn')?.addEventListener('click', () => {
    window.ZarineChibi?.burstChibiStickers(22);
    showToast('🎉 Hujan stiker chibi!');
  });

  // Portfolio Filter
  const filterBtns = document.querySelectorAll('.filter-btn');
  const projectCards = document.querySelectorAll('.project-card');

  filterBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      filterBtns.forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      const filter = btn.dataset.filter;

      projectCards.forEach((card) => {
        const show = filter === 'all' || card.dataset.category === filter;
        card.classList.toggle('hidden', !show);
      });
    });
  });

  // Subtle 3D Tilt on Project Cards
  document.querySelectorAll('.tilt-card').forEach((card) => {
    card.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      const x = (e.clientX - rect.left) / rect.width - 0.5;
      const y = (e.clientY - rect.top) / rect.height - 0.5;
      card.style.transform = `perspective(700px) rotateX(${(-y * 6).toFixed(2)}deg) rotateY(${(x * 6).toFixed(2)}deg) translateY(-4px)`;
    });
    card.addEventListener('mouseleave', () => {
      card.style.transform = '';
    });
  });

  // Project Detail Modal
  const projectData = {
    'pastel-os': {
      cat: 'Web Interaktif',
      title: 'Pastel Desk Space',
      desc: 'Eksplorasi website profil berkonsep meja kerja kreatif dengan widget musik, catatan tempel digital, dan maskot chibi yang bereaksi terhadap kursor.',
      highlights: ['Glassmorphism UI', 'Animasi SVG 60fps', 'Mode Terang & Gelap']
    },
    'chibi-pack': {
      cat: 'Ilustrasi Chibi',
      title: 'Zaviera Chibi Sticker Set',
      desc: 'Paket ilustrasi 24 karakter chibi dengan variasi ekspresi ceria, kaget, mengantuk, serta aksesoris musiman untuk keperluan branding dan chat sticker.',
      highlights: ['24 Ekspresi Unik', 'Vector Tajam', 'Aksesoris Mix & Match']
    },
    'boba-app': {
      cat: 'UI/UX',
      title: 'Kawaii Boba Order App',
      desc: 'Purwarupa aplikasi pemesanan minuman manis dengan gamifikasi koleksi lencana chibi di setiap transaksi.',
      highlights: ['Desain Mobile-First', 'Micro-interaction', 'Sistem Reward Chibi']
    }
  };

  const modal = document.getElementById('project-modal');
  const modalClose = document.getElementById('modal-close');
  const modalCat = document.getElementById('modal-cat');
  const modalTitle = document.getElementById('modal-title');
  const modalDesc = document.getElementById('modal-desc');
  const modalHighlights = document.getElementById('modal-highlights');

  projectCards.forEach((card) => {
    card.addEventListener('click', () => {
      const info = projectData[card.dataset.project];
      if (!info || !modal) return;
      modalCat.textContent = info.cat;
      modalTitle.textContent = info.title;
      modalDesc.textContent = info.desc;
      modalHighlights.innerHTML = info.highlights.map((h) => `<span>✨ ${h}</span>`).join('');
      modal.classList.add('open');
      modal.setAttribute('aria-hidden', 'false');
    });
  });

  function closeModal() {
    modal?.classList.remove('open');
    modal?.setAttribute('aria-hidden', 'true');
  }

  modalClose?.addEventListener('click', closeModal);
  modal?.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeModal();
  });

  // Floating Mini Chibi Companion
  const companionBubble = document.getElementById('companion-bubble');
  const companionBtn = document.getElementById('companion-btn');
  const companionLines = [
    'Lagi lihat-lihat profil Zarine ya? 🌸',
    'Klik aku untuk kejutan stiker! ✨',
    'Cobain Studio Aksesoris Chibi yuk! 🎀',
    'Butuh web modern? Yuk kontak Zarine! 💌'
  ];
  let compIdx = 0;

  companionBtn?.addEventListener('click', () => {
    compIdx = (compIdx + 1) % companionLines.length;
    if (companionBubble) companionBubble.textContent = companionLines[compIdx];
    window.ZarineChibi?.burstChibiStickers(10);
  });

  // Update companion hint based on active section scroll
  const sections = document.querySelectorAll('main section[id]');
  const navAnchors = document.querySelectorAll('.nav-links a');
  window.addEventListener('scroll', () => {
    let currentId = 'hero';
    sections.forEach((sec) => {
      if (window.scrollY >= sec.offsetTop - 180) {
        currentId = sec.id;
      }
    });

    navAnchors.forEach((a) => {
      a.classList.toggle('active', a.getAttribute('href') === `#${currentId}`);
    });

    if (companionBubble) {
      const hintMap = {
        hero: 'Hai! Klik chibi utama yuk~ ✨',
        about: 'Kenalan lebih dekat dengan Zarine! 🌸',
        skills: 'Skill desain & animasi siap jalan! ⚡',
        projects: 'Klik kartu karya untuk detailnya! 🎨',
        'chibi-studio': 'Mix & match aksesoris chibi di sini! 🎀',
        contact: 'Yuk kirim pesan kolaborasi! 💌'
      };
      if (hintMap[currentId]) companionBubble.textContent = hintMap[currentId];
    }
  }, { passive: true });

  // Cursor Sparkle Trail
  let sparklesEnabled = true;
  const sparkleBtn = document.getElementById('sparkle-toggle');
  sparkleBtn?.addEventListener('click', () => {
    sparklesEnabled = !sparklesEnabled;
    sparkleBtn.setAttribute('aria-pressed', String(sparklesEnabled));
    showToast(sparklesEnabled ? '✨ Efek sparkle kursor aktif' : 'Sparkle kursor dimatikan');
  });

  let lastSparkleTime = 0;
  const sparkleIcons = ['✦', '✧', '🌸', '★', '💖'];
  document.addEventListener('mousemove', (e) => {
    if (!sparklesEnabled) return;
    const now = performance.now();
    if (now - lastSparkleTime < 65) return;
    lastSparkleTime = now;

    const sp = document.createElement('span');
    sp.className = 'cursor-sparkle';
    sp.textContent = sparkleIcons[Math.floor(Math.random() * sparkleIcons.length)];
    sp.style.left = `${e.clientX}px`;
    sp.style.top = `${e.clientY}px`;
    sp.style.color = Math.random() > 0.5 ? 'var(--accent-2)' : 'var(--accent-1)';
    document.body.appendChild(sp);
    setTimeout(() => sp.remove(), 750);
  });

  // Copy Email & Contact Form
  document.getElementById('copy-email-btn')?.addEventListener('click', async () => {
    const email = document.getElementById('email-text')?.textContent || 'hello@zarinezaviera.id';
    try {
      await navigator.clipboard.writeText(email);
      showToast('📋 Email berhasil disalin!');
    } catch {
      showToast(`Email: ${email}`);
    }
  });

  document.getElementById('contact-form')?.addEventListener('submit', (e) => {
    e.preventDefault();
    const name = document.getElementById('sender-name')?.value?.trim() || 'Teman';
    window.ZarineChibi?.burstChibiStickers(14);
    showToast(`💌 Terima kasih ${name}! Pesanmu diterima Zarine ✨`);
    e.target.reset();
  });
});
