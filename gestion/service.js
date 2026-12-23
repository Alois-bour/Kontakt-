// Reçoit les notifications de l'administration. Rien n'est gardé hors ligne : les données restent sur le serveur.
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (e) => e.waitUntil(self.clients.claim()));

self.addEventListener('push', (e) => {
  let m = {};
  try { m = e.data.json(); } catch { /* message illisible : on prévient quand même */ }
  const url = typeof m.url === 'string' && m.url.startsWith('/gestion/') ? m.url : '/gestion/';
  e.waitUntil(Promise.all([
    self.registration.showNotification(m.titre || 'Kontaktcom', { body: m.texte || 'Ouvrez l’application pour voir ce qui est nouveau.', icon: '/gestion/icone-192.png', badge: '/gestion/badge.png', tag: url, data: { url }, lang: 'fr' }),
    typeof m.nombre === 'number' && self.navigator.setAppBadge ? self.navigator.setAppBadge(m.nombre).catch(() => {}) : null,
  ]));
});

self.addEventListener('notificationclick', (e) => {
  e.notification.close();
  const url = new URL(e.notification.data?.url || '/gestion/', self.location.origin).href;
  e.waitUntil((async () => {
    const [ouverte] = await self.clients.matchAll({ type: 'window' });
    if (!ouverte) return self.clients.openWindow(url);
    await ouverte.focus();
    // La page ouverte décide : elle peut contenir une saisie en cours.
    ouverte.postMessage({ ouvrir: url });
  })());
});
