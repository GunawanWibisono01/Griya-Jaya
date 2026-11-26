/**
 * Griya Jaya Realty — Client Interactions, KPR Engine, Lightbox & Wishlist
 */
document.addEventListener('DOMContentLoaded', () => {
  initNavbarScroll();
  initRevealAnimations();
  initGallerySwitcher();
  initWishlistButtons();
  initInlineKprWidget();
});

function initNavbarScroll() {
  const nav = document.getElementById('mainNavbar');
  if (!nav || !nav.classList.contains('navbar-transparent')) return;

  const onScroll = () => {
    if (window.scrollY > 40) {
      nav.classList.add('navbar-scrolled');
      nav.classList.remove('navbar-transparent');
    } else {
      nav.classList.remove('navbar-scrolled');
      nav.classList.add('navbar-transparent');
    }
  };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });
}

function initRevealAnimations() {
  const els = document.querySelectorAll('.fade-up');
  if (!els.length) return;

  if (!('IntersectionObserver' in window)) {
    els.forEach((el) => el.classList.add('is-visible'));
    return;
  }

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.08 }
  );
  els.forEach((el) => observer.observe(el));
}

function initGallerySwitcher() {
  const mainImg = document.getElementById('detailMainImage');
  const thumbs = document.querySelectorAll('.detail-thumb');
  const lightboxImg = document.getElementById('lightboxImage');
  const lightboxCounter = document.getElementById('lightboxCounter');
  if (!mainImg || !thumbs.length) return;

  const sources = Array.from(thumbs).map((t) => t.dataset.src);
  let activeIdx = 0;

  const setActive = (idx) => {
    activeIdx = (idx + sources.length) % sources.length;
    mainImg.src = sources[activeIdx];
    thumbs.forEach((t, i) => t.classList.toggle('active', i === activeIdx));
    if (lightboxImg) lightboxImg.src = sources[activeIdx];
    if (lightboxCounter) lightboxCounter.textContent = `${activeIdx + 1} / ${sources.length}`;
  };

  thumbs.forEach((thumb, idx) => {
    thumb.addEventListener('click', () => setActive(idx));
  });

  mainImg.addEventListener('click', () => {
    if (lightboxImg) lightboxImg.src = sources[activeIdx];
    if (lightboxCounter) lightboxCounter.textContent = `${activeIdx + 1} / ${sources.length}`;
  });

  const prevBtn = document.getElementById('lightboxPrev');
  const nextBtn = document.getElementById('lightboxNext');
  if (prevBtn) prevBtn.addEventListener('click', () => setActive(activeIdx - 1));
  if (nextBtn) nextBtn.addEventListener('click', () => setActive(activeIdx + 1));
}

function initWishlistButtons() {
  const csrfMeta = document.querySelector('meta[name="csrf-token"]');
  const csrfToken = csrfMeta ? csrfMeta.content : '';

  document.querySelectorAll('.js-fav-toggle').forEach((btn) => {
    btn.addEventListener('click', async (e) => {
      e.preventDefault();
      e.stopPropagation();
      const propId = btn.dataset.propertyId;
      if (!propId) return;

      try {
        const res = await fetch(`/api/favorites/${propId}`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: `_csrf=${encodeURIComponent(csrfToken)}`,
        });

        if (res.status === 401) {
          window.location.href = `/login?redirect=${encodeURIComponent(window.location.pathname)}`;
          return;
        }
        const data = await res.json();
        if (data.ok) {
          btn.classList.toggle('is-saved', !!data.saved);
          const icon = btn.querySelector('i');
          if (icon) {
            icon.className = data.saved ? 'bi bi-heart-fill' : 'bi bi-heart';
          }
        }
      } catch (err) {
        console.error('Gagal memperbarui favorit:', err);
      }
    });
  });
}

function formatRupiah(num) {
  return 'Rp ' + Math.round(num).toLocaleString('id-ID');
}

function computeAnnuity(price, dpPercent, annualRate, tenorYears) {
  const downPayment = price * (dpPercent / 100);
  const principal = Math.max(0, price - downPayment);
  const months = tenorYears * 12;
  const r = annualRate / 100 / 12;

  let monthly = 0;
  if (r > 0 && months > 0) {
    const f = Math.pow(1 + r, months);
    monthly = (principal * (r * f)) / (f - 1);
  } else if (months > 0) {
    monthly = principal / months;
  }

  const totalLoanPayment = monthly * months;
  const totalInterest = Math.max(0, totalLoanPayment - principal);
  return {
    downPayment,
    principal,
    monthly,
    totalInterest,
    totalCost: totalLoanPayment + downPayment,
    minIncome: monthly * 3,
  };
}

function initInlineKprWidget() {
  const box = document.getElementById('inlineKprBox');
  if (!box) return;

  const price = parseFloat(box.dataset.price || '0');
  const dpSlider = document.getElementById('inlineDpSlider');
  const tenorSelect = document.getElementById('inlineTenorSelect');
  const rateInput = document.getElementById('inlineRateInput');

  const dpPctLabel = document.getElementById('inlineDpPct');
  const dpAmtLabel = document.getElementById('inlineDpAmt');
  const principalLabel = document.getElementById('inlinePrincipal');
  const monthlyLabel = document.getElementById('inlineMonthly');

  const recalc = () => {
    const dp = parseFloat(dpSlider.value || '20');
    const tenor = parseInt(tenorSelect.value || '15', 10);
    const rate = parseFloat(rateInput.value || '6.75');
    const res = computeAnnuity(price, dp, rate, tenor);

    dpPctLabel.textContent = `${dp}%`;
    dpAmtLabel.textContent = formatRupiah(res.downPayment);
    principalLabel.textContent = formatRupiah(res.principal);
    monthlyLabel.textContent = formatRupiah(res.monthly);
  };

  [dpSlider, tenorSelect, rateInput].forEach((el) => {
    if (el) el.addEventListener('input', recalc);
  });
  recalc();
}

window.GriyaKpr = { formatRupiah, computeAnnuity };
