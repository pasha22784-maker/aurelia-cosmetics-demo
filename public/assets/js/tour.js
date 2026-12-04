/**
 * Aurelia Botanics — Automated Interactive Presentation Tour
 * Showcases storefront beauty-tech, cart engine, universal login & RBAC admin live.
 */

(function () {
  const STORAGE_KEY = 'aurelia_tour_state';
  const STEP_DURATION_MS = 5500;

  const STEPS = [
    {
      path: '/',
      title: '1. Editorial Luxury Brand Experience',
      desc: 'Unlike generic Amazon templates, Aurelia opens with an editorial luxury storefront, live offer strip & admin-controlled flash countdown.',
      selector: '.hero-card',
      onEnter: () => {
        closeAnyModals();
        window.scrollTo({ top: 0, behavior: 'smooth' });
      },
    },
    {
      path: '/',
      title: '2. Shop by Skin Type & Concern',
      desc: 'Beauty buyers search by skin problem (Acne, Dark Spots, Bridal Glow, Dry Barrier) — visual concern cards guide them instantly.',
      selector: '.concern-grid',
    },
    {
      path: '/',
      title: '3. Interactive Color Swatches (Zero Reload)',
      desc: 'Watch live: clicking shade dots switches shade name, tint badge & price instantly without reloading the page.',
      selector: '.product-grid .product-card',
      onEnter: () => {
        closeAnyModals();
        const card = document.querySelector('.product-grid .product-card');
        if (!card) return;
        const dots = card.querySelectorAll('.swatch-dot');
        if (dots[1]) setTimeout(() => { if (getState()?.step === 2) dots[1].click(); }, 650);
        if (dots[2]) setTimeout(() => { if (getState()?.step === 2) dots[2].click(); }, 1800);
        if (dots[0]) setTimeout(() => { if (getState()?.step === 2) dots[0].click(); }, 3100);
      },
    },
    {
      path: '/',
      title: '4. Virtual Shade Studio (Live Try-On)',
      desc: 'Zero shade guesswork: shoppers preview lipstick & blush shades across 4 Indian skin tones, split half-face, or upload a selfie.',
      selector: '#vto-modal .modal-card',
      onEnter: () => {
        closeCartDrawerSafe();
        const tryBtn = document.querySelector('.tryon-pill-btn');
        if (tryBtn) tryBtn.click();
        setTimeout(() => {
          if (getState()?.step === 3 && typeof setVtoSwatch === 'function') setVtoSwatch('#6D2E46', 'Berry Wine', 'Velvet Matte');
        }, 1200);
        setTimeout(() => {
          if (getState()?.step === 3 && typeof Aurelia !== 'undefined' && typeof renderVtoCanvas === 'function') {
            Aurelia.vtoState.splitMode = true;
            renderVtoCanvas();
          }
        }, 2600);
      },
      onExit: () => {
        if (typeof Aurelia !== 'undefined') Aurelia.vtoState.splitMode = false;
        if (typeof closeVtoModal === 'function') closeVtoModal();
      },
    },
    {
      path: '/',
      title: '5. 28-Day Clinical Before / After Slider',
      desc: 'Interactive proof slider lets buyers compare Day 1 dullness vs. Day 28 Vitamin C + Ceramide results side by side.',
      selector: '.ba-grid',
      onEnter: () => {
        closeAnyModals();
        const range = document.getElementById('ba-range');
        if (!range) return;
        const frames = [28, 74, 48];
        frames.forEach((val, idx) => {
          setTimeout(() => {
            range.value = String(val);
            range.dispatchEvent(new Event('input'));
          }, 600 + idx * 950);
        });
      },
    },
    {
      path: '/',
      title: '6. Watch & Shop Reels + Smart Bag Milestones',
      desc: 'Shoppable 9:16 reels build trust, while the slide-out Bag gamifies higher order value with ₹499 Free Shipping & ₹999 Free Mini Gift bars.',
      selector: '#cart-drawer',
      onEnter: () => {
        if (typeof closeVtoModal === 'function') closeVtoModal();
        const addBtn = document.querySelector('.card-add-btn');
        if (addBtn) {
          addBtn.click();
        } else if (typeof openCartDrawer === 'function') {
          openCartDrawer();
        }
      },
      onExit: () => {
        closeCartDrawerSafe();
      },
    },
    {
      path: '/product/velvet-matte-cloud-lipstick',
      title: '7. Trust Layer: 4 Skin Tones & Batch Authenticity',
      desc: 'Every product page shows arm swatches on 4 Indian skin tones, active ingredient %, Pincode ETA, and live Batch Code verification.',
      selector: '.skin-tone-strip',
      onEnter: () => {
        closeAnyModals();
        setTimeout(() => {
          const batchBtn = document.querySelector('button[onclick*="verifyBatchCode"]');
          if (batchBtn) batchBtn.click();
        }, 1400);
      },
      onExit: () => {
        document.getElementById('batch-modal')?.classList.remove('open');
      },
    },
    {
      path: '/quiz',
      title: '8. Guided 2-Min Skin & Shade Quiz',
      desc: 'Shoppers answer 4 quick questions to get a custom 3-step routine + matched lipstick shade they can add in one click.',
      selector: '#quiz-steps',
    },
    {
      path: '/combo',
      title: '9. Custom 3-Step Kit Builder (@ ₹999)',
      desc: 'Increases average order value: buyers pick Cleanser + Active Serum + Lip/SPF for flat ₹999 with live savings ticker.',
      selector: '.combo-card',
    },
    {
      path: '/login',
      title: '10. Universal Login & 6-Role RBAC Security',
      desc: 'One login routes Customers to Beauty Wallet, Order Staff to GST Invoices only, Support to Moderation, and Owner to Full Control. Click Owner & Sign In to inspect Admin!',
      selector: '.role-btn',
      pauseAutoAtEnd: true,
    },
    {
      path: '/admin',
      title: '11. Owner Command Center & Expiry Guard',
      desc: 'Real-time Revenue KPIs, Low-Stock warnings, Near-Expiry batch alerts with 1-click 30% Clearance, GST Tax Invoices & Security Audit Trail.',
      selector: '.kpi-grid',
      pauseAutoAtEnd: true,
    },
  ];

  let autoTimer = null;
  let countdownInterval = null;

  function closeCartDrawerSafe() {
    if (typeof closeCartDrawer === 'function') closeCartDrawer();
  }

  function closeAnyModals() {
    if (typeof closeVtoModal === 'function') closeVtoModal();
    if (typeof closeReelModal === 'function') closeReelModal();
    closeCartDrawerSafe();
    document.getElementById('batch-modal')?.classList.remove('open');
  }

  function getState() {
    try {
      const raw = sessionStorage.getItem(STORAGE_KEY);
      return raw ? JSON.parse(raw) : null;
    } catch {
      return null;
    }
  }

  function setState(st) {
    if (!st) {
      sessionStorage.removeItem(STORAGE_KEY);
    } else {
      sessionStorage.setItem(STORAGE_KEY, JSON.stringify(st));
    }
  }

  function clearTimers() {
    clearTimeout(autoTimer);
    clearInterval(countdownInterval);
  }

  function clearSpotlights() {
    document.querySelectorAll('.tour-spotlight').forEach((el) => el.classList.remove('tour-spotlight'));
  }

  function ensureHud() {
    let hud = document.getElementById('aurelia-tour-hud');
    if (hud) return hud;
    hud = document.createElement('div');
    hud.id = 'aurelia-tour-hud';
    hud.innerHTML = `
      <div class="tour-head">
        <span class="tour-badge" id="tour-step-badge">STEP 1 / ${STEPS.length}</span>
        <div class="tour-controls">
          <button type="button" class="tour-btn" id="tour-prev-btn">← Prev</button>
          <button type="button" class="tour-btn tour-btn-play" id="tour-play-btn">⏸ Pause</button>
          <button type="button" class="tour-btn" id="tour-next-btn">Next →</button>
          <button type="button" class="tour-btn tour-btn-close" id="tour-close-btn" title="Exit Presentation">✕</button>
        </div>
      </div>
      <div class="tour-progress-track"><div class="tour-progress-fill" id="tour-progress-fill"></div></div>
      <strong class="tour-title" id="tour-title"></strong>
      <p class="tour-desc" id="tour-desc"></p>
    `;
    document.body.appendChild(hud);

    document.getElementById('tour-prev-btn').onclick = () => {
      const st = getState();
      if (!st) return;
      goToStep(Math.max(0, st.step - 1), st.auto);
    };
    document.getElementById('tour-next-btn').onclick = () => {
      const st = getState();
      if (!st) return;
      if (st.step + 1 >= STEPS.length) {
        stopTour();
      } else {
        goToStep(st.step + 1, st.auto);
      }
    };
    document.getElementById('tour-play-btn').onclick = () => {
      const st = getState();
      if (!st) return;
      const nextAuto = !st.auto;
      setState({ ...st, auto: nextAuto });
      renderStep(st.step, nextAuto, true);
    };
    document.getElementById('tour-close-btn').onclick = () => stopTour();

    return hud;
  }

  function goToStep(index, auto = true) {
    clearTimers();
    const prev = getState();
    if (prev && STEPS[prev.step]?.onExit) {
      try { STEPS[prev.step].onExit(); } catch {}
    }

    const step = STEPS[index];
    if (!step) {
      stopTour();
      return;
    }

    setState({ active: true, step: index, auto });

    const curPath = window.location.pathname.replace(/\/+$/, '') || '/';
    const targetPath = step.path.replace(/\/+$/, '') || '/';
    if (curPath !== targetPath) {
      window.location.href = step.path;
      return;
    }

    renderStep(index, auto, false);
  }

  function renderStep(index, auto, skipEnter) {
    clearTimers();
    clearSpotlights();

    const step = STEPS[index];
    if (!step) return;

    const hud = ensureHud();
    hud.classList.add('open');
    document.body.classList.add('tour-active');
    const fab = document.getElementById('tour-launch-fab');
    if (fab) fab.style.display = 'none';

    document.getElementById('tour-step-badge').textContent = `PRESENTATION • STEP ${index + 1} / ${STEPS.length}`;
    document.getElementById('tour-title').textContent = step.title;
    document.getElementById('tour-desc').textContent = step.desc;
    document.getElementById('tour-prev-btn').disabled = index === 0;
    document.getElementById('tour-next-btn').textContent = index === STEPS.length - 1 ? 'Finish ✓' : 'Next →';

    const playBtn = document.getElementById('tour-play-btn');
    playBtn.textContent = auto && !step.pauseAutoAtEnd ? '⏸ Pause' : '▶ Auto-Play';

    if (!skipEnter && typeof step.onEnter === 'function') {
      try { step.onEnter(); } catch {}
    }

    if (step.selector) {
      setTimeout(() => {
        const target = document.querySelector(step.selector);
        if (target) {
          target.classList.add('tour-spotlight');
          if (!step.selector.includes('#vto-modal') && !step.selector.includes('#cart-drawer')) {
            target.scrollIntoView({ behavior: 'smooth', block: 'center' });
          }
        }
      }, 220);
    }

    const fill = document.getElementById('tour-progress-fill');
    if (auto && !step.pauseAutoAtEnd) {
      const start = Date.now();
      fill.style.width = '0%';
      countdownInterval = setInterval(() => {
        const pct = Math.min(100, ((Date.now() - start) / STEP_DURATION_MS) * 100);
        fill.style.width = pct + '%';
      }, 60);
      autoTimer = setTimeout(() => {
        if (index + 1 < STEPS.length) {
          goToStep(index + 1, true);
        } else {
          stopTour();
        }
      }, STEP_DURATION_MS);
    } else {
      fill.style.width = Math.round(((index + 1) / STEPS.length) * 100) + '%';
    }
  }

  function startTour(auto = true) {
    goToStep(0, auto);
  }

  function stopTour() {
    clearTimers();
    clearSpotlights();
    closeAnyModals();
    setState(null);
    document.getElementById('aurelia-tour-hud')?.classList.remove('open');
    document.body.classList.remove('tour-active');
    const fab = document.getElementById('tour-launch-fab');
    if (fab) fab.style.display = 'inline-flex';
  }

  window.startAureliaTour = startTour;
  window.stopAureliaTour = stopTour;

  document.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(window.location.search);
    if (params.get('tour') === '1') {
      window.history.replaceState({}, '', window.location.pathname);
      startTour(true);
      return;
    }

    const st = getState();
    if (st && st.active) {
      const curPath = window.location.pathname.replace(/\/+$/, '') || '/';
      // If user just signed in to /admin from Step 10 (/login), jump straight to Step 11!
      if (curPath.startsWith('/admin') && st.step === 9) {
        setState({ active: true, step: 10, auto: false });
        renderStep(10, false, false);
        return;
      }
      const step = STEPS[st.step];
      if (step && (step.path.replace(/\/+$/, '') || '/') === curPath) {
        renderStep(st.step, st.auto, false);
      }
    }
  });
})();
