import './bootstrap';

const products = [
    { id: 'butter-croissant', name: 'Butter croissant', category: 'Pastries', price: 140, emoji: '🥐', description: 'Flaky, golden, all-butter layers.', color: '#efe6d4', tag: 'BAKED TODAY' },
    { id: 'cinnamon-roll', name: 'Cinnamon roll', category: 'Pastries', price: 160, emoji: '🥮', description: 'Soft swirls with a sweet glaze.', color: '#f0e2d4', tag: 'A LITTLE SWEET' },
    { id: 'margherita-pizza', name: 'Garden margherita', category: 'Pizza', price: 420, emoji: '🍕', description: 'Tomato, basil & stretchy mozzarella.', color: '#e5ebd9', tag: 'OVEN FRESH' },
    { id: 'pepperoni-pizza', name: 'Pepperoni pizza', category: 'Pizza', price: 520, emoji: '🍕', description: 'A classic with a little extra kick.', color: '#f1e2d5', tag: 'A CROWD FAVORITE' },
    { id: 'classic-burger', name: 'The classic burger', category: 'Burgers', price: 380, emoji: '🍔', description: 'Juicy, melty & stacked just right.', color: '#ece5d1', tag: 'HOUSE FAVORITE' },
    { id: 'chicken-burger', name: 'Crispy chicken burger', category: 'Burgers', price: 340, emoji: '🍔', description: 'Crunchy chicken, cool house slaw.', color: '#e7ebd9', tag: 'MADE TO ORDER' },
    { id: 'strawberry-latte', name: 'Strawberry latte', category: 'Drinks', price: 220, emoji: '🍓', description: 'A creamy, berry-sweet little treat.', color: '#f0e1e2', tag: 'SIP SOMETHING NICE' },
    { id: 'iced-matcha', name: 'Iced matcha', category: 'Drinks', price: 250, emoji: '🍵', description: 'Bright matcha, poured over ice.', color: '#e1e9d8', tag: 'SLOW DOWN & SIP' },
];

const cart = new Map();
const productGrid = document.querySelector('#product-grid');
const orderItems = document.querySelector('#order-items');
const searchInput = document.querySelector('#menu-search');
const noResults = document.querySelector('#no-results');
const taka = new Intl.NumberFormat('en-BD', { maximumFractionDigits: 0 });
let activeCategory = 'All';

function formatPrice(amount) {
    return `৳${taka.format(amount)}`;
}

function renderProducts() {
    const searchTerm = searchInput.value.trim().toLowerCase();
    const visibleProducts = products.filter((product) => {
        const matchesCategory = activeCategory === 'All' || product.category === activeCategory;
        const matchesSearch = `${product.name} ${product.category} ${product.description}`.toLowerCase().includes(searchTerm);
        return matchesCategory && matchesSearch;
    });

    productGrid.innerHTML = visibleProducts.map((product) => {
        const quantity = cart.get(product.id) || 0;

        return `
            <article class="product-card">
                <div class="product-visual" style="background-color: ${product.color}">
                    <span class="product-tag">${product.tag}</span>
                    <span class="product-emoji" aria-hidden="true">${product.emoji}</span>
                </div>
                <div class="product-info">
                    <div class="product-title-row">
                        <h3 class="product-title">${product.name}</h3>
                        <span class="product-price">${formatPrice(product.price)}</span>
                    </div>
                    <p class="product-description">${product.description}</p>
                    <button class="add-button" type="button" data-add="${product.id}" aria-label="Add ${product.name} to your order">
                        <span aria-hidden="true">+</span> ${quantity ? `Add another · ${quantity} in bag` : 'Add to order'}
                    </button>
                </div>
            </article>
        `;
    }).join('');

    noResults.hidden = visibleProducts.length > 0;
}

function renderCart() {
    const entries = products.filter((product) => cart.has(product.id));
    const itemCount = entries.reduce((sum, product) => sum + cart.get(product.id), 0);
    const total = entries.reduce((sum, product) => sum + product.price * cart.get(product.id), 0);

    document.querySelector('#header-cart-count').textContent = itemCount;
    document.querySelector('#order-count').textContent = `(${itemCount})`;
    document.querySelector('#subtotal').textContent = formatPrice(total);
    document.querySelector('#total').textContent = formatPrice(total);
    document.querySelector('#snapshot-button').disabled = itemCount === 0;

    if (entries.length === 0) {
        orderItems.innerHTML = `
            <div class="empty-order">
                <span class="empty-order-icon" aria-hidden="true">🧺</span>
                <p>Your bag is taking a little nap.</p>
                <span>Add something delicious to wake it up.</span>
            </div>
        `;
        return;
    }

    orderItems.innerHTML = entries.map((product) => {
        const quantity = cart.get(product.id);

        return `
            <div class="order-line">
                <span class="order-line-icon" aria-hidden="true">${product.emoji}</span>
                <div>
                    <p class="order-line-name">${product.name}</p>
                    <p class="order-line-price">${formatPrice(product.price)} each</p>
                </div>
                <div class="quantity-control" aria-label="${product.name} quantity">
                    <button class="quantity-button" type="button" data-change="${product.id}" data-delta="-1" aria-label="Remove one ${product.name}">−</button>
                    <span class="quantity-number">${quantity}</span>
                    <button class="quantity-button" type="button" data-change="${product.id}" data-delta="1" aria-label="Add one ${product.name}">+</button>
                </div>
            </div>
        `;
    }).join('');
}

