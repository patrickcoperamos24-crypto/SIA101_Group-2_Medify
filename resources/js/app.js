import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

const pad = (n) => String(n).padStart(2, '0');
const iso = (y, m, d) => `${y}-${pad(m + 1)}-${pad(d)}`;

// Month calendar that marks the patient's appointment dates
Alpine.data('calendar', (events = []) => ({
    events,
    month: new Date().getMonth(),
    year: new Date().getFullYear(),
    selected: null,
    names: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],

    get title() {
        return `${this.names[this.month]} ${this.year}`;
    },
    get cells() {
        const offset = (new Date(this.year, this.month, 1).getDay() + 6) % 7; // Monday first
        const days = new Date(this.year, this.month + 1, 0).getDate();
        const cells = Array(offset).fill(null);
        for (let d = 1; d <= days; d++) {
            const key = iso(this.year, this.month, d);
            cells.push({ day: d, iso: key, events: this.events.filter((e) => e.date === key) });
        }
        return cells;
    },
    get selectedEvents() {
        return this.selected ? this.events.filter((e) => e.date === this.selected) : [];
    },
    isToday(key) {
        const t = new Date();
        return key === iso(t.getFullYear(), t.getMonth(), t.getDate());
    },
    prev() {
        this.selected = null;
        if (this.month === 0) { this.month = 11; this.year--; } else { this.month--; }
    },
    next() {
        this.selected = null;
        if (this.month === 11) { this.month = 0; this.year++; } else { this.month++; }
    },
}));

// Guided appointment booking: doctor -> date -> time -> service, with a live summary.
// Purely presentational: it fills the same form fields the controller already validates.
Alpine.data('booking', (cfg) => ({
    editing: cfg.editing,
    hasSlots: cfg.hasSlots,
    doctor: String(cfg.doctor || ''),
    date: cfg.date || '',
    time: cfg.time || '',
    service: String(cfg.service || ''),
    doctors: cfg.doctors || {},
    services: cfg.services || {},
    times: cfg.times || {},
    workdays: cfg.workdays || {},
    month: new Date().getMonth(),
    year: new Date().getFullYear(),
    names: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],

    init() {
        if (this.date) {
            const [y, m] = this.date.split('-').map(Number);
            if (y && m) { this.year = y; this.month = m - 1; }
        }
    },
    get title() { return `${this.names[this.month]} ${this.year}`; },
    get cells() {
        const offset = (new Date(this.year, this.month, 1).getDay() + 6) % 7;
        const days = new Date(this.year, this.month + 1, 0).getDate();
        const today = iso(new Date().getFullYear(), new Date().getMonth(), new Date().getDate());
        const cells = Array(offset).fill(null);
        for (let d = 1; d <= days; d++) {
            const key = iso(this.year, this.month, d);
            const weekday = new Date(this.year, this.month, d).toLocaleDateString('en-US', { weekday: 'long' });
            cells.push({ day: d, iso: key, past: key < today, today: key === today, weekday });
        }
        return cells;
    },
    get canPrev() {
        const n = new Date();
        return this.year > n.getFullYear() || (this.year === n.getFullYear() && this.month > n.getMonth());
    },
    prev() { if (!this.canPrev) return; if (this.month === 0) { this.month = 11; this.year--; } else { this.month--; } },
    next() { if (this.month === 11) { this.month = 0; this.year++; } else { this.month++; } },
    pick(cell) {
        if (!cell || cell.past) return;
        if (this.date !== cell.iso) this.time = '';
        this.date = cell.iso;
    },
    worksOn(cell) {
        const list = this.workdays[this.doctor];
        return !Array.isArray(list) || list.includes(cell.weekday);
    },
    get doctorInfo() { return this.doctors[this.doctor] || null; },
    get serviceInfo() { return this.services[this.service] || null; },
    get dateLabel() {
        if (!this.date) return '';
        const [y, m, d] = this.date.split('-').map(Number);
        return new Date(y, m - 1, d).toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });
    },
    get timeLabel() { return this.time ? (this.times[this.time] || this.time) : ''; },
    get canCheck() { return !!(this.doctor && this.date); },
    get canBook() { return !!(this.hasSlots && this.time && this.service); },
    get steps() {
        const done = [!!this.doctor, !!this.date, !!this.time, !!this.service];
        const current = done.indexOf(false);
        return ['Doctor', 'Date', 'Time', 'Service'].map((label, i) => ({ label, done: done[i], current: i === (current === -1 ? 3 : current) }));
    },
}));

// Horizontal snap carousel with arrows and gentle auto-advance
Alpine.data('carousel', () => ({
    timer: null,

    init() {
        this.play();
    },
    play() {
        this.stop();
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        this.timer = setInterval(() => this.next(), 4500);
    },
    stop() {
        clearInterval(this.timer);
    },
    step() {
        const first = this.$refs.track.firstElementChild;
        return first ? first.offsetWidth + 20 : 300;
    },
    next() {
        const t = this.$refs.track;
        if (t.scrollLeft + t.clientWidth >= t.scrollWidth - 4) {
            t.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
            t.scrollBy({ left: this.step(), behavior: 'smooth' });
        }
    },
    prev() {
        this.$refs.track.scrollBy({ left: -this.step(), behavior: 'smooth' });
    },
}));

// Styled confirmation modal.
// Existing buttons/forms keep their inline `confirm('...')` handlers (so they still work
// without JavaScript); here we intercept them in the capture phase, show a modal, and on
// acceptance replay the original action with confirm() temporarily answering "yes".
Alpine.store('confirm', {
    open: false,
    message: '',
    callback: null,
    ask(message, callback) {
        this.message = message;
        this.callback = callback;
        this.open = true;
    },
    accept() {
        const cb = this.callback;
        this.close();
        if (cb) cb();
    },
    close() {
        this.open = false;
        this.callback = null;
    },
});

const nativeConfirm = window.confirm.bind(window);
let bypassConfirm = false;
window.confirm = (message) => (bypassConfirm ? true : nativeConfirm(message));

const replay = (fn) => {
    bypassConfirm = true;
    try {
        fn();
    } finally {
        bypassConfirm = false;
    }
};
const confirmText = (code) => {
    const m = /confirm\(\s*(['"])(.*?)\1\s*\)/.exec(code || '');
    return m ? m[2] : null;
};

document.addEventListener('click', (e) => {
    if (bypassConfirm) return;
    const el = e.target.closest('[onclick*="confirm("]');
    const message = el && confirmText(el.getAttribute('onclick'));
    if (!message) return;
    e.preventDefault();
    e.stopImmediatePropagation();
    Alpine.store('confirm').ask(message, () => replay(() => el.click()));
}, true);

document.addEventListener('submit', (e) => {
    if (bypassConfirm) return;
    const form = e.target;
    const message = form.getAttribute && confirmText(form.getAttribute('onsubmit'));
    if (!message) return;
    e.preventDefault();
    e.stopImmediatePropagation();
    const submitter = e.submitter;
    Alpine.store('confirm').ask(message, () => replay(() => form.requestSubmit(submitter || undefined)));
}, true);

Alpine.start();