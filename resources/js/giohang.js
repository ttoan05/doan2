// ======= GIOHANG.JS (sửa) =======
// Giữ dữ liệu cart trong localStorage với key "cart"
// Mọi item phải có: id (số), name, price (số), image, quantity

// Định nghĩa global functions ngoài để onclick Blade gọi ngay
window.addToCart = function (id, name, price, image) {
    try {
        const product = {
            id: Number(id),
            name: String(name),
            price: Number(price),
            image: String(image),
            quantity: 1,
        };

        let cart = loadCart();

        let exist = cart.find((item) => item.id === product.id);
        if (exist) {
            exist.quantity++;
        } else {
            cart.push(product);
        }

        localStorage.setItem("cart", JSON.stringify(cart));
        alert("Đã thêm vào giỏ");
        console.log("Cart:", cart);
    } catch (e) {
        console.error("Lỗi addToCart:", e);
        alert("Lỗi thêm giỏ hàng!");
    }
};

window.buyNow = function (id, name, price, image) {
    try {
        const pid = Number(id) || 0;
        const cleanName = (name || "Sản phẩm")
            .toString()
            .replace(/'/g, "\\'")
            .trim();
        const cleanImage = (image || "").toString().trim();
        const pprice =
            parseFloat((price || 0).toString().replace(/[^0-9.]/g, "")) || 0;

        const product = {
            id: pid,
            name: cleanName,
            price: pprice,
            image: cleanImage,
            quantity: 1,
        };

        localStorage.setItem("checkoutProduct", JSON.stringify(product));
        localStorage.removeItem("checkoutFromCart");
        window.location.href = "/thanhtoan";
        console.log("Buy now product:", product); // Debug
    } catch (err) {
        console.error("Lỗi buyNow:", err);
        alert("Lỗi mua ngay: " + err.message);
    }
};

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
        if (!cartItems) {
            console.warn("Element #cartItems not found!"); // Debug nếu HTML thiếu
            return;
        }

        cartItems.innerHTML = "";
        if (!cart || cart.length === 0) {
            if (emptyCart) emptyCart.style.display = "block";
            if (totalAmount) totalAmount.textContent = "0 VNĐ";
            updateCartCount();
            return;
        }

        if (emptyCart) emptyCart.style.display = "none";
        let total = 0;

        cart.forEach((item, index) => {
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
                            <button onclick="increaseQty(${index})">+</button>
                            <span>${qty}</span>
                            <button onclick="decreaseQty(${index})">-</button>
                        </p>
                        <p><strong>Tạm tính:</strong> ${subtotal.toLocaleString()} VNĐ</p>
                        <button onclick="removeFromCart(${index})">❌ Xóa</button>
                    </div>
                </div>
                <hr>
            `;
            cartItems.appendChild(div);
        });

        if (totalAmount)
            totalAmount.textContent = total.toLocaleString() + " VNĐ";
        updateCartCount();
    }

    function saveCart() {
        try {
            localStorage.setItem("cart", JSON.stringify(cart));
            console.log("✅ Cart saved:", cart); // Debug
            renderCart();
            updateCartCount();
        } catch (err) {
            console.error("❌ Lỗi lưu cart:", err);
            alert("Lỗi lưu giỏ hàng: " + err.message);
        }
    }

    // Global functions cho onclick trong render
    window.increaseQty = function (index) {
        if (!cart[index]) return;
        cart[index].quantity = (parseInt(cart[index].quantity) || 1) + 1;
        saveCart();
    };

    window.decreaseQty = function (index) {
        if (!cart[index]) return;
        const q = parseInt(cart[index].quantity) || 1;
        if (q > 1) {
            cart[index].quantity = q - 1;
        } else {
            cart.splice(index, 1);
        }
        saveCart();
    };

    window.removeFromCart = function (index) {
        if (!cart[index]) return;
        cart.splice(index, 1);
        saveCart();
    };

    // Checkout from cart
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

// Hàm loadCart an toàn (global)
function loadCart() {
    try {
        return JSON.parse(localStorage.getItem("cart")) || [];
    } catch {
        return [];
    }
}
