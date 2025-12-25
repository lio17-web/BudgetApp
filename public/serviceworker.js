self.addEventListener('install', function(e) {
  console.log('Service Worker installé');
});

self.addEventListener('fetch', function(e) {
  console.log('Fetch intercepté : ', e.request.url);
});
