<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Out of Bounds | Pars &amp; Pints</title>
  <meta name="robots" content="noindex"/>
  <!-- put Bri's GA4 tag here -->

  <link rel="icon" type="image/svg+xml" href="/assets/logos/Pars%20Logo.svg"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --gold:       #c9a84c;
      --gold-light: #e0c06e;
      --bg:         #0d2018;
      --text:       #f0ece2;
      --text-muted: #8aab90;
    }

    body {
      background:
        radial-gradient(ellipse 70% 45% at 50% 18%, rgba(45,92,66,0.22), transparent 62%),
        var(--bg);
      color: var(--text);
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      min-height: 100svh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: clamp(1.25rem, 3vw, 2rem) 1.5rem;
      text-align: center;
    }

    /* ── Logo ── */
    .logo-wrap { margin-bottom: clamp(0.8rem, 2vw, 1.25rem); }
    .logo-wrap img {
      height: clamp(76px, 9vw, 104px);
      width: auto;
      opacity: 0.95;
      filter: drop-shadow(0 14px 28px rgba(0,0,0,0.28));
    }

    /* ── Scene — no background, bleeds into page ── */
    .scene-wrap {
      width: 100%;
      max-width: 680px;
      margin: 0 auto clamp(1rem, 2.5vw, 1.45rem);
      overflow: hidden;
    }
    .scene-wrap svg {
      width: 100%;
      height: auto;
      max-height: 245px;
      display: block;
      overflow: visible;
    }

    /* ── Copy ── */
    .err-eyebrow {
      font-size: 0.72rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.18em;
      color: var(--gold);
      margin-bottom: 0.6rem;
    }

    .err-heading {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: clamp(2.2rem, 5vw, 3.05rem);
      font-weight: 900;
      color: var(--text);
      line-height: 1.1;
      margin-bottom: 1rem;
    }

    .err-divider {
      width: 40px;
      height: 2px;
      background: var(--gold);
      margin: 0 auto 1rem;
      opacity: 0.5;
    }

    .err-sub {
      font-size: 0.95rem;
      color: var(--text-muted);
      max-width: 400px;
      margin: 0 auto 1.6rem;
      line-height: 1.7;
    }

    /* ── Buttons ── */
    .err-actions {
      display: flex;
      gap: 0.85rem;
      justify-content: center;
      flex-wrap: wrap;
    }

    .btn-primary {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      background: var(--gold);
      color: #0d2018;
      font-family: 'Inter', sans-serif;
      font-size: 0.8rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.09em;
      text-decoration: none;
      padding: 0.8rem 1.6rem;
      border-radius: 6px;
      transition: background 0.2s;
    }
    .btn-primary:hover { background: var(--gold-light); }

    .btn-outline {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      background: transparent;
      color: var(--text-muted);
      font-family: 'Inter', sans-serif;
      font-size: 0.8rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.09em;
      text-decoration: none;
      padding: 0.8rem 1.4rem;
      border-radius: 6px;
      border: 1px solid rgba(201,168,76,0.3);
      transition: border-color 0.2s, color 0.2s;
    }
    .btn-outline:hover { border-color: var(--gold); color: var(--gold); }

    /* ── Animations ── */
    @keyframes ballTravel {
      0%    { transform: translate(-70px, 298px); opacity: 1; }
      43%   { transform: translate(645px, 290px); opacity: 1; }   /* approaching */
      50%   { transform: translate(718px, 303px); opacity: 1; }   /* lips out    */
      57%   { transform: translate(775px, 289px); opacity: 1; }   /* past hole   */
      73%   { transform: translate(1060px, 296px); opacity: 1; }  /* off screen  */
      74%   { transform: translate(1060px, 430px); opacity: 0; }  /* falls       */
      84%   { transform: translate(-70px, 298px);  opacity: 0; }  /* reset       */
      95%   { transform: translate(-70px, 298px);  opacity: 0; }
      100%  { transform: translate(-70px, 298px);  opacity: 1; }
    }

    @keyframes starPulse {
      0%, 100% { opacity: 0.8; }
      50%       { opacity: 0.2; }
    }

    @keyframes flagWaft {
      0%, 100% { transform: skewX(0deg); }
      50%       { transform: skewX(5deg); }
    }

    .ball-g { animation: ballTravel 6s cubic-bezier(0.4, 0, 0.6, 1) infinite; }

    .star  { animation: starPulse 3s ease-in-out infinite; }
    .star:nth-child(2) { animation-delay: 0.6s; }
    .star:nth-child(3) { animation-delay: 1.2s; }
    .star:nth-child(4) { animation-delay: 1.9s; }
    .star:nth-child(5) { animation-delay: 0.3s; }
    .star:nth-child(6) { animation-delay: 1.5s; }
    .star:nth-child(7) { animation-delay: 2.2s; }
    .star:nth-child(8) { animation-delay: 0.8s; }
    .star:nth-child(9) { animation-delay: 2.7s; }

    .flag-pennant {
      animation: flagWaft 2.6s ease-in-out infinite;
      transform-origin: 718px 148px;
    }

    @media (max-width: 640px) {
      .scene-wrap {
        max-width: 520px;
        margin-bottom: 1.15rem;
      }

      .scene-wrap svg { max-height: 210px; }
      .err-sub { margin-bottom: 1.6rem; }
    }
  </style>
