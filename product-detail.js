const quantityText = document.getElementById('quantity');
const cartCountText = document.getElementById('cart-count');
const toast = document.getElementById('toast');
let quantity = 1;
let cartCount = 0;

document.getElementById('minus').addEventListener('click', () => {
  quantity = Math.max(1, quantity - 1);
  quantityText.textContent = quantity;
});

document.getElementById('plus').addEventListener('click', () => {
  quantity += 1;
  quantityText.textContent = quantity;
});

document.getElementById('add-cart').addEventListener('click', () => {
  cartCount += quantity;
  cartCountText.textContent = cartCount;
  toast.textContent = `${quantity} MacBook Air M4 added to your cart`;
  toast.classList.add('show');
  window.setTimeout(() => toast.classList.remove('show'), 2200);
});
