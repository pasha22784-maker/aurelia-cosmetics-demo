<section class="section">
  <div class="container" style="max-width:860px;">
    <div style="text-align:center;margin-bottom:28px;">
      <span class="pill pill-berry" style="margin-bottom:8px;">🧬 2-Minute Guided Consultation</span>
      <h1 class="serif" style="font-size:clamp(28px,4vw,40px);margin:0 0 8px;">Find Your Custom Skincare & Lip Shade</h1>
      <p style="color:#6E655E;max-width:540px;margin:0 auto;">Answer 4 quick questions designed by dermatologists & Indian makeup artists to unlock your personalized 3-step routine.</p>
    </div>

    <div class="card" style="padding:28px;">
      <div id="quiz-steps">
        <!-- Step 1 -->
        <div class="quiz-step" data-step="1">
          <span class="section-kicker">Step 1 of 4</span>
          <h3 class="serif" style="font-size:24px;margin:0 0 16px;">How does your skin feel by afternoon?</h3>
          <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;">
            <?php foreach ([
              ['Oily', 'Shiny all over T-zone & cheeks', '💧'],
              ['Dry', 'Tight, flaky or dull feeling', '☁️'],
              ['Combination', 'Oily T-zone, normal/dry cheeks', '⚖️'],
              ['Sensitive', 'Easily turns red or irritated', '🌸'],
            ] as $opt): ?>
              <button type="button" class="card" style="text-align:left;cursor:pointer;" onclick="pickQuiz('skin', '<?= $opt[0] ?>', 2)">
                <div style="font-size:24px;margin-bottom:6px;"><?= $opt[2] ?></div>
                <strong style="display:block;"><?= $opt[0] ?> Skin</strong>
                <span style="font-size:12px;color:#6E655E;"><?= $opt[1] ?></span>
              </button>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Step 2 -->
        <div class="quiz-step" data-step="2" style="display:none;">
          <span class="section-kicker">Step 2 of 4</span>
          <h3 class="serif" style="font-size:24px;margin:0 0 16px;">What is your #1 skin or beauty goal?</h3>
          <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;">
            <?php foreach ([
              ['Acne', 'Clear breakouts & shrink pores', '🫧'],
              ['Pigmentation', 'Fade dark spots & tanning', '🍊'],
              ['Bridal Glow', 'Luminous glass skin & bold lip', '✨'],
              ['Dryness', 'Deep barrier repair & hydration', '🛡️'],
            ] as $opt): ?>
              <button type="button" class="card" style="text-align:left;cursor:pointer;" onclick="pickQuiz('concern', '<?= $opt[0] ?>', 3)">
                <div style="font-size:24px;margin-bottom:6px;"><?= $opt[2] ?></div>
                <strong style="display:block;"><?= $opt[0] ?></strong>
                <span style="font-size:12px;color:#6E655E;"><?= $opt[1] ?></span>
              </button>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Step 3 -->
        <div class="quiz-step" data-step="3" style="display:none;">
          <span class="section-kicker">Step 3 of 4</span>
          <h3 class="serif" style="font-size:24px;margin:0 0 16px;">Look at your wrist veins — what is your Indian undertone?</h3>
          <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:12px;">
            <button type="button" class="card" style="text-align:left;cursor:pointer;" onclick="pickQuiz('undertone', 'Warm', 4)">
              <span class="pill" style="background:#E9C98E;margin-bottom:8px;">Greenish Veins</span>
              <strong style="display:block;">Warm Golden Undertone</strong>
              <span style="font-size:12px;color:#6E655E;">Gold jewelry looks best on you</span>
            </button>
            <button type="button" class="card" style="text-align:left;cursor:pointer;" onclick="pickQuiz('undertone', 'Cool', 4)">
              <span class="pill" style="background:#D9B8CE;margin-bottom:8px;">Blue / Purple Veins</span>
              <strong style="display:block;">Cool Rosy Undertone</strong>
              <span style="font-size:12px;color:#6E655E;">Silver jewelry flatters you</span>
            </button>
            <button type="button" class="card" style="text-align:left;cursor:pointer;" onclick="pickQuiz('undertone', 'Neutral', 4)">
              <span class="pill" style="background:#E5D5C6;margin-bottom:8px;">Mix of Both</span>
              <strong style="display:block;">Neutral / Olive Undertone</strong>
              <span style="font-size:12px;color:#6E655E;">Both gold & silver suit you</span>
            </button>
          </div>
        </div>

        <!-- Step 4 -->
        <div class="quiz-step" data-step="4" style="display:none;">
          <span class="section-kicker">Step 4 of 4</span>
          <h3 class="serif" style="font-size:24px;margin:0 0 16px;">Pick your preferred daily glam vibe:</h3>
          <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;">
            <button type="button" class="card" style="text-align:left;cursor:pointer;" onclick="finishQuiz('Office Nude')">
              <strong style="display:block;">☕ Soft Everyday Nude</strong>
              <span style="font-size:12px;color:#6E655E;">Minimal skin + Rosewood/Caramel lips</span>
            </button>
            <button type="button" class="card" style="text-align:left;cursor:pointer;" onclick="finishQuiz('Festive Bold')">
              <strong style="display:block;">💄 Festive & Bridal Glam</strong>
              <span style="font-size:12px;color:#6E655E;">Glass glow + Crimson/Berry velvet lips</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Result -->
      <div id="quiz-result" style="display:none;">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:18px;">
          <div>
            <span class="pill pill-sage" style="margin-bottom:6px;">✓ Routine Ready</span>
            <h2 class="serif" style="margin:0;font-size:28px;">Your Personalized 3-Step Prescription</h2>
            <p id="quiz-profile-summary" style="color:#6E655E;font-size:13.5px;margin:4px 0 0;"></p>
          </div>
          <button type="button" class="btn btn-soft btn-sm" onclick="location.reload()">Retake Quiz</button>
        </div>

        <div id="quiz-cards" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px;margin-bottom:20px;"></div>

        <div style="background:#F6E9E4;border:1px solid #EEDAD3;border-radius:16px;padding:18px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
          <div>
            <strong style="font-size:16px;">Add Complete 3-Step Routine Together</strong>
            <div style="font-size:13px;color:#6D2E46;">Includes Free Express Shipping + Eligible for ₹999 Free Mini Gift!</div>
          </div>
          <button type="button" class="btn btn-primary" onclick="addQuizRoutineToCart()">Add All 3 to Bag →</button>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
