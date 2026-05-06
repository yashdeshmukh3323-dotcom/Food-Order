let cart = JSON.parse(localStorage.getItem('cart')) || [];

function loadMenu() {
    fetch("get_food.php")
    .then(res => res.json())
    .then(data => {
        let html = "";
        data.forEach(item => {
            html += `
                <div class="card">
                    <h3>${item.name}</h3>
                    <p>₹${item.price}</p>
                    <input type="number" id="qty-${item.id}" min="1" value="1" style="width: 60px; margin: 10px;">
                    <button class="btn" onclick='addToCart(${JSON.stringify(item)})'>
                        Add to Cart
                    </button>
                </div>
            `;
        });
        document.getElementById("menu").innerHTML = html;
    });
}

function addToCart(item) {
    const qty = parseInt(document.getElementById(`qty-${item.id}`).value);
    const existing = cart.find(c => c.id == item.id);
    if (existing) {
        existing.quantity += qty;
    } else {
        item.quantity = qty;
        cart.push(item);
    }
    localStorage.setItem('cart', JSON.stringify(cart));
    alert("Added to cart");
}

function showCart() {
    let html = "";
    let total = 0;
    cart.forEach((item, index) => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        html += `
            <div class="cart-item">
                <span>${item.name} - ₹${item.price} x ${item.quantity} = ₹${itemTotal}</span>
                <button class="btn" onclick="removeFromCart(${index})">Remove</button>
            </div>
        `;
    });
    html += `<h3>Total: ₹${total}</h3>`;
    document.getElementById("cart").innerHTML = html;
}

function removeFromCart(index) {
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    showCart();
}

function placeOrder() {
    if (cart.length === 0) {
        alert("Cart is empty");
        return;
    }
    fetch('place_order.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(cart)
    }).then(res => res.text()).then(data => {
        alert(data);
        if (data.includes("success")) {
            cart = [];
            localStorage.setItem('cart', JSON.stringify(cart));
            showCart();
        }
    });
}