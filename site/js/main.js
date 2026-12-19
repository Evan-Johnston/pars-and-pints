/* =========================================================
   PARS & PINTS — main.js
   ========================================================= */

// ----- NAV: scroll state -----
const nav = document.getElementById('nav');
const onScroll = () => {
  nav.classList.toggle('scrolled', window.scrollY > 40);
};
window.addEventListener('scroll', onScroll, { passive: true });
onScroll();

// ----- NAV: mobile toggle -----
const toggle = document.querySelector('.nav-toggle');
const navLinks = document.querySelector('.nav-links');

toggle.addEventListener('click', () => {
  const isOpen = nav.classList.toggle('nav-open');
  toggle.classList.toggle('open', isOpen);
  toggle.setAttribute('aria-expanded', isOpen);
  document.body.style.overflow = isOpen ? 'hidden' : '';
});

document.querySelectorAll('.nav-links a').forEach(link => {
  link.addEventListener('click', () => {
    nav.classList.remove('nav-open');
    toggle.classList.remove('open');
    toggle.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  });
});

// ----- SCROLL REVEAL -----
const revealObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        revealObserver.unobserve(entry.target);
      }
    });
  },
  { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
);
document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

// ----- PARALLAX: transform background on scroll -----
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const isMobile = window.matchMedia('(max-width: 768px)').matches;

