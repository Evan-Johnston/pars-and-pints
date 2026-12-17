// Handles auto-scraping Trackman URL on the add/edit tournament forms
document.addEventListener('DOMContentLoaded', () => {
  const urlInput   = document.getElementById('trackman_url');
  const titleInput = document.getElementById('title');
  const descInput  = document.getElementById('description');
  const status     = document.getElementById('scrape-status');

  if (!urlInput) return;

  let lastUrl = '';

  async function scrape(url) {
    if (!url || url === lastUrl) return;
    lastUrl = url;
    status.textContent = 'Fetching tournament info…';
    status.style.color = 'var(--text-muted)';

    try {
      const res  = await fetch('/api/scrape-trackman', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify({ url }),
      });
      const data = await res.json();

      if (data.error) {
        status.textContent = 'Could not auto-fill — enter details manually.';
        status.style.color = 'var(--text-dim)';
        return;
      }

      if (data.title && !titleInput.value) {
        titleInput.value = data.title;
      }
      if (data.description && !descInput.value) {
        descInput.value = data.description;
      }

      status.textContent = data.title ? 'Auto-filled from URL.' : 'No details found — enter manually.';
      status.style.color = data.title ? 'var(--success, #27ae60)' : 'var(--text-dim)';
    } catch {
      status.textContent = 'Could not reach the URL.';
      status.style.color = 'var(--text-dim)';
    }
  }

  urlInput.addEventListener('blur', () => scrape(urlInput.value.trim()));
  urlInput.addEventListener('paste', () => {
    setTimeout(() => scrape(urlInput.value.trim()), 50);
  });
});
