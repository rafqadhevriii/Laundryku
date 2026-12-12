import './bootstrap';
import './order-composer';
import './confirm-actions';

document.documentElement.classList.add('js');

/* ============ Global scroll reveal / stagger ============ */
/* Every app route uses the same outer card, grid, form and page primitives.
   Only the outermost visible surface is revealed, preventing nested cards
   from animating twice. Content is never hidden unless the observer is ready. */
{
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!reducedMotion.matches && 'IntersectionObserver' in window) {
        const selector = [
            '.app-body .main .page-heading',
            '.app-body .main .operation-intro',
            '.app-body .main .coach-order-intro',
            '.app-body .main .composer-intro',
            '.app-body .main .filter-toolbar',
            '.app-body .main .card',
            '.app-body .main .kpi-card',
            '.app-body .main .bento-hero',
            '.app-body .main .bento-stat',
            '.app-body .main .bento-panel',
            '.app-body .main .bento-attention',
            '.app-body .main .module-context',
            '.app-body .main .module-help',
            '.app-body .main .module-facts',
            '.app-body .main .module-form-card',
            '.app-body .main .studio-panel',
            '.app-body .main .stock-card',
            '.app-body .main .qris-panel',
            '.app-body .main .shift-review',
            '.app-body .main .order-preview',
            '.app-body .main .studio-customer-card',
            '.app-body .main .table-wrap',
            '.app-body .main .identity-list',
            '.app-body .main .composer-summary',
            '.app-body .main .reconciliation-hero',
            '.app-body .main .reconciliation-card',
            '.app-body .main .profile-panel',
            '.app-body .main .profile-panels > *',
            '.app-body .main .payment-history',
            '.app-body .main .payment-form',
            '.app-body .main .order-timeline',
            '.app-body .main .order-timeline > *',
            '.app-body .main .studio-customer-panel',
            '.app-body .main .qris-settings-card',
            '.app-body .main .qris-preview-panel',
            '.app-body .main .qris-empty-state',
            '.app-body .main .empty-state',
            '.app-body .main .operation-pagination',
            '.app-body .main .module-kpis > *',
            '.app-body .main .shift-balance-grid > *',
            '.app-body .main .detail-grid > *',
            '.app-body .main .module-split > *',
            '.app-body .main .stock-grid > *',
            '.app-body .main .payment-grid > *',
            '.app-body .main .studio-page-primary',
            '.app-body .main .module-details',
            '.app-body .main .notice',
            '.guest-body .auth-story',
            '.guest-body .auth-card',
            '.guest-body .auth-flow li'
        ].join(',');

        const candidates = Array.from(document.querySelectorAll(selector));
        const siblingOrder = new Map();
        const targets = [];

        for (const element of candidates) {
            /* Do not animate a child again when its containing card already animates. */
            if (element.closest('[data-motion-state]')) continue;
            if (!element.getClientRects().length) continue;

            const parent = element.parentElement;
            const index = siblingOrder.get(parent) || 0;
            siblingOrder.set(parent, index + 1);

            const baseDelay = Math.min(index, 6) * 46;
            const childDelay = Number.parseFloat(
                getComputedStyle(element).getPropertyValue('--motion-child-delay')
            ) || 0;

            element.dataset.motionState = 'pending';
            element.style.setProperty('--motion-delay', (baseDelay + childDelay) + 'ms');
            targets.push(element);
        }

        if (targets.length) {
            document.documentElement.classList.add('motion-ready');

            const revealObserver = new IntersectionObserver((entries, observer) => {
                for (const entry of entries) {
                    if (!entry.isIntersecting) continue;
                    entry.target.dataset.motionState = 'visible';
                    const finishReveal = event => {
                        if (event.target !== entry.target || event.animationName !== 'laundry-content-enter') return;
                        /* Release the animation fill so hover/focus transforms work normally afterwards. */
                        entry.target.dataset.motionState = 'settled';
                        entry.target.style.removeProperty('--motion-delay');
                        entry.target.removeEventListener('animationend', finishReveal);
                    };
                    entry.target.addEventListener('animationend', finishReveal);

                    /* Draw the dashboard revenue curve only when its panel enters view. */
                    if (entry.target.matches('.bento-chart')) {
                        const line = entry.target.querySelector('.chart-line');
                        const area = entry.target.querySelector('.chart-area');

                        if (line && typeof line.getTotalLength === 'function') {
                            try {
                                const length = line.getTotalLength();
                                line.style.strokeDasharray = String(length);
                                line.style.strokeDashoffset = String(length);
                                line.style.transition = 'stroke-dashoffset 1250ms cubic-bezier(.22,1,.36,1)';
                                requestAnimationFrame(() => requestAnimationFrame(() => {
                                    line.style.strokeDashoffset = '0';
                                }));
                            } catch (error) {
                                /* SVG measurement is optional; the static chart stays readable. */
                            }
                        }

                        if (area) {
                            area.style.opacity = '0';
                            area.style.transition = 'opacity 900ms 220ms cubic-bezier(.2,.8,.2,1)';
                            requestAnimationFrame(() => { area.style.opacity = '1'; });
                        }
                    }

                    observer.unobserve(entry.target);
                }
            }, {
                threshold: 0.045,
                rootMargin: '0px 0px -5% 0px'
            });

            for (const element of targets) revealObserver.observe(element);
        }
    }
}