if (!prefersReducedMotion && !isMobile) {
  const parallaxLayers = document.querySelectorAll('.parallax-bg');

  let ticking = false;
  const updateParallax = () => {
    parallaxLayers.forEach(layer => {
      const section = layer.closest('.parallax-section, .parallax-hero');
      if (!section) return;
      const rect = section.getBoundingClientRect();
      const vh = window.innerHeight;
      // Only update when section is in view
      if (rect.bottom < -100 || rect.top > vh + 100) return;
      const speed = parseFloat(layer.dataset.parallaxSpeed) || 0.4;
      // distance from section center to viewport center, scaled by speed
      const sectionCenter = rect.top + rect.height / 2;
      const offset = (vh / 2 - sectionCenter) * speed;
      layer.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0)`;
    });
    ticking = false;
  };

  const onParallaxScroll = () => {
    if (!ticking) {
      window.requestAnimationFrame(updateParallax);
      ticking = true;
    }
  };

  window.addEventListener('scroll', onParallaxScroll, { passive: true });
  window.addEventListener('resize', onParallaxScroll, { passive: true });
  updateParallax();
}

// ----- HERO: subtle mouse parallax (desktop only) -----
const heroBg = document.querySelector('.parallax-hero .parallax-bg');
if (heroBg && window.matchMedia('(pointer: fine)').matches && !prefersReducedMotion) {
  let baseY = 0;
  let mouseX = 0, mouseY = 0;
  document.addEventListener('mousemove', (e) => {
    if (window.scrollY > window.innerHeight) return;
    mouseX = (e.clientX / window.innerWidth - 0.5) * 14;
    mouseY = (e.clientY / window.innerHeight - 0.5) * 10;
  }, { passive: true });
}

// ----- GOLF SCROLL ANIMATION (vertical) -----
(function () {
  const widget   = document.getElementById('golfWidget');
  const ball     = document.getElementById('gfBall');
  const shadow   = document.getElementById('gfShadow');
  const flag     = document.getElementById('gfFlag');
  const confetti = document.getElementById('gfCelebration');
  const txt      = document.getElementById('gfText');

  if (!widget || !ball || prefersReducedMotion) return;

  const BX       = 18;   // ball centre x (fairway centre)
  const BALL_TOP = 14;   // ball y at scroll=0
  const HOLE_Y   = 197;  // hole centre y

  const lerp    = (a, b, t) => a + (b - a) * t;
  const clamp   = (v, lo, hi) => Math.max(lo, Math.min(hi, v));
  const easeOut = t => 1 - (1 - t) * (1 - t);

  // Returns {x, y, rot, alpha, celebrate} from scroll progress 0–1
  function getState(p) {
    const a = clamp((p - 0.02) / 0.98, 0, 1);
    if (a <= 0) return { x: BX, y: BALL_TOP, rot: 0, alpha: 1, celebrate: false };

    if (a < 0.78) {
      // Roll down the fairway — slight left/right drift for realism
      const t   = a / 0.78;
      const y   = lerp(BALL_TOP, 172, t);
      const x   = BX + Math.sin(t * Math.PI * 2.5) * 1.8;
      return { x, y, rot: t * 800, alpha: 1, celebrate: false };
    }
    if (a < 0.87) {
      // Small bounce near hole
      const t = (a - 0.78) / 0.09;
      return { x: BX, y: 172 - Math.sin(t * Math.PI) * 9,
               rot: 800 + t * 60, alpha: 1, celebrate: false };
    }
    if (a < 0.93) {
      // Final roll into hole
      const t = (a - 0.87) / 0.06;
      return { x: BX, y: lerp(172, HOLE_Y - 1, easeOut(t)),
               rot: 860 + t * 20, alpha: 1, celebrate: false };
    }
    // Sink
    const t = (a - 0.93) / 0.07;
    return { x: BX, y: HOLE_Y + t * 13, rot: 880,
             alpha: clamp(1 - t * 3.5, 0, 1), celebrate: t > 0.4 };
  }

  function applyState(s) {
    ball.setAttribute('transform',
      `translate(${s.x.toFixed(2)},${s.y.toFixed(2)}) rotate(${s.rot.toFixed(1)})`);
    ball.style.opacity = s.alpha;

    // Shadow shrinks as ball nears hole and disappears with ball
    const prog = clamp((s.y - BALL_TOP) / (HOLE_Y - BALL_TOP), 0, 1);
    const sr   = 4.5 * (1 - prog * 0.4);
    shadow.setAttribute('cx', s.x.toFixed(2));
    shadow.setAttribute('cy', Math.min(s.y + 1.5, HOLE_Y).toFixed(1));
    shadow.setAttribute('rx', sr.toFixed(1));
    shadow.setAttribute('ry', (sr * 0.4).toFixed(1));
    shadow.style.opacity = (s.alpha * 0.28).toFixed(2);

    if (s.celebrate && !celebrating) {
      celebrating = true;
      confetti.style.opacity = '1';
      confetti.style.animation = 'gfCelebrate 0.45s cubic-bezier(0.34,1.56,0.64,1) forwards';
      txt.style.opacity = '1';
      txt.style.animation = 'gfTextPop 0.5s cubic-bezier(0.34,1.56,0.64,1) forwards';
      flag.classList.add('waving');
    } else if (!s.celebrate && celebrating) {
      celebrating = false;
      confetti.style.opacity = '0';
      confetti.style.animation = '';
      txt.style.opacity = '0';
      txt.style.animation = '';
      flag.classList.remove('waving');
    }
  }

  let lastP = -1, celebrating = false, shown = false;
  let playRaf = null, playStart = null, playing = false;
  const PLAY_DURATION = 2400;

  function update() {
    if (playing) return;
    const max = document.documentElement.scrollHeight - window.innerHeight;
    if (max <= 0) return;
    const p = clamp(window.scrollY / max, 0, 1);
    if (Math.abs(p - lastP) < 0.0003) return;
    lastP = p;

    if (p > 0.02 && !shown)  { shown = true;  widget.classList.add('visible'); }
    if (p <= 0.02 && shown)  { shown = false; widget.classList.remove('visible'); }

    applyState(getState(p));
  }

  function playAnimation() {
    if (playing) return;
    playing = true;
    widget.classList.add('visible');
    playStart = null;

    function frame(ts) {
      if (!playStart) playStart = ts;
      const raw   = Math.min((ts - playStart) / PLAY_DURATION, 1);
      const eased = raw < 0.5 ? 2 * raw * raw : -1 + (4 - 2 * raw) * raw;
      applyState(getState(eased));
      if (raw < 1) {
        playRaf = requestAnimationFrame(frame);
      } else {
        setTimeout(() => {
          playing = false;
          lastP = -1;
          update();
        }, 1800);
      }
    }
    playRaf = requestAnimationFrame(frame);
  }

  widget.addEventListener('click', playAnimation);
  window.addEventListener('scroll', update, { passive: true });
  update();
}());

// ----- NEWSLETTER: subscribe form -----
(function () {
  const popup = document.getElementById('newsletter');
  const form = document.getElementById('newsletter-form');
  if (!form) return;

  const closeBtn = popup?.querySelector('.newsletter-close');
  const storageKey = 'parsAndPintsNewsletterSeen';
  const canUseStorage = (() => {
    try {
      const testKey = `${storageKey}:test`;
      window.localStorage.setItem(testKey, '1');
      window.localStorage.removeItem(testKey);
      return true;
    } catch {
      return false;
    }
  })();

  function hasSeenPopup() {
    return canUseStorage && window.localStorage.getItem(storageKey);
  }

  function rememberPopup(value) {
    if (!canUseStorage) return;
    window.localStorage.setItem(storageKey, value);
  }

  function openPopup() {
    if (!popup || hasSeenPopup()) return;
    popup.hidden = false;
    document.body.classList.add('newsletter-open');
    setTimeout(() => form.email?.focus(), 120);
  }

  function closePopup(value = 'dismissed') {
    if (!popup) return;
    rememberPopup(value);
    popup.hidden = true;
    document.body.classList.remove('newsletter-open');
  }

  if (popup) {
    window.setTimeout(openPopup, 1400);
    closeBtn?.addEventListener('click', () => closePopup('dismissed'));
    popup.addEventListener('click', (e) => {
      if (e.target === popup) closePopup('dismissed');
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !popup.hidden) closePopup('dismissed');
    });
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const msg  = form.querySelector('.newsletter-msg');
    const btn  = form.querySelector('.newsletter-submit');
    const email = form.email.value.trim();
    if (!email) {
      msg.textContent = 'Please enter your email address.';
      msg.className = 'newsletter-msg error';
      return;
    }

    const fullName = (form.full_name?.value || '').trim();
    const parts    = fullName.split(' ');

    btn.disabled = true;
    btn.textContent = 'Submitting…';
    msg.textContent = '';
    msg.className = 'newsletter-msg';

    try {
      const res = await fetch('/api/subscribe.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email,
          given_name:  parts[0] || '',
          family_name: parts.slice(1).join(' ') || '',
          phone:       (form.phone?.value || '').trim(),
        }),
      });
      const data = await res.json();
      if (data.success) {
        form.reset();
        rememberPopup('submitted');
        msg.textContent = "You're in! We'll keep you posted on deals and events.";
        msg.className = 'newsletter-msg';
        btn.textContent = 'Submitted!';
        window.setTimeout(() => closePopup('submitted'), 1200);
      } else {
        throw new Error(data.error || 'Unknown error');
      }
    } catch (err) {
      msg.textContent = 'Something went wrong — please try again.';
      msg.className = 'newsletter-msg error';
      btn.disabled = false;
      btn.textContent = 'Submit';
    }
  });
}());

// ----- TEXT US: modal + form -----
(function () {
  const openBtn  = document.getElementById('textUsOpen');
  const modal    = document.getElementById('textUsModal');
  const closeBtn = document.getElementById('textUsClose');
  const form     = document.getElementById('textus-form');
  if (!form) return;

  // Preselect the topic from ?subject= (e.g. /visit?subject=League+Inquiry#contact)
  const wantedSubject = new URLSearchParams(window.location.search).get('subject');
  if (wantedSubject && form.subject) {
    const opt = Array.from(form.subject.options).find(o => o.value === wantedSubject);
    if (opt) form.subject.value = opt.value;
  }

  const businessPhone = '+16627336363';
  const displayPhone = '(662) 733-6363';

  function openModal() { if (modal) modal.hidden = false; }
  function closeModal() { if (modal) modal.hidden = true; }

  function isSmsCapableDevice() {
    return /Android|iPhone|iPad|iPod/i.test(navigator.userAgent || '');
  }

  function buildSmsBody({ name, email, phone, subject, details }) {
    return [
      `Hi! My name is ${name}.`,
      '',
      'I just submitted the contact form on the Pars & Pints website.',
      '',
      `Topic: ${subject}`,
      'Preferred Contact Method: Text',
      `Email: ${email}`,
      `Phone: ${phone}`,
      ...(details ? [`Details: ${details}`] : []),
      '',
      'Looking forward to hearing from you!'
    ].join('\n');
  }

  function buildInternalMessage({ name, email, phone, preferredContact, subject, details }) {
    return [
      `Topic: ${subject}`,
      `Preferred Contact Method: ${preferredContact}`,
      `Email: ${email}`,
      `Phone: ${phone}`,
      `Name: ${name}`,
      ...(details ? [`Details: ${details}`] : [])
    ].join('\n');
  }

  function setTextResult({ smsHref, isMobile }) {
    const result = form.querySelector('.textus-result');
    const smsLink = form.querySelector('.textus-sms-link');
    const fallback = form.querySelector('.textus-desktop-fallback');
    const copyBtn = form.querySelector('.textus-copy-phone');
    if (!result || !smsLink || !fallback || !copyBtn) return;

    result.hidden = false;
    smsLink.href = smsHref;
    smsLink.hidden = !isMobile;
    fallback.hidden = isMobile;
    copyBtn.hidden = isMobile;
  }

  if (openBtn && modal) {
    openBtn.addEventListener('click', openModal);
    closeBtn?.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });
  }

  form.querySelector('.textus-copy-phone')?.addEventListener('click', async () => {
    const msg = form.querySelector('.textus-msg');
    try {
      await navigator.clipboard.writeText(displayPhone);
      msg.textContent = 'Phone number copied.';
      msg.className = 'textus-msg';
    } catch {
      msg.textContent = `Text us directly at ${displayPhone}.`;
      msg.className = 'textus-msg';
    }
  });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const msg    = form.querySelector('.textus-msg');
    const btn    = form.querySelector('.textus-submit');
    const result = form.querySelector('.textus-result');
    const name   = form.name.value.trim();
    const email  = form.email.value.trim();
    const phone  = form.phone.value.trim();
    const preferredContact = form.preferred_contact.value;
    const subject = form.subject.value;
    const details = (form.details?.value || '').trim();

    if (result) result.hidden = true;

    if (!name || !email || !phone || !preferredContact || !subject) {
      msg.textContent = 'Please complete all fields.';
      msg.className = 'textus-msg error';
      form.reportValidity();
      return;
    }

    btn.disabled = true;
    btn.textContent = 'Submitting...';
    msg.textContent = '';
    msg.className = 'textus-msg';

    const smsBody = buildSmsBody({ name, email, phone, subject, details });
    const smsHref = `sms:${businessPhone}?body=${encodeURIComponent(smsBody)}`;
    const isMobile = isSmsCapableDevice();

    try {
      const res = await fetch('/api/contact.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name,
          phone,
          message: buildInternalMessage({ name, email, phone, preferredContact, subject, details }),
          email,
          subject,
          details,
          preferred_contact: preferredContact,
        }),
      });
      const data = await res.json();
      if (data.success) {
        if (preferredContact === 'Email') {
          msg.textContent = "Thanks! We'll reach out via email shortly.";
        } else if (preferredContact === 'Call') {
          msg.textContent = "Thanks! We'll give you a call shortly.";
        } else {
          msg.textContent = isMobile
            ? 'Thanks! Your messaging app should open next.'
            : `Thanks! Text us directly at ${displayPhone}.`;
          setTextResult({ smsHref, isMobile });
          if (isMobile) window.location.href = smsHref;
        }
        msg.className = 'textus-msg';
        btn.textContent = 'Submitted!';
      } else {
        throw new Error(data.error || 'Unknown error');
      }
    } catch (err) {
      msg.textContent = `Something went wrong. Please try again or call ${displayPhone}.`;
      msg.className = 'textus-msg error';
      btn.disabled = false;
      btn.textContent = 'Submit';
    }
  });
}());

// ----- FAQS: render editable FAQ content -----
(function () {
  const list = document.getElementById('faq-list');
  if (!list) return;

  function esc(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  fetch('/api/faqs.php')
    .then(res => {
      if (!res.ok) throw new Error('FAQ request failed');
      return res.json();
    })
    .then(data => {
      const faqs = Array.isArray(data.faqs) ? data.faqs : [];
      if (!faqs.length) {
        list.innerHTML = '<p class="faq-loading">FAQs are coming soon.</p>';
        return;
      }

      list.innerHTML = faqs.map((faq, idx) => `
        <details class="faq-item" ${idx === 0 ? 'open' : ''}>
          <summary>${esc(faq.question)}</summary>
          <div class="faq-answer">${esc(faq.answer).replace(/\n/g, '<br>')}</div>
        </details>
      `).join('');
    })
    .catch(() => {
      list.innerHTML = '<p class="faq-loading">Have a question? Contact us and we&apos;ll help.</p>';
    });
}());

// ----- SOCIAL: lazy embedded previews -----
(function () {
  const embeds = document.querySelectorAll('[data-social-embed]');
  if (!embeds.length) return;

  function loadInstagramPost(shell) {
    const postUrl = (shell.dataset.instagramPost || '').trim();
    if (!postUrl) return;

    shell.innerHTML = `
      <blockquote class="instagram-media"
        data-instgrm-permalink="${postUrl}"
        data-instgrm-version="14"></blockquote>`;

    if (window.instgrm?.Embeds?.process) {
      window.instgrm.Embeds.process();
      return;
    }

    const script = document.createElement('script');
    script.async = true;
    script.src = 'https://www.instagram.com/embed.js';
    document.body.appendChild(script);
  }

  function loadFacebookPage(shell) {
    const pageUrl = (shell.dataset.facebookUrl || '').trim();
    if (!pageUrl) return;

    shell.innerHTML = `
      <a class="facebook-preview-card" href="${pageUrl}" target="_blank" rel="noopener">
        <span class="facebook-preview-kicker">Latest from Facebook</span>
        <strong>Events, tournaments, and what's happening at the bar</strong>
        <span>Open the live feed for recent posts, event notes, and tournament updates.</span>
        <b>View Latest Posts &raquo;</b>
      </a>`;
  }

  function loadEmbed(shell) {
    if (shell.dataset.loaded === 'true') return;
    shell.dataset.loaded = 'true';
    if (shell.dataset.platform === 'instagram') loadInstagramPost(shell);
    if (shell.dataset.platform === 'facebook') loadFacebookPage(shell);
  }

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        loadEmbed(entry.target);
        observer.unobserve(entry.target);
      });
    }, { rootMargin: '240px 0px' });
    embeds.forEach((shell) => observer.observe(shell));
  } else {
    embeds.forEach(loadEmbed);
  }
}());

// ----- MAP: lazy iframe load, remembered after first load -----
(function () {
  const wrapper = document.querySelector('[data-map-embed]');
  if (!wrapper) return;

  const storageKey = 'parsAndPintsMapLoaded';

  function canUseStorage() {
    try {
      const testKey = `${storageKey}:test`;
      window.localStorage.setItem(testKey, '1');
      window.localStorage.removeItem(testKey);
      return true;
    } catch {
      return false;
    }
  }

  const storageAvailable = canUseStorage();

  function rememberLoaded() {
    if (!storageAvailable) return;
    window.localStorage.setItem(storageKey, 'true');
  }

  function wasLoaded() {
    return storageAvailable && window.localStorage.getItem(storageKey) === 'true';
  }

  function loadMap() {
    if (wrapper.dataset.loaded === 'true') return;
    wrapper.dataset.loaded = 'true';
    rememberLoaded();
    wrapper.innerHTML = `
      <iframe
        src="https://maps.google.com/maps?q=2842+May+Blvd+Southaven+MS+38672&output=embed"
        width="100%" height="420" style="border:0;display:block;"
        loading="lazy"
        allowfullscreen referrerpolicy="no-referrer-when-downgrade"
        title="Pars and Pints location map"></iframe>`;
  }

  wrapper.querySelector('[data-load-map]')?.addEventListener('click', loadMap);

  if (wasLoaded()) {
    loadMap();
    return;
  }

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        loadMap();
        observer.disconnect();
      });
    }, { rootMargin: '180px 0px' });
    observer.observe(wrapper);
  }
}());

/* ── Analytics: count clicks on Book, Membership, Call and Directions links ── */
(function () {
  document.addEventListener('click', (event) => {
    const link = event.target.closest && event.target.closest('a[href]');
    if (!link || typeof window.gtag !== 'function') return;
    const href = link.getAttribute('href') || '';
    let name = '';
    if (href.includes('yourgolfbooking.com') && href.includes('/memberships')) name = 'membership_click';
    else if (href.includes('yourgolfbooking.com')) name = 'book_bay_click';
    else if (href.startsWith('tel:')) name = 'phone_click';
    else if (href.includes('maps.google') || href.includes('google.com/maps')) name = 'directions_click';
    else if (href.includes('subject=Event')) name = 'event_inquiry_click';
    if (!name) return;
    window.gtag('event', name, {
      link_text: (link.textContent || '').trim().slice(0, 60),
      page_path: window.location.pathname,
    });
  });
}());
