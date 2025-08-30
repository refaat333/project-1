
// Basic interactivity and client-side cart count
document.addEventListener('DOMContentLoaded', () => {
  const count = document.querySelector('[data-cart-count]');
  try {
    fetch('api/cart_count.php').then(r=>r.json()).then(d=>{
      if (count) count.textContent = d.count ?? 0;
    });
  } catch (e) {}
  const q = document.querySelector('#q');
  if (q) { q.addEventListener('input', () => q.form.submit()); }
});
