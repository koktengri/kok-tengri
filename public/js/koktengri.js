// Tema, arama penceresi, menüler, paylaşma ve sayfa yenilemeden tepki verme.
(() => {
  const root = document.documentElement;
  const dialog = document.querySelector('dialog.ara-p');

  document.addEventListener('click', async (event) => {
    document.querySelectorAll('details.acilir[open], details.ben-k[open]').forEach((menu) => {
      if (!menu.contains(event.target)) menu.open = false;
    });
    if (event.target === dialog) dialog.close();

    const target = event.target.closest('[data-tema],[data-ara],[data-geri],[data-paylas]');
    if (!target) return;

    if (target.matches('[data-tema]')) {
      const theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
      root.dataset.theme = theme;
      document.querySelector('meta[name=theme-color]').content = theme === 'dark' ? '#26282B' : '#F7F7F7';
      try { localStorage.setItem('tema', theme); } catch (error) { /* gizli pencere */ }
    } else if (target.matches('[data-ara]')) {
      dialog.showModal();
    } else if (target.matches('[data-geri]')) {
      // Siteye doğrudan bu sayfadan girildiyse bağlantı ana sayfaya gider.
      if (document.referrer.startsWith(location.origin + '/') && history.length > 1) {
        event.preventDefault();
        history.back();
      }
    } else {
      const url = target.dataset.paylas;
      try {
        if (navigator.share) {
          await navigator.share({ title: target.dataset.baslik, url });
        } else {
          await navigator.clipboard.writeText(url);
          const note = target.querySelector('[aria-live]');
          note.textContent = 'Kopyalandı';
          setTimeout(() => { note.textContent = ''; }, 2000);
        }
      } catch (error) { /* paylaşma iptal edildi */ }
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    document.querySelectorAll('details.acilir[open], details.ben-k[open]').forEach((menu) => { menu.open = false; });
  });

  // Tepki, kaydetme ve takip: yanıt sayfasından yalnızca ilgili bölüm alınır, kaydırma yeri korunur.
  document.addEventListener('submit', async (event) => {
    const form = event.target.closest('form[data-yenile]');
    if (!form) return;
    event.preventDefault();
    if (form.dataset.bekliyor) return;
    form.dataset.bekliyor = '1';
    try {
      const response = await fetch(form.action, { method: 'POST', body: new FormData(form), credentials: 'same-origin' });
      if (!response.ok || new URL(response.url).pathname !== location.pathname) return location.reload();
      const page = new DOMParser().parseFromString(await response.text(), 'text/html');
      const id = page.getElementById(form.dataset.yenile) ? form.dataset.yenile : 'icerik';
      document.getElementById(id).replaceWith(page.getElementById(id));
    } catch (error) {
      location.reload();
    }
  });
})();
