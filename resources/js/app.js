// DANAVA Care — JS nền.
// Alpine đi kèm Livewire (không import Alpine riêng để tránh nạp hai lần).
// Mỗi module đặt file tại resources/js/modules/*.js và đăng ký component trong sự kiện `alpine:init`.

import.meta.glob('./modules/*.js', { eager: true });

document.addEventListener('alpine:init', () => {
    const Alpine = window.Alpine;

    // Trạng thái mạng: hiển thị trung thực, không giả dữ liệu mới.
    Alpine.data('networkStatus', () => ({
        offline: !navigator.onLine,
        init() {
            window.addEventListener('online', () => (this.offline = false));
            window.addEventListener('offline', () => (this.offline = true));
        },
    }));

    // Polling thích ứng: chậm lại khi tab ẩn, dừng khi mất mạng.
    // Dùng: x-data="adaptivePoll({ url, interval: 15000 })" @poll-data="..."
    Alpine.data('adaptivePoll', ({ url, interval = 15000, hiddenFactor = 4 }) => ({
        timer: null,
        etag: null,
        failed: 0,
        init() {
            this.schedule();
            document.addEventListener('visibilitychange', () => this.schedule(true));
        },
        destroy() {
            clearTimeout(this.timer);
        },
        schedule(immediate = false) {
            clearTimeout(this.timer);
            const base = document.hidden ? interval * hiddenFactor : interval;
            const backoff = Math.min(base * 2 ** this.failed, 120000);
            this.timer = setTimeout(() => this.tick(), immediate && !document.hidden ? 300 : backoff);
        },
        async tick() {
            if (!navigator.onLine) return this.schedule();
            try {
                const headers = { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
                if (this.etag) headers['If-None-Match'] = this.etag;
                const response = await fetch(url, { headers, credentials: 'same-origin' });
                if (response.status === 401 || response.status === 403) {
                    // Phiên hết hạn hoặc quyền đã bị thu hồi: tải lại để server quyết định.
                    window.location.reload();
                    return;
                }
                if (response.status === 200) {
                    this.etag = response.headers.get('ETag');
                    this.$dispatch('poll-data', await response.json());
                }
                this.failed = 0;
            } catch {
                this.failed = Math.min(this.failed + 1, 4);
            }
            this.schedule();
        },
    }));

    // Xác nhận trước thao tác quan trọng: <form x-data="confirmSubmit('Nội dung?')" @submit="check">
    Alpine.data('confirmSubmit', (message) => ({
        check(event) {
            if (!window.confirm(message)) event.preventDefault();
        },
    }));

    // Sao chép vào clipboard có phản hồi.
    Alpine.data('copyText', (text) => ({
        copied: false,
        async copy() {
            try {
                await navigator.clipboard.writeText(text);
                this.copied = true;
                setTimeout(() => (this.copied = false), 2000);
            } catch {
                window.prompt('Sao chép nội dung:', text);
            }
        },
    }));
});

// CSRF cho fetch thủ công.
window.danava = {
    csrf: () => document.querySelector('meta[name="csrf-token"]')?.content ?? '',
    async post(url, body = {}) {
        const response = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': window.danava.csrf(), 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify(body),
        });
        const data = await response.json().catch(() => ({}));
        if (!response.ok) throw Object.assign(new Error(data.message || 'Yêu cầu không thành công'), { status: response.status, data });
        return data;
    },
};

// PWA: service worker chỉ cache shell/asset công khai (xem public/sw.js).
if ('serviceWorker' in navigator && window.isSecureContext) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').then((registration) => {
            registration.addEventListener('updatefound', () => {
                const worker = registration.installing;
                worker?.addEventListener('statechange', () => {
                    if (worker.state === 'installed' && navigator.serviceWorker.controller) {
                        window.dispatchEvent(new CustomEvent('pwa-update-ready', { detail: registration }));
                    }
                });
            });
        }).catch(() => {});
    });
}
