/**
 * js/menu.js
 * Fetches live menu data from api/menu.php and renders it into #menu .menu-grid.
 */
(function () {
  'use strict';

  // ── SVG icons (inline so no extra requests) ────────────────────────────────
  const ICONS = {
    default:  '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="24" cy="20" r="10"/><path d="M14 40c0-5.523 4.477-10 10-10s10 4.477 10 10"/></svg>',
    drinks:   '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 12h16v4a8 8 0 01-16 0v-4z"/><path d="M16 16h-3a3 3 0 000 6h3"/><path d="M24 24v8"/><path d="M18 36h12"/></svg>',
    sandwich: '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="20" width="32" height="16" rx="3"/><path d="M16 20v-4a8 8 0 0116 0v4"/><path d="M8 28h32"/></svg>',
    kids:     '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 8h8l2 8H18l2-8z"/><path d="M16 16h16l-2 20H18L16 16z"/><path d="M22 28h4"/></svg>',
  };

  function pickIcon(name) {
    const n = name.toLowerCase();
    if (/drink|beer|cocktail|liquor|shot|bourbon|wine|seltzer|soda|juice/.test(n)) return ICONS.drinks;
    if (/sandwich|toastie|handheld|main/.test(n)) return ICONS.sandwich;
    if (/kid/.test(n)) return ICONS.kids;
    return ICONS.default;
  }

  function esc(str) {
    return String(str)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
  }

  // ── Column builders ──────────────────────────────────────────────────────
  function buildFoodCol(col) {
    const rows = col.items.map(item => {
      const desc  = item.description ? esc(item.description) : '';
      const price = item.price ? `<em class="menu-price">${esc(item.price)}</em>` : '';
      const meta  = [desc, price].filter(Boolean).join(' &mdash; ');
      return `<li><strong>${esc(item.name)}</strong>${meta ? `<span>${meta}</span>` : ''}</li>`;
    }).join('');

    return `<div class="menu-col reveal">
        <div class="menu-col-icon-wrap">${pickIcon(col.name)}</div>
        <h3>${esc(col.name)}</h3>
        <ul class="menu-list">${rows}</ul>
      </div>`;
  }

  function buildDrinksCol(drinks) {
    const rows = drinks.map(d =>
      `<li><strong>${esc(d.name)}</strong><span>${esc(d.description)}</span></li>`
    ).join('');

    return `<div class="menu-col reveal">
        <div class="menu-col-icon-wrap">${ICONS.drinks}</div>
        <h3>Drinks</h3>
        <ul class="menu-list">${rows}</ul>
      </div>`;
  }

  // ── Scroll-reveal for dynamically added cards ─────────────────────────────
  function observeCards(grid) {
    if (!window.IntersectionObserver) {
      grid.querySelectorAll('.reveal').forEach(el => el.classList.add('visible'));
      return;
    }
    const obs = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });
    grid.querySelectorAll('.reveal').forEach(el => obs.observe(el));
  }

  // ── Main fetch & render ───────────────────────────────────────────────────
  async function loadMenu() {
    const grid = document.querySelector('#menu .menu-grid');
    if (!grid) return;

    try {
      const res = await fetch('api/menu.php');
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      const data = await res.json();
      if (data.error) throw new Error(data.error);

      const cols = [
        ...data.food.map(buildFoodCol),
        data.drinks && data.drinks.length ? buildDrinksCol(data.drinks) : '',
      ].filter(Boolean).join('');

      grid.innerHTML = cols;
      observeCards(grid);
    } catch (err) {
      // On error, hide the loading spinner and show fallback link
      console.warn('Menu fetch failed:', err);
      const loading = grid.querySelector('.menu-loading');
      if (loading) {
        loading.innerHTML = '<p>Menu unavailable right now. <a href="order.php">Order Online &raquo;</a></p>';
      }
    }
  }

  document.addEventListener('DOMContentLoaded', loadMenu);
})();
