const CACHE_NAME = 'petshop-cache-v1';

// SOLO cacheamos assets estáticos
const urlsToCache = [
    '/images/logo.png',
    '/images/icons/gato.png',
    '/images/icons/perro.png',
    '/images/icons/pez.png',
    '/images/icons/ave.png',
    '/css/app.css',
    '/js/app.js',
    '/manifest.json'
];

// Instalar SW
self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => cache.addAll(urlsToCache))
            .then(() => console.log('✅ Archivos estáticos cacheados'))
            .catch(err => console.error('❌ Error al cachear archivos', err))
    );
});

// Activar SW y limpiar cachés antiguas
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(keys => 
            Promise.all(
                keys.filter(key => key !== CACHE_NAME)
                    .map(key => caches.delete(key))
            )
        )
    );
});

// Fetch: assets cacheados, páginas dinámicas siempre del servidor
self.addEventListener('fetch', event => {
    if(event.request.method !== 'GET') return;

    const requestURL = new URL(event.request.url);

    // Cache solo para assets estáticos
    if(requestURL.pathname.startsWith('/images/') ||
       requestURL.pathname.startsWith('/css/') ||
       requestURL.pathname.startsWith('/js/') ||
       requestURL.pathname.endsWith('manifest.json')) {

        event.respondWith(
            caches.match(event.request).then(response => response || fetch(event.request))
        );
    }
    // Resto de rutas van directo al servidor (login, productos, etc.)

    
});
