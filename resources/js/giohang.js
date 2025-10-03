document.addEventListener("DOMContentLoaded", () => {
    const cartItems = document.getElementById("cartItems");
    const emptyCart = document.getElementById("emptyCart");
    const totalAmount = document.getElementById("totalAmount");

    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    function renderCart() {
        cartItems.innerHTML = "";
        if (cart.length === 0) {
            emptyCart.style.display = "block";
            totalAmount.textContent = "0 VNĐ";
            return;
        }

        emptyCart.style.display = "none";

        let total = 0;
        cart.forEach((item, index) => {
            total += item.price * item.quantity;
            cartItems.innerHTML += `
                <div class="cart-item">
                    <p><strong>${item.name}</strong></p>
                    <p>Giá: ${item.price} VNĐ</p>
                    <p>Số lượng: ${item.quantity}</p>
                    <button onclick="removeFromCart(${index})">Xóa</button>
                </div>
                <hr>
            `;
        });

        totalAmount.textContent = total.toLocaleString() + " VNĐ";
    }

    renderCart();

    // Hàm xóa sản phẩm
    window.removeFromCart = function (index) {
        cart.splice(index, 1);
        localStorage.setItem("cart", JSON.stringify(cart));
        renderCart();
    };
});
