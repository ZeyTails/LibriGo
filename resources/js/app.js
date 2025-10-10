import './bootstrap';

import Alpine from 'alpinejs';

window.multiSelect = ({ allOptions = [], name = '', old = [] }) => ({
    name,
    all: Array.isArray(allOptions) ? allOptions : [],
    selected: Array.isArray(old) ? old : [],
    query: '',
    filtered: [],
    isOpen: false,
    init() {
    this.filtered = this.all.filter(o => !this.selected.includes(o));
},
filter() {
    const q = this.query.toLowerCase();
    this.filtered = this.all
    .filter(o => o.toLowerCase().includes(q))
    .filter(o => !this.selected.includes(o));
    this.isOpen = true;
},
add(opt) {
    if (!this.selected.includes(opt)) this.selected.push(opt);
    this.query = '';
    this.filtered = this.all.filter(o => !this.selected.includes(o));
    this.isOpen = false;
},
remove(i) {
    this.selected.splice(i, 1);
    this.filter();
}
})

Alpine.start()