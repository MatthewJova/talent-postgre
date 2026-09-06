// PWA: Service Worker Registration + Install Detection + Offline Indicator

(function () {
    'use strict';

    // --- Service Worker Registration ---
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js').catch(() => {});
        });
    }

    // --- Install Detection ---
    let deferredPrompt = null;

    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        window.__pwaInstallable = true;
        window.dispatchEvent(new CustomEvent('pwa-installable'));
    });

    window.addEventListener('appinstalled', () => {
        deferredPrompt = null;
        window.__pwaInstallable = false;
        window.__pwaInstalled = true;
        window.dispatchEvent(new CustomEvent('pwa-installed'));
    });

    // Expose install function for Alpine
    window.__pwaInstall = async function () {
        if (!deferredPrompt) return false;
        deferredPrompt.prompt();
        const { outcome } = await deferredPrompt.userChoice;
        deferredPrompt = null;
        return outcome === 'accepted';
    };

    // Detect standalone mode
    window.__pwaStandalone =
        window.matchMedia('(display-mode: standalone)').matches ||
        window.navigator.standalone === true;

    // Detect iOS
    window.__pwaIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;

    // --- Offline Indicator ---
    window.__isOnline = navigator.onLine;

    window.addEventListener('online', () => {
        window.__isOnline = true;
        window.dispatchEvent(new CustomEvent('pwa-online'));
    });

    window.addEventListener('offline', () => {
        window.__isOnline = false;
        window.dispatchEvent(new CustomEvent('pwa-offline'));
    });
})();