const quizCatalog = <?= json_encode($products) ?>;
const quizAns = { skin: 'Combination', concern: 'Pigmentation', undertone: 'Warm', vibe: 'Office Nude' };
let recommendedVariants = [];

function pickQuiz(key, val, nextStep) {
  quizAns[key] = val;
  document.querySelectorAll('.quiz-step').forEach(s => s.style.display = 'none');
  const next = document.querySelector(`.quiz-step[data-step="${nextStep}"]`);
  if (next) next.style.display = 'block';
}

function finishQuiz(vibe) {
  quizAns.vibe = vibe;
  document.getElementById('quiz-steps').style.display = 'none';
  document.getElementById('quiz-result').style.display = 'block';
  document.getElementById('quiz-profile-summary').textContent =
    `Skin: ${quizAns.skin} • Concern: ${quizAns.concern} • Undertone: ${quizAns.undertone} • Vibe: ${quizAns.vibe}`;

  // Pick Step 1 (Cleanser or Cream), Step 2 (Targeted Serum), Step 3 (Lipstick shade matching undertone/vibe)
  const cleanser = quizCatalog.find(p => p.slug.includes(quizAns.skin === 'Oily' || quizAns.concern === 'Acne' ? 'salicylic' : 'hyaluronic')) || quizCatalog[5];
  const serum = quizCatalog.find(p => p.slug.includes(quizAns.concern === 'Acne' ? 'niacinamide' : 'vitamin-c')) || quizCatalog[3];
  const lipstick = quizCatalog.find(p => p.slug.includes('lipstick')) || quizCatalog[0];

  // Pick shade inside lipstick matching undertone + vibe
  let lipVar = lipstick.variants[0];
  if (quizAns.vibe === 'Office Nude') {
    lipVar = lipstick.variants.find(v => v.shade_name.includes('Rosewood') || v.shade_name.includes('Caramel')) || lipVar;
  } else if (quizAns.undertone === 'Cool') {
    lipVar = lipstick.variants.find(v => v.shade_name.includes('Berry')) || lipVar;
  }

  const picks = [
    { step: 'Step 1 • Prep & Balance', p: cleanser, v: cleanser.default_variant },
    { step: 'Step 2 • Targeted Active', p: serum, v: serum.default_variant },
    { step: 'Step 3 • Matched Shade', p: lipstick, v: lipVar },
  ];
  recommendedVariants = picks.map(x => x.v.id);

  document.getElementById('quiz-cards').innerHTML = picks.map(item => `
    <div class="card" style="padding:14px;">
      <span class="pill pill-berry" style="font-size:11px;margin-bottom:8px;">${item.step}</span>
      <img src="/${item.v.image_path}" alt="${item.p.name}" style="width:100%;aspect-ratio:1/1;object-fit:cover;border-radius:12px;margin-bottom:10px;">
      <a href="/product/${item.p.slug}" style="font-weight:700;font-size:14px;display:block;">${item.p.name}</a>
      <div style="font-size:12px;color:#6E655E;margin:4px 0 8px;display:flex;align-items:center;gap:6px;">
        <span style="width:11px;height:11px;border-radius:50%;background:${item.v.hex_color};display:inline-block;"></span>
        ${item.v.shade_name}
      </div>
      <strong>${formatInr(item.v.selling_price)}</strong>
    </div>
  `).join('');
}

async function addQuizRoutineToCart() {
  for (const vid of recommendedVariants) {
    await fetch('/api/cart/add', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ variant_id: Number(vid), qty: 1 }),
    });
  }
  openCartDrawer();
  showToast('Your 3-Step Routine has been added!');
}
</script>
