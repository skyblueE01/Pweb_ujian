// app.js - simple helper, plus localStorage sync util (optional)
window.App = {
  csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
  // Try to sync pending contacts saved in localStorage to server (call this manually)
  async syncPending() {
    const pending = JSON.parse(localStorage.getItem('pending_contacts') || '[]');
    if (!pending.length) return {synced:0};
    let synced = 0;
    for (let item of pending) {
      try {
        const form = new FormData();
        for (const k in item) form.append(k, item[k]);
        const res = await fetch('/contacts', {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': this.csrfToken, 'Accept': 'application/json' },
          body: form
        });
        if (res.ok) {
          synced++;
        }
      } catch(e) {
        console.error('sync failed', e);
      }
    }
    if (synced > 0) {
      localStorage.removeItem('pending_contacts');
    }
    return {synced};
  }
};