/* Sidebar desktop: ikut mengubah lebar kolom grid saat rail membuka.
   Dengan begitu area kerja bergeser, bukan tertutup oleh sidebar. */
{
    const sidebar = document.querySelector('.sidebar.sidebar-desktop');
    const shell = sidebar?.closest('.app-shell');
    const desktop = window.matchMedia('(min-width: 1025px)');

    if (sidebar && shell) {
        const syncSidebarLayout = () => {
            const expanded = desktop.matches
                && (sidebar.matches(':hover') || sidebar.contains(document.activeElement));

            shell.classList.toggle('sidebar-expanded', expanded);
        };

        sidebar.addEventListener('pointerenter', syncSidebarLayout);
        sidebar.addEventListener('pointerleave', syncSidebarLayout);
        sidebar.addEventListener('focusin', syncSidebarLayout);
        sidebar.addEventListener('focusout', () => requestAnimationFrame(syncSidebarLayout));
        desktop.addEventListener('change', syncSidebarLayout);

        syncSidebarLayout();
    }
}

/* ============ Sidebar desktop: expanded / collapsed ============ */
{
    const root = document.documentElement;
    const toggle = document.querySelector('[data-sidebar-toggle]');
    const STORAGE_KEY = 'laundryku-sidebar';

    const sync = (collapsed) => {
        root.classList.toggle('is-sidebar-collapsed', collapsed);
        if (!toggle) return;
        const label = collapsed ? 'Perluas sidebar' : 'Ciutkan sidebar';
        toggle.setAttribute('aria-expanded', String(!collapsed));
        toggle.setAttribute('aria-label', label);
        toggle.setAttribute('title', label);
    };

    if (toggle) {
        sync(root.classList.contains('is-sidebar-collapsed'));

        /* Saat ciut, membuka grup submenu melebarkan sidebar sementara
           agar label grup dan itemnya terbaca. */
        const peekOn = () => root.classList.add('is-sidebar-peek');
        const peekOff = () => root.classList.remove('is-sidebar-peek');

        const nav = document.querySelector('.sidebar-nav');
        if (nav) {
            nav.addEventListener('toggle', (e) => {
                if (!e.target.matches('.nav-group')) return;
                if (!root.classList.contains('is-sidebar-collapsed')) return;
                if (e.target.open) peekOn(); else peekOff();
            }, true);
            nav.addEventListener('focusout', (e) => {
                if (!root.classList.contains('is-sidebar-peek')) return;
                if (nav.contains(e.relatedTarget)) return;
                peekOff();
            });
        }

        toggle.addEventListener('click', () => {
            peekOff();
            const collapsed = !root.classList.contains('is-sidebar-collapsed');
            sync(collapsed);
            try {
                localStorage.setItem(STORAGE_KEY, collapsed ? 'collapsed' : 'expanded');
            } catch (error) {
                /* Mode privat: preferensi tidak tersimpan, tetapi UI tetap berfungsi. */
            }
        });
    }
}

