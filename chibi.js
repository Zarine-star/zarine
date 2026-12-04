(function () {
  const chibiState = {
    mood: 'happy',
    accessories: {
      catEars: true,
      starPin: true,
      glasses: false,
      ribbon: false,
      headphones: false,
      halo: false
    }
  };

  function getEyesMarkup(mood) {
    if (mood === 'wink') {
      return `
        <g class="chibi-eyes-blink">
          <!-- Left eye open -->
          <ellipse cx="106" cy="126" rx="10.5" ry="12.5" fill="#2d1c47"/>
          <ellipse cx="106" cy="130" rx="8" ry="6" fill="#7c3aed" opacity="0.75"/>
          <circle cx="102" cy="121" r="3.6" fill="#ffffff"/>
          <circle cx="110" cy="130" r="1.8" fill="#ffffff"/>
          <!-- Right eye winking -->
          <path d="M142 126 Q154 117 165 126" stroke="#2d1c47" stroke-width="4" fill="none" stroke-linecap="round"/>
        </g>
      `;
    }

    if (mood === 'starry') {
      return `
        <g>
          <ellipse cx="106" cy="126" rx="11" ry="13" fill="#2d1c47"/>
          <ellipse cx="154" cy="126" rx="11" ry="13" fill="#2d1c47"/>
          <path d="M106 116 L108.5 122 L114.5 122.5 L109.8 126 L111.2 132 L106 128.5 L100.8 132 L102.2 126 L97.5 122.5 L103.5 122 Z" fill="#fde047"/>
          <path d="M154 116 L156.5 122 L162.5 122.5 L157.8 126 L159.2 132 L154 128.5 L148.8 132 L150.2 126 L145.5 122.5 L151.5 122 Z" fill="#fde047"/>
          <circle cx="102" cy="119" r="2.2" fill="#ffffff"/>
          <circle cx="150" cy="119" r="2.2" fill="#ffffff"/>
        </g>
      `;
    }

    if (mood === 'cozy') {
      return `
        <g>
          <path d="M95 127 Q106 119 117 127" stroke="#2d1c47" stroke-width="4" fill="none" stroke-linecap="round"/>
          <path d="M143 127 Q154 119 165 127" stroke="#2d1c47" stroke-width="4" fill="none" stroke-linecap="round"/>
        </g>
      `;
    }

    // Default happy
    return `
      <g class="chibi-eyes-blink">
        <ellipse cx="106" cy="126" rx="10.5" ry="12.5" fill="#2d1c47"/>
        <ellipse cx="106" cy="130" rx="8" ry="6" fill="#8b5cf6" opacity="0.8"/>
        <circle cx="102" cy="121" r="3.6" fill="#ffffff"/>
        <circle cx="110" cy="130" r="1.8" fill="#ffffff"/>

        <ellipse cx="154" cy="126" rx="10.5" ry="12.5" fill="#2d1c47"/>
        <ellipse cx="154" cy="130" rx="8" ry="6" fill="#8b5cf6" opacity="0.8"/>
        <circle cx="150" cy="121" r="3.6" fill="#ffffff"/>
        <circle cx="158" cy="130" r="1.8" fill="#ffffff"/>
      </g>
    `;
  }

  function getMouthMarkup(mood) {
    if (mood === 'starry') {
      return `<path d="M123 145 Q130 156 137 145 Z" fill="#ff6b9d" stroke="#b83b68" stroke-width="2" stroke-linejoin="round"/>`;
    }
    if (mood === 'cozy') {
      return `<path d="M124 146 Q130 151 136 146" stroke="#b83b68" stroke-width="2.8" fill="none" stroke-linecap="round"/>`;
    }
    return `<path d="M122 145 Q126 151 130 147 Q134 151 138 145" stroke="#b83b68" stroke-width="2.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>`;
  }

  function buildChibiSVG({ compact = false } = {}) {
    const acc = chibiState.accessories;
    const mood = chibiState.mood;

    const haloSVG = acc.halo ? `
      <g class="chibi-halo-float">
        <ellipse cx="130" cy="30" rx="34" ry="8.5" fill="none" stroke="#fcd34d" stroke-width="5.5"/>
        <ellipse cx="130" cy="30" rx="34" ry="8.5" fill="none" stroke="#fef08a" stroke-width="2"/>
        <circle cx="88" cy="28" r="2.5" fill="#fde047"/>
        <circle cx="172" cy="28" r="2.5" fill="#fde047"/>
      </g>
    ` : '';

    const catEarsSVG = acc.catEars ? `
      <g>
        <!-- Headband -->
        <path d="M74 88 Q130 44 186 88" fill="none" stroke="#f472b6" stroke-width="6" stroke-linecap="round"/>
        <!-- Left Ear -->
        <path d="M72 82 L64 40 L102 64 Z" fill="#6d4aff" stroke="#4c1d95" stroke-width="3" stroke-linejoin="round"/>
        <path d="M75 76 L70 49 L95 65 Z" fill="#ff9ebb"/>
        <!-- Right Ear -->
        <path d="M188 82 L196 40 L158 64 Z" fill="#6d4aff" stroke="#4c1d95" stroke-width="3" stroke-linejoin="round"/>
        <path d="M185 76 L190 49 L165 65 Z" fill="#ff9ebb"/>
      </g>
    ` : '';

    const headphonesSVG = acc.headphones ? `
      <g>
        <path d="M63 122 C58 58, 202 58, 197 122" fill="none" stroke="#38bdf8" stroke-width="8" stroke-linecap="round"/>
        <rect x="52" y="108" width="18" height="36" rx="9" fill="#f472b6" stroke="#fff" stroke-width="2.5"/>
        <rect x="190" y="108" width="18" height="36" rx="9" fill="#f472b6" stroke="#fff" stroke-width="2.5"/>
        <circle cx="61" cy="126" r="4" fill="#67e8f9"/>
        <circle cx="199" cy="126" r="4" fill="#67e8f9"/>
      </g>
    ` : '';

    const starPinSVG = acc.starPin ? `
      <g class="chibi-star-spin">
        <path d="M171 75 L174 82 L182 82.5 L176 87.5 L178 95 L171 90.5 L164 95 L166 87.5 L160 82.5 L168 82 Z" fill="#fde047" stroke="#f59e0b" stroke-width="2" stroke-linejoin="round"/>
        <circle cx="171" cy="86" r="2.2" fill="#ffffff"/>
      </g>
    ` : '';

    const glassesSVG = acc.glasses ? `
      <g>
        <circle cx="106" cy="126" r="18" fill="rgba(255,255,255,0.18)" stroke="#a855f7" stroke-width="3.2"/>
        <circle cx="154" cy="126" r="18" fill="rgba(255,255,255,0.18)" stroke="#a855f7" stroke-width="3.2"/>
        <path d="M124 126 Q130 122 136 126" fill="none" stroke="#a855f7" stroke-width="3.2"/>
        <line x1="94" y1="118" x2="100" y2="112" stroke="#ffffff" stroke-width="2" stroke-linecap="round" opacity="0.8"/>
        <line x1="142" y1="118" x2="148" y2="112" stroke="#ffffff" stroke-width="2" stroke-linecap="round" opacity="0.8"/>
      </g>
    ` : '';

    const ribbonSVG = acc.ribbon ? `
      <g>
        <path d="M130 176 L108 164 L112 186 Z" fill="#ff7eb6" stroke="#db2777" stroke-width="2" stroke-linejoin="round"/>
        <path d="M130 176 L152 164 L148 186 Z" fill="#ff7eb6" stroke="#db2777" stroke-width="2" stroke-linejoin="round"/>
        <circle cx="130" cy="176" r="6" fill="#fbcfe8" stroke="#db2777" stroke-width="2"/>
      </g>
    ` : '';

    const uid = Math.random().toString(36).slice(2, 7);

    return `
      <svg viewBox="0 0 260 270" width="${compact ? '56' : '100%'}" height="${compact ? '56' : '100%'}" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <defs>
          <linearGradient id="hairGrad-${uid}" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#7c3aed"/>
            <stop offset="55%" stop-color="#5b21b6"/>
            <stop offset="100%" stop-color="#3b0764"/>
          </linearGradient>
          <linearGradient id="outfitGrad-${uid}" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#f472b6"/>
            <stop offset="100%" stop-color="#8b5cf6"/>
          </linearGradient>
        </defs>

        <!-- Soft Floor Shadow -->
        <ellipse cx="130" cy="246" rx="52" ry="10" fill="rgba(124, 58, 237, 0.16)"/>

        <g class="chibi-body-group">
          ${haloSVG}

          <!-- Back Twin-Tail Hair -->
          <path d="M72 118 C40 132, 34 182, 56 202 C68 212, 82 192, 84 166 Z" fill="url(#hairGrad-${uid})" stroke="#3b0764" stroke-width="3"/>
          <path d="M188 118 C220 132, 226 182, 204 202 C192 212, 178 192, 176 166 Z" fill="url(#hairGrad-${uid})" stroke="#3b0764" stroke-width="3"/>

          <!-- Waving Right Arm -->
          <g class="chibi-arm-wave">
            <path d="M166 182 C192 172, 206 154, 198 140 C192 130, 176 142, 162 164 Z" fill="url(#outfitGrad-${uid})" stroke="#4c1d95" stroke-width="3" stroke-linejoin="round"/>
            <circle cx="195" cy="141" r="10" fill="#ffe6d9" stroke="#4c1d95" stroke-width="2.5"/>
          </g>

          <!-- Left Arm -->
          <path d="M94 182 C72 192, 68 212, 80 218 C90 222, 100 206, 104 192 Z" fill="url(#outfitGrad-${uid})" stroke="#4c1d95" stroke-width="3" stroke-linejoin="round"/>
          <circle cx="80" cy="214" r="9" fill="#ffe6d9" stroke="#4c1d95" stroke-width="2.5"/>

          <!-- Chibi Dress / Hoodie Body -->
          <path d="M96 172 L164 172 L176 232 C176 238, 166 242, 154 242 L106 242 C94 242, 84 238, 84 232 Z" fill="url(#outfitGrad-${uid})" stroke="#4c1d95" stroke-width="3" stroke-linejoin="round"/>
          <!-- White Collar -->
          <path d="M104 172 Q130 190 156 172 L148 164 L112 164 Z" fill="#ffffff" stroke="#4c1d95" stroke-width="2.5" stroke-linejoin="round"/>
          <!-- Hoodie Star Emblem -->
          <path d="M130 196 L133 203 L140 203.5 L134.5 208 L136.5 215 L130 211 L123.5 215 L125.5 208 L120 203.5 L127 203 Z" fill="#fde047" opacity="0.95"/>

          <!-- Little Legs -->
          <rect x="108" y="236" width="14" height="12" rx="6" fill="#ffe6d9" stroke="#4c1d95" stroke-width="2.5"/>
          <rect x="138" y="236" width="14" height="12" rx="6" fill="#ffe6d9" stroke="#4c1d95" stroke-width="2.5"/>

          <!-- Accessories Behind/Top of Head -->
          ${catEarsSVG}
          ${headphonesSVG}

          <!-- Head Base -->
          <ellipse cx="130" cy="116" rx="62" ry="56" fill="#ffe6d9" stroke="#4c1d95" stroke-width="3"/>

          <!-- Hair Crown & Bangs -->
          <path d="M66 116 C64 62, 196 62, 194 116 C188 94, 174 88, 164 98 C154 84, 142 86, 132 102 C122 86, 106 84, 96 100 C86 88, 72 94, 66 116 Z" fill="url(#hairGrad-${uid})" stroke="#3b0764" stroke-width="3" stroke-linejoin="round"/>
          <!-- Hair Gloss Highlight -->
          <path d="M92 78 Q130 66 168 78" fill="none" stroke="#c4b5fd" stroke-width="4" stroke-linecap="round" opacity="0.7"/>

          <!-- Blush Cheeks -->
          <ellipse cx="90" cy="140" rx="9" ry="5" fill="#ff8fb1" opacity="0.65"/>
          <ellipse cx="170" cy="140" rx="9" ry="5" fill="#ff8fb1" opacity="0.65"/>

          <!-- Eyes & Mouth -->
          ${getEyesMarkup(mood)}
          ${getMouthMarkup(mood)}

          <!-- Foreground Accessories -->
          ${glassesSVG}
          ${starPinSVG}
          ${ribbonSVG}
        </g>
      </svg>
    `;
  }

  function buildPhotoOverlaySVG() {
    const acc = chibiState.accessories;

    const halo = acc.halo ? `
      <g class="chibi-halo-float">
        <ellipse cx="156" cy="4" rx="46" ry="11" fill="none" stroke="#fcd34d" stroke-width="6.5"/>
        <ellipse cx="156" cy="4" rx="46" ry="11" fill="none" stroke="#fef08a" stroke-width="2.5"/>
        <circle cx="102" cy="2" r="3" fill="#fde047"/>
        <circle cx="210" cy="2" r="3" fill="#fde047"/>
      </g>
    ` : '';

    const catEars = acc.catEars ? `
      <g>
        <path d="M90 42 Q156 -4 220 44" fill="none" stroke="#f472b6" stroke-width="7" stroke-linecap="round"/>
        <path d="M88 38 L76 -12 L120 18 Z" fill="#7c3aed" stroke="#4c1d95" stroke-width="3.5" stroke-linejoin="round"/>
        <path d="M92 31 L84 0 L112 20 Z" fill="#ff9ebb"/>
        <path d="M222 40 L234 -10 L190 18 Z" fill="#7c3aed" stroke="#4c1d95" stroke-width="3.5" stroke-linejoin="round"/>
        <path d="M218 33 L226 2 L198 20 Z" fill="#ff9ebb"/>
      </g>
    ` : '';

    const starPin = acc.starPin ? `
      <g style="transform-origin: 204px 86px; animation: starTwinkle 2.8s ease-in-out infinite;">
        <path d="M204 71 L208 80 L218 81 L210.5 87.5 L213 97 L204 91.5 L195 97 L197.5 87.5 L190 81 L200 80 Z" fill="#fde047" stroke="#f59e0b" stroke-width="2.2" stroke-linejoin="round"/>
        <circle cx="204" cy="85" r="2.6" fill="#ffffff"/>
      </g>
    ` : '';

    const glasses = acc.glasses ? `
      <g>
        <circle cx="129" cy="138" r="22" fill="rgba(255,255,255,0.12)" stroke="#a855f7" stroke-width="3.5"/>
        <circle cx="187" cy="140" r="22" fill="rgba(255,255,255,0.12)" stroke="#a855f7" stroke-width="3.5"/>
        <path d="M151 139 Q158 134 165 139" fill="none" stroke="#a855f7" stroke-width="3.5"/>
        <line x1="115" y1="128" x2="122" y2="121" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" opacity="0.85"/>
        <line x1="173" y1="130" x2="180" y2="123" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" opacity="0.85"/>
      </g>
    ` : '';

    const ribbon = acc.ribbon ? `
      <g>
        <path d="M148 262 L120 246 L125 274 Z" fill="#ff7eb6" stroke="#db2777" stroke-width="2.5" stroke-linejoin="round"/>
        <path d="M148 262 L176 246 L171 274 Z" fill="#ff7eb6" stroke="#db2777" stroke-width="2.5" stroke-linejoin="round"/>
        <circle cx="148" cy="262" r="7.5" fill="#fbcfe8" stroke="#db2777" stroke-width="2.5"/>
      </g>
    ` : '';

    const headphones = acc.headphones ? `
      <g>
        <path d="M62 130 C54 20, 254 20, 246 134" fill="none" stroke="#38bdf8" stroke-width="9" stroke-linecap="round"/>
        <rect x="48" y="114" width="22" height="46" rx="11" fill="#f472b6" stroke="#ffffff" stroke-width="3"/>
        <rect x="236" y="118" width="22" height="46" rx="11" fill="#f472b6" stroke="#ffffff" stroke-width="3"/>
        <circle cx="59" cy="137" r="5" fill="#67e8f9"/>
        <circle cx="247" cy="141" r="5" fill="#67e8f9"/>
      </g>
    ` : '';

    return `
      <svg viewBox="0 0 300 400" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        ${halo}
        ${catEars}
        ${headphones}
        ${glasses}
        ${starPin}
        ${ribbon}
        <!-- Cute corner sparkles -->
        <text x="20" y="54" font-size="18" opacity="0.9">✨</text>
        <text x="258" y="218" font-size="16" opacity="0.85">🌸</text>
      </svg>
    `;
  }

  function renderAllChibis() {
    const heroWrap = document.getElementById('hero-chibi-container');
    const studioWrap = document.getElementById('studio-chibi-container');
    const miniWrap = document.getElementById('mini-chibi-container');
    const photoOverlay = document.getElementById('photo-acc-overlay');
    const photoMiniChibi = document.getElementById('photo-mini-chibi');

    if (heroWrap) heroWrap.innerHTML = buildChibiSVG();
    if (studioWrap) studioWrap.innerHTML = buildChibiSVG();
    if (miniWrap) miniWrap.innerHTML = buildChibiSVG({ compact: true });
    if (photoOverlay) photoOverlay.innerHTML = buildPhotoOverlaySVG();
    if (photoMiniChibi) photoMiniChibi.innerHTML = buildChibiSVG({ compact: true });
  }

  function syncAccessoryUI() {
    document.querySelectorAll('[data-acc]').forEach((el) => {
      const key = el.dataset.acc;
      el.classList.toggle('active', Boolean(chibiState.accessories[key]));
    });

    document.querySelectorAll('[data-mood]').forEach((el) => {
      el.classList.toggle('active', el.dataset.mood === chibiState.mood);
    });
  }

  function toggleAccessory(key) {
    if (!(key in chibiState.accessories)) return;
    chibiState.accessories[key] = !chibiState.accessories[key];
    renderAllChibis();
    syncAccessoryUI();
  }

  function setMood(mood) {
    chibiState.mood = mood;
    renderAllChibis();
    syncAccessoryUI();
  }

  function randomizeChibi() {
    const moods = ['happy', 'wink', 'starry', 'cozy'];
    chibiState.mood = moods[Math.floor(Math.random() * moods.length)];
    Object.keys(chibiState.accessories).forEach((key) => {
      chibiState.accessories[key] = Math.random() > 0.42;
    });
    // Ensure at least one accessory stays on for extra charm
    if (!Object.values(chibiState.accessories).some(Boolean)) {
      chibiState.accessories.catEars = true;
    }
    renderAllChibis();
    syncAccessoryUI();
  }

  function burstChibiStickers(count = 16) {
    const stickers = ['🌸', '✨', '🎀', '🐱', '⭐', '🧋', '💖', '🎧', '🧁'];
    for (let i = 0; i < count; i++) {
      const el = document.createElement('span');
      el.className = 'burst-sticker';
      el.textContent = stickers[Math.floor(Math.random() * stickers.length)];
      el.style.left = `${10 + Math.random() * 80}vw`;
      el.style.top = `${18 + Math.random() * 45}vh`;
      el.style.animationDelay = `${Math.random() * 0.35}s`;
      document.body.appendChild(el);
      setTimeout(() => el.remove(), 2500);
    }
  }

  function initFloatingParticles() {
    const container = document.getElementById('floating-chibi-particles');
    if (!container) return;
    const icons = ['✦', '♡', '★', '🌸', '✧', '🎀'];
    for (let i = 0; i < 16; i++) {
      const span = document.createElement('span');
      span.className = 'chibi-particle';
      span.textContent = icons[i % icons.length];
      span.style.left = `${Math.random() * 96}%`;
      span.style.animationDuration = `${14 + Math.random() * 14}s`;
      span.style.animationDelay = `${-Math.random() * 20}s`;
      span.style.fontSize = `${0.85 + Math.random() * 0.75}rem`;
      container.appendChild(span);
    }
  }

  window.ZarineChibi = {
    init() {
      renderAllChibis();
      syncAccessoryUI();
      initFloatingParticles();
    },
    toggleAccessory,
    setMood,
    randomizeChibi,
    burstChibiStickers
  };
})();