</head>
<body>

  <div class="logo-wrap">
    <a href="/"><img src="/assets/logos/Pars%20Logo.svg" alt="Pars &amp; Pints"/></a>
  </div>

  <!-- Golf scene — transparent background blends into page -->
  <div class="scene-wrap" aria-hidden="true">
    <svg viewBox="0 0 1080 390" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <radialGradient id="moonGlow" cx="50%" cy="50%" r="50%">
          <stop offset="0%"   stop-color="#fff9e8" stop-opacity="0.18"/>
          <stop offset="100%" stop-color="#fff9e8" stop-opacity="0"/>
        </radialGradient>
        <radialGradient id="holeGlow" cx="50%" cy="50%" r="50%">
          <stop offset="0%"   stop-color="#c9a84c" stop-opacity="0.28"/>
          <stop offset="100%" stop-color="#c9a84c" stop-opacity="0"/>
        </radialGradient>
        <radialGradient id="ballGrad" cx="33%" cy="28%" r="65%">
          <stop offset="0%"   stop-color="#ffffff"/>
          <stop offset="80%"  stop-color="#e4e4e4"/>
          <stop offset="100%" stop-color="#cccccc"/>
        </radialGradient>
      </defs>

      <!-- Moon -->
      <ellipse cx="978" cy="55" rx="44" ry="44" fill="url(#moonGlow)"/>
      <circle  cx="978" cy="55" r="20" fill="#fffaee" opacity="0.95"/>
      <circle  cx="988" cy="47" r="17" fill="#0d2018"/>

      <!-- Stars -->
      <circle class="star" cx="62"  cy="38"  r="1.6" fill="white" opacity="0.8"/>
      <circle class="star" cx="195" cy="65"  r="1.2" fill="white" opacity="0.7"/>
      <circle class="star" cx="328" cy="24"  r="1.8" fill="white" opacity="0.9"/>
      <circle class="star" cx="470" cy="52"  r="1.3" fill="white" opacity="0.6"/>
      <circle class="star" cx="555" cy="18"  r="1.5" fill="white" opacity="0.8"/>
      <circle class="star" cx="672" cy="72"  r="1.1" fill="white" opacity="0.7"/>
      <circle class="star" cx="758" cy="30"  r="1.7" fill="white" opacity="0.9"/>
      <circle class="star" cx="148" cy="85"  r="1.2" fill="white" opacity="0.6"/>
      <circle class="star" cx="415" cy="80"  r="1.0" fill="white" opacity="0.5"/>

      <!-- Tree silhouette -->
      <path d="M 0,240 L 16,218 L 28,230 L 42,204 L 56,222 L 70,208 L 84,226
               L 100,210 L 116,226 L 132,208 L 148,222 L 164,210 L 180,226
               L 198,212 L 216,226 L 236,208 L 256,224 L 276,206 L 296,222
               L 316,210 L 336,224 L 356,212 L 376,226 L 396,208 L 416,222
               L 436,210 L 456,224 L 476,208 L 496,222 L 516,210 L 536,224
               L 556,208 L 576,222 L 596,210 L 616,224 L 636,208 L 656,222
               L 676,210 L 696,224 L 716,208 L 736,222 L 756,210 L 776,224
               L 796,208 L 816,222 L 836,210 L 856,224 L 1080,224
               L 1080,390 L 0,390 Z"
            fill="#071009" opacity="0.9"/>

      <!-- Back rough -->
      <path d="M -10,305 Q 300,294 600,308 Q 840,320 1090,306 L 1090,390 L -10,390 Z"
            fill="#1a3a22"/>

      <!-- Fairway -->
      <path d="M -10,300 Q 300,289 600,303 Q 840,315 1090,301 L 1090,390 L -10,390 Z"
            fill="#245830"/>

      <!-- Top edge highlight -->
      <path d="M -10,300 Q 300,289 600,303 Q 840,315 1090,301"
            fill="none" stroke="#307840" stroke-width="2.5" opacity="0.8"/>

      <!-- Mown stripe -->
      <path d="M -10,308 Q 300,297 600,311 Q 840,323 1090,309"
            fill="none" stroke="#1c4826" stroke-width="10" opacity="0.45"/>
      <path d="M -10,317 Q 300,306 600,320 Q 840,332 1090,318"
            fill="none" stroke="#2a6035" stroke-width="10" opacity="0.3"/>

      <!-- Hole glow -->
      <ellipse cx="718" cy="298" rx="38" ry="18" fill="url(#holeGlow)"/>

      <!-- Hole cup -->
      <ellipse cx="718" cy="300" rx="16" ry="6" fill="#050e07"/>
      <ellipse cx="718" cy="298" rx="16" ry="4" fill="none" stroke="#c9a84c" stroke-width="0.7" opacity="0.4"/>

      <!-- Flag pole -->
      <line x1="718" y1="300" x2="718" y2="148" stroke="#8a9e8c" stroke-width="2.4"/>

      <!-- Flag pennant -->
      <polygon class="flag-pennant" points="718,148 772,168 718,188" fill="#c9a84c"/>
      <polygon points="718,148 748,160 718,167" fill="#e0c06e" opacity="0.5"/>

      <!-- Golf ball -->
      <g class="ball-g">
        <circle cx="0" cy="0" r="12" fill="url(#ballGrad)"/>
        <ellipse cx="0" cy="0" rx="12" ry="5.5" fill="none" stroke="rgba(0,0,0,0.07)" stroke-width="0.9"/>
        <ellipse cx="0" cy="0" rx="5.5" ry="12" fill="none" stroke="rgba(0,0,0,0.07)" stroke-width="0.9"/>
      </g>
    </svg>
  </div>

  <p class="err-eyebrow">Error 404</p>
  <h1 class="err-heading">Out of Bounds</h1>
  <div class="err-divider"></div>
  <p class="err-sub">That shot went way left. The page you're looking for doesn't exist — but the clubhouse is right here.</p>

  <div class="err-actions">
    <a href="/" class="btn-primary">Back to the Clubhouse &rarr;</a>
    <a href="/calendar" class="btn-outline">View Events</a>
  </div>

</body>
</html>
