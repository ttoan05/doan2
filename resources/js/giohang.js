// ======= GIOHANG.JS (sửa) =======
/**
 * Giữ dữ liệu cart trong localStorage với key "cart"
 * Mọi item phải có: id (số), name, price (số), image, quantity
 */

document.addEventListener("DOMContentLoaded", () => {
    const cartItems = document.getElementById("cartItems");
    const emptyCart = document.getElementById("emptyCart");
    const totalAmount = document.getElementById("totalAmount");
    const checkoutButton = document.getElementById("checkoutBtn");

    let cart = loadCart();

    function updateCartCount() {
        const countElement = document.getElementById("cartCount");
        if (countElement) {
            const totalItems = cart.reduce(
                (sum, item) => sum + (item.quantity || 0),
                0
            );
            countElement.textContent = totalItems;
        }
    }

    function renderCart() {
        cartItems.innerHTML = "";
        if (!cart || cart.length === 0) {
            emptyCart.style.display = "block";
            totalAmount.textContent = "0 VNĐ";
            updateCartCount();
            return;
        }

        emptyCart.style.display = "none";
        let total = 0;

        cart.forEach((item, index) => {
            // ép kiểu giá an toàn
            const price =
                parseFloat(
                    (item.price || 0).toString().replace(/[^0-9.]/g, "")
                ) || 0;
            const qty = parseInt(item.quantity) || 1;
            const subtotal = price * qty;
            total += subtotal;

            const div = document.createElement("div");
            div.classList.add("cart-item");

            div.innerHTML = `
                <div class="cart-item-content">
                    <img src="${
                        item.image ||
                        "https://via.placeholder.com/80?text=No+Image"
                    }" width="80" height="80" style="border-radius:8px;margin-right:10px;" onerror="this.src='https://via.placeholder.com/80?text=No+Image'">
                    <div>
                        <p><strong>${item.name || "Sản phẩm"}</strong></p>
                        <p>Giá: ${price.toLocaleString()} VNĐ</p>
                        <p>
                            Số lượng:
                            <button onclick="decreaseQty(${index})">-</button>
                            <span>${qty}</span>
                            <button onclick="increaseQty(${index})">+</button>
                        </p>
                        <p><strong>Tạm tính:</strong> ${subtotal.toLocaleString()} VNĐ</p>
                        <button onclick="removeFromCart(${index})">❌ Xóa</button>
                    </div>
                </div>
                <hr>
            `;
            cartItems.appendChild(div);
        });

        totalAmount.textContent = total.toLocaleString() + " VNĐ";
        updateCartCount();
    }

    function saveCart() {
        try {
            localStorage.setItem("cart", JSON.stringify(cart));
            console.log("✅ Cart saved:", cart);
        } catch (err) {
            console.error("❌ Lỗi lưu cart:", err);
        }
        renderCart();
        updateCartCount();
    }

    window.increaseQty = function (index) {
        if (!cart[index]) return;
        cart[index].quantity = (parseInt(cart[index].quantity) || 1) + 1;
        saveCart();
    };

    window.decreaseQty = function (index) {
        if (!cart[index]) return;
        const q = parseInt(cart[index].quantity) || 1;
        if (q > 1) cart[index].quantity = q - 1;
        else cart.splice(index, 1);
        saveCart();
    };

    window.removeFromCart = function (index) {
        if (!cart[index]) return;
        cart.splice(index, 1);
        saveCart();
    };

    // addToCart an toàn (ép kiểu, đảm bảo id & price là số)
    window.addToCart = function (id, name, price, image) {
        const pid = Number(id) || 0;
        const pprice =
            parseFloat((price || 0).toString().replace(/[^0-9.]/g, "")) || 0;
        let existing = cart.find(
            (item) => Number(item.id) === pid && pid !== 0
        );

        if (existing) {
            existing.quantity = (parseInt(existing.quantity) || 1) + 1;
        } else {
            cart.push({
                id: pid,
                name: name || "Sản phẩm",
                price: pprice,
                image: image || "",
                quantity: 1,
            });
        }
        saveCart();
        alert(`✅ Đã thêm "${name}" vào giỏ hàng!`);
    };

    // buyNow chuẩn (lưu checkoutProduct)
    window.buyNow = function (id, name, price, image) {
        const pid = Number(id) || 0;
        const pprice =
            parseFloat((price || 0).toString().replace(/[^0-9.]/g, "")) || 0;
        const product = {
            id: pid,
            name: name || "Sản phẩm",
            price: pprice,
            image: image || "",
            quantity: 1,
        };

        localStorage.setItem("checkoutProduct", JSON.stringify(product));
        localStorage.removeItem("checkoutFromCart");
        window.location.href = "/thanhtoan";
    };

    // checkout from cart
    if (checkoutButton) {
        checkoutButton.addEventListener("click", () => {
            if (!cart || cart.length === 0) {
                alert("Giỏ hàng trống!");
                return;
            }
            localStorage.setItem("checkoutFromCart", "true");
            localStorage.removeItem("checkoutProduct");
            window.location.href = "/thanhtoan";
        });
    }

    renderCart();
    updateCartCount();
});

// hàm loadCart an toàn
function loadCart() {
    try {
        const data = JSON.parse(localStorage.getItem("cart")) || [];
        return Array.isArray(data) ? data : [];
    } catch (err) {
        console.error("❌ Lỗi đọc cart:", err);
        return [];
    }
}
