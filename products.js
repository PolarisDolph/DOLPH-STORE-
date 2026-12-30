// DOLPH storefront interactions: product quantities, favorites and cart count.
const cartCount = document.querySelector('.cart-count');
let cartQuantity = 0;

document.querySelectorAll('.product-card').forEach((card) => {
  const quantityDisplay = card.querySelector('.quantity-value');
  const decreaseButton = card.querySelector('.decrease');
  const increaseButton = card.querySelector('.increase');
  const addButton = card.querySelector('.add-to-cart');
  const favoriteButton = card.querySelector('.favorite-btn');
  let selectedQuantity = 1;

  decreaseButton.addEventListener('click', () => {
    selectedQuantity = Math.max(1, selectedQuantity - 1);
    quantityDisplay.textContent = selectedQuantity;
  });
  increaseButton.addEventListener('click', () => {
    selectedQuantity += 1;
    quantityDisplay.textContent = selectedQuantity;
  });
  addButton.addEventListener('click', async () => {
  if (addButton.disabled) return;

  addButton.disabled = true;

  try {
    const response = await fetch('api/cart.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({
        action: 'add',
        product_id: Number(card.dataset.product),
        quantity: selectedQuantity
      })
    });

    const result = await response.json();

    if (response.status === 401) {
      window.location.href = 'login.html';
      return;
    }

    if (!response.ok) {
      throw new Error(result.error || 'Could not add product');
    }

    const cartResponse = await fetch('api/cart.php', {
      credentials: 'same-origin'
    });
    const cartItems = await cartResponse.json();

    cartCount.textContent = cartItems.reduce(
      (total, item) => total + Number(item.quantity), 0
    );

    addButton.textContent = `Added ${selectedQuantity}`;
    addButton.classList.add('added');

    window.setTimeout(() => {
      addButton.textContent = 'Add to cart';
      addButton.classList.remove('added');
    }, 1000);

  } catch (error) {
    alert(error.message);
  } finally {
    addButton.disabled = false;
  }
});
  favoriteButton.addEventListener('click', () => {
    const active = favoriteButton.classList.toggle('is-favorite');
    favoriteButton.textContent = active ? '♥' : '♡';
    favoriteButton.setAttribute('aria-pressed', String(active));
  });
});
// Open the MacBook Air M4 detail page when its card surface is selected.
const macbookCard = document.querySelector('.product-card[data-product="1"]');
if (macbookCard) {
  macbookCard.addEventListener('click', (event) => {
    if (event.target.closest('button, a')) return;
    window.location.href = 'product-detail.html';
  });
}
