/* global state */
const BOOK_URL = 'https://yourgolfbooking.com/venues/pars-and-pints/booking';

const DAYS   = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
const DAYS_S = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
const MONTHS = ['January','February','March','April','May','June','July','August','September','October','November','December'];

let year  = new Date().getFullYear();
let month = new Date().getMonth() + 1; // 1-12
const cache = {};

// ---- DOM refs ----
const gridEl     = document.getElementById('cal-days');
const titleEl    = document.getElementById('cal-month-title');
const prevBtn    = document.getElementById('cal-prev');
const nextBtn    = document.getElementById('cal-next');
const modal      = document.getElementById('cal-modal');
const modalBack  = document.getElementById('cal-modal-backdrop');
const modalClose = document.getElementById('cal-modal-close');
const modalBody  = document.getElementById('cal-modal-body');

// ---- Init ----
prevBtn.addEventListener('click', () => { stepMonth(-1); });
nextBtn.addEventListener('click', () => { stepMonth(1); });
modalBack.addEventListener('click', closeModal);
modalClose.addEventListener('click', closeModal);
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

loadMonth(year, month);

// ---- Month navigation ----
function stepMonth(dir) {
  month += dir;
  if (month > 12) { month = 1;  year++; }
  if (month < 1)  { month = 12; year--; }
  loadMonth(year, month);
}

// ---- Fetch + render ----
async function loadMonth(y, m) {
  const key = `${y}-${String(m).padStart(2, '0')}`;
  titleEl.textContent = `${MONTHS[m - 1]} ${y}`;
  renderLoading();

  if (!cache[key]) {
    try {
      const res  = await fetch(`/api/tournaments?month=${key}`);
      cache[key] = await res.json();
    } catch {
      cache[key] = { tournaments: [], hours: {}, specials: [], announcements: [] };
    }
  }

  renderGrid(y, m, cache[key]);
}

function renderLoading() {
  gridEl.innerHTML = '<div class="cal-loading">Loading…</div>';
}

