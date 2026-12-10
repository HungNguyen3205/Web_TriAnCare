/* DANAVA Care — JS nhẹ, không phụ thuộc thư viện. Website vẫn đọc được khi tắt JS. */
(function () {
    var root = document.documentElement;
    root.classList.add('js');

    // Header: bóng khi cuộn
    var header = document.querySelector('[data-header]');
    function onScroll() { if (header) header.classList.toggle('scrolled', window.scrollY > 8); }
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // Menu di động
    var toggle = document.querySelector('[data-nav-toggle]');
    var nav = document.querySelector('[data-nav]');
    function setNav(open) {
        if (!toggle || !nav) return;
        nav.classList.toggle('open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.querySelector('.sr-only').textContent = open ? 'Đóng menu' : 'Mở menu';
    }
    if (toggle && nav) {
        toggle.addEventListener('click', function () { setNav(!nav.classList.contains('open')); });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && nav.classList.contains('open')) { setNav(false); toggle.focus(); }
        });
        window.addEventListener('resize', function () { if (window.innerWidth > 1040) setNav(false); });
    }

    // Tabs (trang Tính năng): mũi tên trái/phải, Home/End
    document.querySelectorAll('[data-tabs]').forEach(function (group) {
        var tabs = Array.prototype.slice.call(group.querySelectorAll('[role=tab]'));
        function select(tab, focus) {
            tabs.forEach(function (item) {
                var active = item === tab;
                item.setAttribute('aria-selected', active ? 'true' : 'false');
                item.tabIndex = active ? 0 : -1;
                var panel = document.getElementById(item.getAttribute('aria-controls'));
                if (panel) panel.hidden = !active;
            });
            if (focus) tab.focus();
        }
        tabs.forEach(function (tab, index) {
            tab.addEventListener('click', function () { select(tab, false); });
            tab.addEventListener('keydown', function (event) {
                var next = null;
                if (event.key === 'ArrowRight') next = tabs[(index + 1) % tabs.length];
                if (event.key === 'ArrowLeft') next = tabs[(index - 1 + tabs.length) % tabs.length];
                if (event.key === 'Home') next = tabs[0];
                if (event.key === 'End') next = tabs[tabs.length - 1];
                if (next) { event.preventDefault(); select(next, true); }
            });
        });
        var fromHash = tabs.filter(function (tab) { return '#' + tab.getAttribute('aria-controls') === location.hash; })[0];
        select(fromHash || tabs[0], false);
    });

    // Lọc chuyên mục bài viết
    document.querySelectorAll('[data-filters]').forEach(function (bar) {
        var buttons = bar.querySelectorAll('button');
        var items = document.querySelectorAll('[data-category]');
        var status = document.querySelector('[data-filter-status]');
        buttons.forEach(function (button) {
            button.addEventListener('click', function () {
                var value = button.getAttribute('data-filter');
                var shown = 0;
                buttons.forEach(function (b) { b.setAttribute('aria-pressed', b === button ? 'true' : 'false'); });
                items.forEach(function (item) {
                    var match = value === 'all' || item.getAttribute('data-category') === value;
                    item.hidden = !match;
                    if (match) shown++;
                });
                if (status) status.textContent = 'Đang hiển thị ' + shown + ' bài viết.';
            });
        });
    });

    // Reveal khi cuộn
    var reveals = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) { entry.target.classList.add('in'); observer.unobserve(entry.target); }
            });
        }, { rootMargin: '0px 0px -8% 0px' });
        reveals.forEach(function (el) { observer.observe(el); });
    } else {
        reveals.forEach(function (el) { el.classList.add('in'); });
    }
})();
