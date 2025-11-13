/* cart.js - simple in-memory cart for demo */
const Cart = {
  items: JSON.parse(localStorage.getItem('gb_cart') || '[]'),
  add(item) { this.items.push(item); this.save(); showToast('Added to cart','success'); },
  remove(index) { this.items.splice(index,1); this.save(); },
  clear() { this.items = []; this.save(); },
  save() { localStorage.setItem('gb_cart', JSON.stringify(this.items)); },
  get total() { return this.items.reduce((s,i) => s + (i.price||0), 0); }
};