function updateCart(productId, delta) {
    const nextQuantity = (cart.get(productId) || 0) + delta;

    if (nextQuantity > 0) {
        cart.set(productId, nextQuantity);
    } else {
        cart.delete(productId);
    }

    renderCart();
    renderProducts();
}

function saveOrderSnapshot() {
    const entries = products.filter((product) => cart.has(product.id));
    const itemCount = entries.reduce((sum, product) => sum + cart.get(product.id), 0);
    const total = entries.reduce((sum, product) => sum + product.price * cart.get(product.id), 0);
    const rowHeight = 75;
    const canvas = document.createElement('canvas');

    canvas.width = 1000;
    canvas.height = 490 + entries.length * rowHeight;

    const context = canvas.getContext('2d');
    context.fillStyle = '#f7f5ef';
    context.fillRect(0, 0, canvas.width, canvas.height);
    context.fillStyle = '#fffefa';
    context.fillRect(55, 45, 890, canvas.height - 90);

    context.fillStyle = '#355a45';
    context.beginPath();
    context.arc(118, 128, 31, 0, Math.PI * 2);
    context.fill();
    context.fillStyle = '#ffffff';
    context.font = 'bold 38px Georgia';
    context.fillText('c.', 101, 141);
    context.fillStyle = '#25251f';
    context.font = 'bold 35px Georgia';
    context.fillText('crumb & co.', 170, 127);
    context.fillStyle = '#89877f';
    context.font = '17px Arial';
    context.fillText('YOUR LITTLE BAKERY ORDER', 170, 158);

    context.strokeStyle = '#e9e6dd';
    context.beginPath();
    context.moveTo(100, 198);
    context.lineTo(900, 198);
    context.stroke();

    context.fillStyle = '#25251f';
    context.font = 'bold 25px Georgia';
    context.fillText('Freshly picked for you', 100, 246);
    context.fillStyle = '#89877f';
    context.font = '16px Arial';
    context.fillText(new Date().toLocaleString(), 100, 276);

    entries.forEach((product, index) => {
        const y = 337 + index * rowHeight;
        const quantity = cart.get(product.id);

        context.font = '31px Arial';
        context.fillText(product.emoji, 105, y);
        context.fillStyle = '#25251f';
        context.font = 'bold 20px Arial';
        context.fillText(product.name, 165, y - 4);
        context.fillStyle = '#89877f';
        context.font = '16px Arial';
        context.fillText(`${quantity} × ${formatPrice(product.price)}`, 165, y + 22);
        context.fillStyle = '#355a45';
        context.font = 'bold 20px Arial';
        context.textAlign = 'right';
        context.fillText(formatPrice(product.price * quantity), 895, y - 4);
        context.textAlign = 'left';
        context.strokeStyle = '#eeece5';
        context.beginPath();
        context.moveTo(100, y + 40);
        context.lineTo(900, y + 40);
        context.stroke();
    });

    const totalY = 350 + entries.length * rowHeight;
    context.fillStyle = '#89877f';
    context.font = '18px Arial';
    context.fillText(`Subtotal · ${itemCount} ${itemCount === 1 ? 'item' : 'items'}`, 105, totalY);
    context.fillStyle = '#25251f';
    context.font = 'bold 24px Arial';
    context.fillText('Total', 105, totalY + 47);
    context.fillStyle = '#355a45';
    context.font = 'bold 30px Arial';
    context.textAlign = 'right';
    context.fillText(formatPrice(total), 895, totalY + 47);
    context.textAlign = 'left';
    context.fillStyle = '#89877f';
    context.font = '16px Arial';
    context.fillText('Made with a little extra love. ♡', 105, totalY + 91);

    const download = document.createElement('a');
    download.download = `crumb-and-co-order-${new Date().toISOString().slice(0, 10)}.png`;
    download.href = canvas.toDataURL('image/png');
    download.click();
    document.querySelector('#snapshot-hint').textContent = 'Your order snapshot has been saved as a PNG.';
}

document.querySelectorAll('.category-button').forEach((button) => {
    button.addEventListener('click', () => {
        activeCategory = button.dataset.category;
        document.querySelectorAll('.category-button').forEach((categoryButton) => {
            const isActive = categoryButton === button;
            categoryButton.classList.toggle('active', isActive);
            categoryButton.setAttribute('aria-pressed', String(isActive));
        });
        renderProducts();
    });
});

searchInput.addEventListener('input', renderProducts);

productGrid.addEventListener('click', (event) => {
    const button = event.target.closest('[data-add]');

    if (button) {
        updateCart(button.dataset.add, 1);
    }
});

orderItems.addEventListener('click', (event) => {
    const button = event.target.closest('[data-change]');

    if (button) {
        updateCart(button.dataset.change, Number(button.dataset.delta));
    }
});

document.querySelector('#snapshot-button').addEventListener('click', saveOrderSnapshot);

renderProducts();
renderCart();