const drawer = document.querySelector('#mobile-navigation');
const opener = document.querySelector('[data-nav-open]');
if (drawer && opener && typeof drawer.showModal === 'function') {
    /* Visibilitas tombol diatur CSS (mobile saja). Jangan dipaksa di sini,
       karena hidden=false menimpa display:none dan memunculkan dua hamburger. */
    const close = () => drawer.close();
    opener.addEventListener('click', () => {
        drawer.showModal();
        opener.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
        drawer.querySelector('[data-nav-close]').focus();
    });
    drawer.querySelector('[data-nav-close]').addEventListener('click', close);
    drawer.addEventListener('keydown', event => {
        if (event.key !== 'Tab') return;
        const items = Array.from(drawer.querySelectorAll('a[href], button:not([disabled]), [tabindex="0"]'))
            .filter(item => item.getClientRects().length);
        const first = items[0];
        const last = items.at(-1);
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last?.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first?.focus();
        }
    });
    drawer.addEventListener('click', event => { if (event.target === drawer) close(); });
    drawer.addEventListener('close', () => {
        opener.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
        if (opener.getClientRects().length) opener.focus();
    });
    window.matchMedia('(min-width: 1025px)').addEventListener('change', event => {
        if (event.matches && drawer.open) close();
    });
} else {
    // Keep the native details navigation available if dialog is unsupported.
    document.querySelector('.navigation-fallback')?.classList.add('fallback-required');
}

for (const toggle of document.querySelectorAll('[data-password-toggle]')) {
    const field = document.getElementById(toggle.dataset.passwordToggle);
    if (!field) continue;
    toggle.hidden = false;
    const label = toggle.getAttribute('aria-label');
    toggle.addEventListener('click', () => {
        const reveal = field.type === 'password';
        field.type = reveal ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', String(reveal));
        toggle.setAttribute('aria-label', reveal ? label.replace('Tampilkan', 'Sembunyikan') : label);
    });
}

for (const form of document.querySelectorAll('[data-pending-form]')) {
    form.addEventListener('submit', () => {
        if (!form.checkValidity()) return;
        form.setAttribute('aria-busy', 'true');
        const button = form.querySelector('[data-pending-label]');
        if (!button) return;
        button.dataset.originalLabel = button.querySelector('span').textContent;
        button.querySelector('span').textContent = button.dataset.pendingLabel;
        // Let native form submission collect its fields before disabling the button.
        queueMicrotask(() => { button.disabled = true; });
    });
}
window.addEventListener('pageshow', () => {
    for (const form of document.querySelectorAll('[data-pending-form]')) {
        form.removeAttribute('aria-busy');
        const button = form.querySelector('[data-pending-label]');
        if (button) {
            button.disabled = false;
            if (button.dataset.originalLabel) button.querySelector('span').textContent = button.dataset.originalLabel;
        }
    }
});

// Existing large tables keep their content and gain a labelled keyboard scroll area.
for (const table of document.querySelectorAll('.main table')) {
    const parent = table.parentElement;
    const scroll = parent.classList.contains('table-wrap') || /auto|scroll/.test(getComputedStyle(parent).overflowX)
        ? parent : table.parentNode.insertBefore(document.createElement('div'), table);
    if (scroll !== parent) scroll.appendChild(table);
    scroll.classList.add('table-scroll');
    const update = () => {
        const overflows = scroll.scrollWidth > scroll.clientWidth + 1;
        let hint = scroll.previousElementSibling;
        if (overflows && !scroll.hasAttribute('data-scroll-ready')) {
            hint = document.createElement('p');
            hint.className = 'table-scroll-hint';
            hint.id = `table-scroll-hint-${Array.from(document.querySelectorAll('.table-scroll')).indexOf(scroll)}`;
            hint.textContent = 'Geser tabel ke samping untuk melihat kolom lainnya.';
            scroll.before(hint);
            scroll.dataset.scrollReady = 'true';
            scroll.setAttribute('aria-describedby', hint.id);
        }
        if (overflows) {
            scroll.setAttribute('tabindex', '0');
            scroll.setAttribute('role', 'region');
            scroll.setAttribute('aria-label', table.caption?.textContent.trim() || 'Tabel yang dapat digeser');
        } else {
            scroll.removeAttribute('tabindex');
            scroll.removeAttribute('role');
            scroll.removeAttribute('aria-label');
        }
        if (hint?.classList.contains('table-scroll-hint')) hint.hidden = !overflows;
    };
    new ResizeObserver(update).observe(scroll);
    update();
}

