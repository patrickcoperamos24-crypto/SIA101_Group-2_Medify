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

Alpine.start();

// Reveal elements with the data-reveal attribute as they scroll into view
document.addEventListener('DOMContentLoaded', () => {
    const items = document.querySelectorAll('[data-reveal]');
    if (!('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    items.forEach((el) => observer.observe(el));
});