function renderGrid(y, m, data) {
  const today     = new Date();
  const todayStr  = `${today.getFullYear()}-${String(today.getMonth()+1).padStart(2,'0')}-${String(today.getDate()).padStart(2,'0')}`;
  const firstDay  = new Date(y, m - 1, 1).getDay(); // 0=Sun
  const daysInMonth = new Date(y, m, 0).getDate();

  // Index tournaments by date
  const byDate = {};
  (data.tournaments || []).forEach(t => {
    const d = t.event_date;
    if (!byDate[d]) byDate[d] = [];
    byDate[d].push(t);
  });

  let html = '';
  let cellCount = 0;

  // Empty lead cells
  for (let i = 0; i < firstDay; i++) {
    html += '<div class="cal-day cal-day--empty"></div>';
    cellCount++;
  }

  // Day cells
  for (let d = 1; d <= daysInMonth; d++) {
    const dateStr  = `${y}-${String(m).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
    const isToday  = dateStr === todayStr;
    const isPast   = dateStr < todayStr;
    const events   = byDate[dateStr] || [];
    const hasEvts  = events.length > 0;

    let cls = 'cal-day';
    if (isToday) cls += ' cal-day--today';
    if (isPast && !isToday) cls += ' cal-day--past';
    if (hasEvts) cls += ' cal-day--has-event';

    html += `<div class="${cls}" data-date="${dateStr}" data-has-events="${hasEvts}">`;
    html += `<div class="cal-day-num" data-has-events="${hasEvts}">${d}</div>`;
    html += '<div class="cal-day-events">';

    const shown = events.slice(0, 2);
    shown.forEach(t => {
      const label = escHtml(t.title);
      html += `<div class="cal-event-pill">${label}</div>`;
    });
    if (events.length > 2) {
      html += `<div class="cal-event-more">+${events.length - 2} more</div>`;
    }

    html += '</div></div>';
    cellCount++;
  }

  // Trailing empty cells to complete last row
  const remainder = cellCount % 7;
  if (remainder !== 0) {
    for (let i = 0; i < 7 - remainder; i++) {
      html += '<div class="cal-day cal-day--empty"></div>';
    }
  }

  gridEl.innerHTML = html;

  // Click handlers
  gridEl.querySelectorAll('.cal-day:not(.cal-day--empty)').forEach(cell => {
    cell.addEventListener('click', () => openModal(cell.dataset.date, data));
  });
}

// ---- Modal ----
function openModal(dateStr, data) {
  const date    = new Date(dateStr + 'T12:00:00');
  const dow     = date.getDay(); // 0=Sun
  const dayName = DAYS[dow];
  const label   = `${dayName}, ${MONTHS[date.getMonth()]} ${date.getDate()}, ${date.getFullYear()}`;

  // Hours
  const hours  = (data.hours || {})[dow];
  let hoursHtml = '';
  if (!hours) {
    hoursHtml = '<div class="cal-modal-hours">Hours not set</div>';
  } else if (hours.closed) {
    hoursHtml = '<div class="cal-modal-hours closed">Closed</div>';
  } else {
    hoursHtml = `<div class="cal-modal-hours">${formatTime(hours.open)} – ${formatTime(hours.close)}</div>`;
  }

  // Tournaments for this date
  const tournaments = (data.tournaments || []).filter(t => t.event_date === dateStr);

  // Specials for this date (recurring day OR specific date)
  const specials = (data.specials || []).filter(s => {
    if (s.day_of_week !== null && parseInt(s.day_of_week, 10) === dow) return true;
    if (s.special_date === dateStr) return true;
    return false;
  });

  // Announcements (show all active)
  const announcements = data.announcements || [];

  // Build modal HTML
  let body = '';

  // Announcements
  if (announcements.length) {
    body += `<div class="cal-modal-section">
      <div class="cal-modal-section-title">Announcements</div>`;
    announcements.forEach(a => {
      body += `<div class="cal-announcement">
        <strong>${escHtml(a.title)}</strong>
        <p>${escHtml(a.body)}</p>
      </div>`;
    });
    body += '</div>';
  }

  // Tournaments
  body += `<div class="cal-modal-section">
    <div class="cal-modal-section-title">Tournaments</div>`;
  if (!tournaments.length) {
    body += '<p class="cal-modal-empty">No tournaments scheduled.</p>';
  } else {
    tournaments.forEach(t => {
      let meta = '';
      if (t.start_time) meta += `<span>${formatTime(t.start_time)}${t.end_time ? ' – ' + formatTime(t.end_time) : ''}</span>`;
      if (t.rsvp_count) meta += `<span>${t.rsvp_count} RSVP${t.rsvp_count != 1 ? 's' : ''}</span>`;
      if (t.max_players) meta += `<span>Max ${t.max_players}</span>`;

      body += `<div class="modal-tournament">
        <div class="modal-tournament-title">${escHtml(t.title)}</div>
        ${meta ? `<div class="modal-tournament-meta">${meta}</div>` : ''}
        ${t.description ? `<div class="modal-tournament-desc">${escHtml(t.description)}</div>` : ''}
        <div class="modal-tournament-links">
          <a class="modal-tournament-link" href="/tournament?id=${t.id}">Full Details &rarr;</a>
          ${t.trackman_url ? `<a class="modal-tournament-link" href="${escHtml(t.trackman_url)}" target="_blank" rel="noopener">Trackman &rarr;</a>` : ''}
        </div>
      </div>`;
    });
  }
  body += '</div>';

  // Drink Specials
  const drinkSpecials = specials.filter(s => s.type === 'drink' || !s.type);
  body += `<div class="cal-modal-section">
    <div class="cal-modal-section-title">🍺 Drink Specials</div>`;
  if (!drinkSpecials.length) {
    body += '<p class="cal-modal-empty">No drink specials today.</p>';
  } else {
    body += '<div class="special-list">';
    drinkSpecials.forEach(s => {
      body += `<div class="special-item">
        <span class="special-name">${escHtml(s.name)}</span>
        ${s.price ? `<span class="special-price">$${parseFloat(s.price).toFixed(2)}</span>` : ''}
      </div>
      ${s.description ? `<div class="special-desc">${escHtml(s.description)}</div>` : ''}`;
    });
    body += '</div>';
  }
  body += '</div>';

  // Food Specials
  const foodSpecials = specials.filter(s => s.type === 'food');
  body += `<div class="cal-modal-section">
    <div class="cal-modal-section-title">🍔 Food Specials</div>`;
  if (!foodSpecials.length) {
    body += '<p class="cal-modal-empty">No food specials today.</p>';
  } else {
    body += '<div class="special-list">';
    foodSpecials.forEach(s => {
      body += `<div class="special-item">
        <span class="special-name">${escHtml(s.name)}</span>
        ${s.price ? `<span class="special-price">$${parseFloat(s.price).toFixed(2)}</span>` : ''}
      </div>
      ${s.description ? `<div class="special-desc">${escHtml(s.description)}</div>` : ''}`;
    });
    body += '</div>';
  }
  body += '</div>';

  // Inject
  document.getElementById('cal-modal-date').textContent = label;
  document.getElementById('cal-modal-hours-wrap').innerHTML = hoursHtml;
  modalBody.innerHTML = body;

  modal.hidden = false;
  document.body.style.overflow = 'hidden';
  modal.querySelector('.cal-modal-box').scrollTop = 0;
}

function closeModal() {
  modal.hidden = true;
  document.body.style.overflow = '';
}

// ---- Helpers ----
function formatTime(t) {
  if (!t) return '';
  const [h, m] = t.split(':');
  const hour = parseInt(h, 10);
  const min  = m === '00' ? '' : `:${m}`;
  return `${hour % 12 || 12}${min} ${hour < 12 ? 'AM' : 'PM'}`;
}

function escHtml(str) {
  if (!str) return '';
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}