/* Account menu supports pointer hover as well as accessible click and keyboard. */
for (const menu of document.querySelectorAll('[data-profile-menu]')) {
    const trigger = menu.querySelector('summary');
    if (!trigger) continue;
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
    menu.addEventListener('pointerenter', () => {
        if (finePointer.matches) menu.open = true;
    });
    menu.addEventListener('pointerleave', () => {
        if (finePointer.matches) menu.open = false;
    });
    trigger.addEventListener('click', (event) => {
        event.preventDefault();
        if (event.detail === 0 || !finePointer.matches) {
            menu.open = !menu.open;
        } else {
            menu.open = true;
        }
    });
    menu.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            menu.open = false;
            trigger.focus();
        }
    });
    document.addEventListener('pointerdown', event => {
        if (!menu.contains(event.target)) menu.open = false;
    });
    document.addEventListener('focusin', event => {
        if (!menu.contains(event.target)) menu.open = false;
    });
}

/* Contextual location picker: shown only when the owner needs a branch to create records. */
for (const action of document.querySelectorAll('[data-open-branch]')) {
    action.addEventListener('click', () => {
        const profile = document.querySelector('[data-profile-menu]');
        const location = profile?.querySelector('.studio-location-details');
        if (!profile || !location) return;
        profile.open = true;
        location.open = true;
        const returnRoute = location.querySelector('input[name="return_route"]');
        if (returnRoute) returnRoute.value = action.dataset.createRoute || 'orders.create';
        const select = location.querySelector('select[name="active_branch"]');
        if (select) {
            const allOption = select.querySelector('option[value="all"]');
            if (allOption) {
                allOption.value = '';
                allOption.textContent = 'Pilih lokasi kerja';
                allOption.disabled = true;
                allOption.selected = true;
                select.required = true;
            }
            if (select.options.length === 2) select.selectedIndex = 1;
        }
        requestAnimationFrame(() => select?.focus());
    });
}

/* Quick search shortcut, active only outside editable controls. */
const quickSearch = document.querySelector('#studio-global-search') ?? document.querySelector('#order-search');
if (quickSearch) {
    document.addEventListener('keydown', event => {
        if (event.defaultPrevented || event.ctrlKey || event.altKey || event.metaKey) return;
        if (event.key === 'Escape' && document.activeElement === quickSearch) {
            quickSearch.blur();
            return;
        }
        if (event.key !== '/') return;
        const focused = document.activeElement;
        if (focused?.isContentEditable || ['INPUT', 'TEXTAREA', 'SELECT'].includes(focused?.tagName)) return;
        if (!quickSearch.getClientRects().length) return;
        event.preventDefault();
        quickSearch.focus();
    });
}

/* Date and clock are always formatted in the business timezone (WIB), not device timezone. */
for (const clock of document.querySelectorAll('[data-live-clock]')) {
    const dateEl = clock.querySelector('[data-clock-date]');
    const timeEl = clock.querySelector('[data-clock-time]');
    const formatDate = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', day: 'numeric', month: 'long', year: 'numeric' });
    const formatTime = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' });
    const renderClock = () => {
        const now = new Date();
        if (dateEl) dateEl.textContent = formatDate.format(now);
        if (timeEl) timeEl.textContent = formatTime.format(now).replace('.', ':') + ' WIB';
    };
    renderClock();
    const updateInterval = setInterval(renderClock, 30_000);
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) renderClock();
    });
    window.addEventListener('pagehide', () => clearInterval(updateInterval), { once:true });
}

/* Shared business date keeps dashboard and live topbar aligned. */
const businessDateFormatter = new Intl.DateTimeFormat('id-ID', {
    timeZone:'Asia/Jakarta', weekday:'long', day:'numeric', month:'long', year:'numeric'
});
const renderBusinessDates = () => {
    for(const el of document.querySelectorAll('[data-business-date]')) {
        el.textContent = businessDateFormatter.format(new Date());
    }
};
renderBusinessDates();
document.addEventListener('visibilitychange', () => { if (!document.hidden) renderBusinessDates(); });


/* ============ Indikator pindah halaman ============ */
/* Server-side rendering: konten sudah siap, jadi ini hanya isyarat
   bahwa tautan sedang dimuat — bukan menunda tampil konten. */
