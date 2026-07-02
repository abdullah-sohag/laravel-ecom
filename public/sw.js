const CACHE_NAME = 'livewire-pwa-cache-v1';

const urlsToCache = [
    // '/',
    "/offline",
    "/img/offline.png",
    "/css/bootstrap.min.css",
    "/css/style.css",
    "/css/sweetalert2.min.css",
    "/js/bootstrap.min.js",
    "/js/header.js",
    "/js/main.js",
];


self.addEventListener("install", (e) => {
    e.waitUntil(
        caches.open(CACHE_NAME).then((s) => {
            return s.addAll(urlsToCache);
        }),
    );
});


self.addEventListener("fetch", (e) => {
    if(e.request.method !== "GET") return;

    e.respondWith(
        caches.match(e.request).then((r) => {
            return r||fetch(e.request).catch(()=>{
                return caches.match('/offline')
            })
        }),
    );
});