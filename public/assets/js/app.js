(function () {
    'use strict';

    const body = document.body;
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    function closeMobileSidebar() {
        sidebar?.classList.remove('open');
        overlay?.classList.remove('open');
    }

    document.getElementById('menuButton')?.addEventListener('click', () => {
        sidebar?.classList.toggle('open');
        overlay?.classList.toggle('open');
    });
    overlay?.addEventListener('click', closeMobileSidebar);

    const collapseButton = document.getElementById('sidebarCollapse');
    if (localStorage.getItem('sms-sidebar-collapsed') === 'true') {
        body.classList.add('sidebar-collapsed');
    }
    collapseButton?.addEventListener('click', () => {
        body.classList.toggle('sidebar-collapsed');
        localStorage.setItem('sms-sidebar-collapsed', body.classList.contains('sidebar-collapsed') ? 'true' : 'false');
    });

    document.querySelectorAll('.dropdown-toggle').forEach((toggle) => {
        toggle.addEventListener('click', (event) => {
            event.stopPropagation();
            const dropdown = toggle.closest('.dropdown');
            document.querySelectorAll('.dropdown.open').forEach((item) => {
                if (item !== dropdown) item.classList.remove('open');
            });
            dropdown?.classList.toggle('open');
            toggle.setAttribute('aria-expanded', dropdown?.classList.contains('open') ? 'true' : 'false');
        });
    });
    document.addEventListener('click', (event) => {
        document.querySelectorAll('.dropdown.open').forEach((item) => item.classList.remove('open'));
        document.querySelectorAll('details.action-menu[open]').forEach((item) => {
            if (!item.contains(event.target)) item.removeAttribute('open');
        });
    });

    document.querySelectorAll('[data-modal-target]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const modal = document.getElementById(trigger.dataset.modalTarget);
            if (!modal) return;
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            body.style.overflow = 'hidden';
            modal.querySelector('input,select,button')?.focus();
        });
    });
    document.querySelectorAll('[data-modal-close]').forEach((close) => {
        close.addEventListener('click', () => {
            const modal = close.closest('.modal');
            modal?.classList.remove('open');
            modal?.setAttribute('aria-hidden', 'true');
            body.style.overflow = '';
        });
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            document.querySelectorAll('.modal.open').forEach((modal) => {
                modal.classList.remove('open');
                modal.setAttribute('aria-hidden', 'true');
            });
            body.style.overflow = '';
            closeMobileSidebar();
            document.querySelectorAll('details.action-menu[open]').forEach((item) => item.removeAttribute('open'));
        }
        if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            document.querySelector('.global-search input')?.focus();
        }
    });

    document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const input = toggle.closest('.input-wrap')?.querySelector('[data-password-input]');
            if (!input) return;
            const visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            toggle.setAttribute('aria-label', visible ? 'Show password' : 'Hide password');
        });
    });

    document.querySelectorAll('form[data-loading-form], form[data-loading]').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('button[type="submit"]');
            if (!button) return;
            button.disabled = true;
            button.classList.add('loading');
            const label = button.querySelector('span');
            if (label) label.textContent = 'Please wait...';
        });
    });

    document.querySelectorAll('[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });

    document.querySelectorAll('[data-toast]').forEach((toast) => {
        window.setTimeout(() => {
            toast.classList.add('hide');
            window.setTimeout(() => toast.remove(), 220);
        }, 4200);
    });

    document.querySelectorAll('table[data-sortable] th[data-sort]').forEach((header) => {
        header.setAttribute('tabindex', '0');
        header.style.cursor = 'pointer';
        const sort = () => {
            const table = header.closest('table');
            const rows = Array.from(table?.querySelectorAll('tbody tr') ?? []);
            const index = Array.from(header.parentElement.children).indexOf(header);
            const ascending = header.dataset.direction !== 'asc';
            rows.sort((a, b) => {
                const aText = a.children[index]?.textContent.trim() ?? '';
                const bText = b.children[index]?.textContent.trim() ?? '';
                return aText.localeCompare(bText, undefined, { numeric: true }) * (ascending ? 1 : -1);
            });
            rows.forEach((row) => table.querySelector('tbody').appendChild(row));
            table.querySelectorAll('th[data-sort]').forEach((item) => item.dataset.direction = '');
            header.dataset.direction = ascending ? 'asc' : 'desc';
        };
        header.addEventListener('click', sort);
        header.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                sort();
            }
        });
    });

    function parseData(canvas, attribute) {
        try {
            return JSON.parse(canvas.dataset[attribute] || '[]');
        } catch {
            return [];
        }
    }

    function fitCanvas(canvas) {
        const rect = canvas.getBoundingClientRect();
        const ratio = window.devicePixelRatio || 1;
        canvas.width = Math.max(1, rect.width * ratio);
        canvas.height = Math.max(1, rect.height * ratio);
        const context = canvas.getContext('2d');
        context.setTransform(ratio, 0, 0, ratio, 0, 0);
        return { context, width: rect.width, height: rect.height };
    }

    function drawLine(canvas) {
        const { context, width, height } = fitCanvas(canvas);
        const labels = parseData(canvas, 'labels');
        const values = parseData(canvas, 'values');
        if (!values.length) return;
        const pad = { top: 22, right: 18, bottom: 34, left: 42 };
        const plotWidth = width - pad.left - pad.right;
        const plotHeight = height - pad.top - pad.bottom;
        const max = Math.max(...values, 1);
        context.clearRect(0, 0, width, height);
        context.font = '10px system-ui';
        context.fillStyle = '#7A8798';
        context.strokeStyle = '#E4EAF2';
        context.lineWidth = 1;
        for (let i = 0; i <= 4; i++) {
            const y = pad.top + (plotHeight / 4) * i;
            context.beginPath();
            context.moveTo(pad.left, y);
            context.lineTo(width - pad.right, y);
            context.stroke();
            context.fillText(String(Math.round(max - (max / 4) * i)), 8, y + 3);
        }
        const points = values.map((value, index) => ({
            x: pad.left + (plotWidth / Math.max(1, values.length - 1)) * index,
            y: pad.top + plotHeight - (value / max) * plotHeight,
        }));
        const gradient = context.createLinearGradient(0, pad.top, 0, height - pad.bottom);
        gradient.addColorStop(0, 'rgba(49,94,170,.24)');
        gradient.addColorStop(1, 'rgba(49,94,170,0)');
        context.beginPath();
        context.moveTo(points[0].x, height - pad.bottom);
        points.forEach((point) => context.lineTo(point.x, point.y));
        context.lineTo(points[points.length - 1].x, height - pad.bottom);
        context.closePath();
        context.fillStyle = gradient;
        context.fill();
        context.beginPath();
        points.forEach((point, index) => index ? context.lineTo(point.x, point.y) : context.moveTo(point.x, point.y));
        context.strokeStyle = '#315EAA';
        context.lineWidth = 2.5;
        context.stroke();
        points.forEach((point) => {
            context.beginPath();
            context.arc(point.x, point.y, 3.5, 0, Math.PI * 2);
            context.fillStyle = '#fff';
            context.fill();
            context.strokeStyle = '#315EAA';
            context.lineWidth = 2;
            context.stroke();
        });
        labels.forEach((label, index) => {
            if (labels.length > 8 && index % 2 !== 0) return;
            context.textAlign = 'center';
            context.fillText(label, points[index].x, height - 12);
        });
    }

    function drawDoughnut(canvas) {
        const { context, width, height } = fitCanvas(canvas);
        const values = parseData(canvas, 'values').map(Number);
        const total = values.reduce((sum, value) => sum + value, 0);
        context.clearRect(0, 0, width, height);
        if (total === 0) {
            context.fillStyle = '#7A8798';
            context.font = '12px system-ui';
            context.textAlign = 'center';
            context.fillText('No student distribution data', width / 2, height / 2);
            return;
        }
        const colors = ['#315EAA','#20B8C9','#20A779','#F0A43A','#7A8798','#142B4A'];
        const centerX = width / 2;
        const centerY = height / 2;
        const radius = Math.min(width, height) * .31;
        let angle = -Math.PI / 2;
        values.forEach((value, index) => {
            const slice = (value / total) * Math.PI * 2;
            context.beginPath();
            context.arc(centerX, centerY, radius, angle, angle + slice);
            context.lineWidth = Math.max(18, radius * .28);
            context.strokeStyle = colors[index % colors.length];
            context.stroke();
            angle += slice;
        });
        context.fillStyle = '#263449';
        context.font = '700 24px system-ui';
        context.textAlign = 'center';
        context.fillText(String(total), centerX, centerY + 2);
        context.fillStyle = '#7A8798';
        context.font = '10px system-ui';
        context.fillText('STUDENTS', centerX, centerY + 19);
    }

    function drawCharts() {
        document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
            if (canvas.dataset.chart === 'line') drawLine(canvas);
            if (canvas.dataset.chart === 'doughnut') drawDoughnut(canvas);
        });
    }
    drawCharts();
    let resizeTimer;
    window.addEventListener('resize', () => {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(drawCharts, 120);
    });
})();