const navProgress = document.createElement('div');
navProgress.className = 'nav-progress';
navProgress.setAttribute('aria-hidden', 'true');
document.body.appendChild(navProgress);

document.addEventListener('click', event => {
    const link = event.target.closest('a[href]');
    if (!link) return;
    if (link.target === '_blank' || link.hasAttribute('download')) return;
    if (link.host !== location.host || link.pathname === location.pathname) return;
    if (event.metaKey || event.ctrlKey || event.shiftKey) return;
    navProgress.classList.add('is-active');
});

/* Batang progres hilang saat halaman ditinggalkan atau kembali dari cache. */
window.addEventListener('pagehide', () => navProgress.classList.remove('is-active'));
window.addEventListener('pageshow', () => navProgress.classList.remove('is-active'));

/* ============ Skeleton saat menunggu halaman ============ */
/* Hanya untuk navigasi internal. Tidak ada delay buatan;
   skeleton hanya muncul selama browser benar-benar memuat halaman baru. */
document.addEventListener('click', event => {
    const link = event.target.closest('a[href]');
    if (!link || link.target === '_blank' || link.hasAttribute('download')) return;
    if (link.host !== location.host || link.pathname === location.pathname) return;
    if (event.metaKey || event.ctrlKey || event.shiftKey) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    document.body.classList.add('is-loading-page');
});
window.addEventListener('pageshow', () => document.body.classList.remove('is-loading-page'));

/* ============ Tooltip grafik pendapatan ============ */
/* Satu handler delegasi untuk hover, sentuh, dan fokus keyboard. */
{
    const chart = document.querySelector('.bento-area');
    const tip = chart && chart.querySelector('.chart-tip');
    const plot = chart && chart.querySelector('.chart-plot');

    if (chart && tip && plot) {
        const show = (point) => {
            /* Marker is HTML layered over the SVG, so measure the actual marker
               against the plot instead of assuming it has SVG cx/cy attributes. */
            const plotBox = plot.getBoundingClientRect();
            const pointBox = point.getBoundingClientRect();
            const px = pointBox.left + (pointBox.width / 2) - plotBox.left;
            const py = pointBox.top + (pointBox.height / 2) - plotBox.top;

            tip.textContent = point.dataset.tip || '';
            tip.hidden = false;

            const tipWidth = tip.offsetWidth;
            const tipHeight = tip.offsetHeight;
            const minCenter = tipWidth / 2 + 8;
            const maxCenter = Math.max(minCenter, plotBox.width - tipWidth / 2 - 8);
            const left = Math.min(Math.max(px, minCenter), maxCenter);
            const placement = py > tipHeight + 24 ? 'above' : 'below';

            tip.dataset.placement = placement;
            tip.style.left = left + 'px';
            tip.style.top = (placement === 'above' ? Math.max(tipHeight + 10, py - 14) : py + 16) + 'px';
        };

        const hide = () => { tip.hidden = true; };

        chart.addEventListener('click', (e) => {
            /* Titik adalah <a href="#">; jangan lompat ke atas halaman. */
            const p = e.target.closest('.chart-point');
            if (p) { e.preventDefault(); show(p); }
        });
        chart.addEventListener('pointerover', (e) => {
            const p = e.target.closest('.chart-point');
            if (p) show(p);
        });
        chart.addEventListener('pointerout', (e) => {
            if (e.target.closest('.chart-point')) hide();
        });
        /* Sentuh: ketuk titik untuk menampilkan, ketuk area lain untuk menutup. */
        chart.addEventListener('pointerdown', (e) => {
            const p = e.target.closest('.chart-point');
            if (p) { show(p); return; }
            hide();
        });
        /* Fokus/listener dipasang di chart, bukan di <svg>: elemen <g>
           menerima fokus tetapi event tidak selalu naik lewat svg. */
        chart.addEventListener('focusin', (e) => {
            const p = e.target.closest('.chart-point');
            if (p) show(p);
        });
        chart.addEventListener('focusout', (e) => {
            if (e.target.closest('.chart-point')) hide();
        });
        chart.addEventListener('keydown', (e) => {
            const p = e.target.closest('.chart-point');
            if (!p) return;
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); show(p); }
            if (e.key === 'Escape') hide();
        });
    }
}
