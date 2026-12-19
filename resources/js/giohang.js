// ======= GIOHANG.JS (sửa) =======
// Giữ dữ liệu cart trong localStorage với key "cart"
// Mọi item phải có: id (số), name, price (số), image, quantity

//Phần này là phần dùng cho giỏ hàng ngoài trang chủ đang lỗi nên không dùng
// function addToCartFromHome(id, name, price, image) {
//     if (!isLoggedIn) {
//         const redirectUrl = encodeURIComponent(window.location.href);
//         alert("Bạn cần đăng nhập để thêm sản phẩm vào giỏ hàng!");
//         window.location.href = `/dangnhap?redirect=${redirectUrl}`;
//         return;
//     }

//     let cart = JSON.parse(localStorage.getItem("cart")) || [];

//     const existing = cart.find(
//         (item) =>
//             item.id == id &&
//             (item.mausac_id ?? null) == null &&
//             (item.size ?? "M") == "M",
//     );

//     if (existing) {
//         existing.quantity += 1;
//     } else {
//         cart.push({
//             id: id,
//             name: name,
//             price: Number(price),
//             image: image,
//             quantity: 1,
//             size: "M",
//             mausac_id: null,
//         });
//     }

//     localStorage.setItem("cart", JSON.stringify(cart));
//     alert("Đã thêm sản phẩm vào giỏ hàng!");
//     updateCartCount();
// }

// Định nghĩa global functions ngoài để onclick Blade gọi ngay
// function addToCart(id, name, price, image) {
//     const selectedSize =
//         document.querySelector(".size-btn.active")?.dataset.size || "M";

//     const selectedColorId = window.getSelectedColorId(); // ✅ LẤY MÀU

//     const quantity = parseInt(document.getElementById("quantity")?.value) || 1;

//     // ❗ BẮT BUỘC CHỌN MÀU
//     if (!selectedColorId) {
//         alert("Vui lòng chọn màu!");
//         return;
//     }

//     const productData = {
//         id: id,
//         name: name,
//         price: price,
//         image: image,
//         quantity: quantity,
//         size: selectedSize,
//         mausac_id: selectedColorId, // 🔥 QUAN TRỌNG NHẤT
//     };

//     let cart = JSON.parse(localStorage.getItem("cart")) || [];

//     const index = cart.findIndex(
//         (item) =>
//             item.id == id &&
//             item.mausac_id == selectedColorId &&
//             item.size == selectedSize,
//     );

//     if (index !== -1) {
//         cart[index].quantity += quantity;
//     } else {
//         cart.push(productData);
//     }

//     localStorage.setItem("cart", JSON.stringify(cart));

//     console.log("CART:", cart); // debug
// }
function addToCart(id, name, price, image, defaultColorId = null) {
    if (typeof isLoggedIn !== "undefined" && !isLoggedIn) {
        const redirectUrl = encodeURIComponent(window.location.href);
        alert("Bạn cần đăng nhập để thêm sản phẩm vào giỏ hàng!");
        window.location.href = `/webbanquanao/dangnhap?redirect=${redirectUrl}`;
        return;
    }

    const selectedSize =
        document.querySelector(".size-btn.active")?.dataset.size || "M";

    let selectedColorId = null;

    // Nếu đang ở trang chi tiết sản phẩm thì lấy màu đang chọn
    if (typeof window.getSelectedColorId === "function") {
        selectedColorId = window.getSelectedColorId();
    }

    // Nếu không có màu đang chọn thì dùng màu mặc định từ trang chủ
    if (!selectedColorId) {
        selectedColorId = defaultColorId;
    }

    // Nếu vẫn không có màu thì mới báo lỗi
    if (!selectedColorId) {
        alert("Sản phẩm này chưa có màu mặc định!");
        return;
    }

    const quantity = parseInt(document.getElementById("quantity")?.value) || 1;

    const productData = {
        id: id,
        name: name,
        price: Number(price),
        image: image,
        quantity: quantity,
        size: selectedSize,
        mausac_id: selectedColorId,
    };

    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    const index = cart.findIndex(
        (item) =>
            item.id == id &&
            item.mausac_id == selectedColorId &&
            item.size == selectedSize,
    );

    if (index !== -1) {
        cart[index].quantity += quantity;
    } else {
        cart.push(productData);
    }

    localStorage.setItem("cart", JSON.stringify(cart));
    alert("Đã thêm sản phẩm vào giỏ hàng!");
}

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
        window.location.href = "/webbanquanao/thanhtoan";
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
                0,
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
                    (item.price || 0).toString().replace(/[^0-9.]/g, ""),
                ) || 0;
            const qty = parseInt(item.quantity) || 1;
            const subtotal = price * qty;
            total += subtotal;

            const div = document.createElement("div");
            div.classList.add("cart-item");

            // div.innerHTML = `
            //     <div class="cart-item-content">
            //         <img src="${
            //             item.image ||
            //             "https://via.placeholder.com/80?text=No+Image"
            //         }" width="80" height="80" style="border-radius:8px;margin-right:10px;" onerror="this.src='https://via.placeholder.com/80?text=No+Image'">
            //         <div>
            //             <p><strong>${item.name || "Sản phẩm"}</strong></p>
            //             <p>Giá: ${price.toLocaleString()} VNĐ</p>
            //             <p>
            //                 Số lượng:
            //                 <button onclick="increaseQty(${index})">+</button>
            //                 <span>${qty}</span>
            //                 <button onclick="decreaseQty(${index})">-</button>
            //             </p>
            //             <p><strong>Tạm tính:</strong> ${subtotal.toLocaleString()} VNĐ</p>
            //             <button onclick="removeFromCart(${index})">❌ Xóa</button>
            //         </div>
            //     </div>
            //     <hr>
            // `;

            div.innerHTML = `
                <div class="cart-item-box">
                    <div class="cart-item-top">
                        <p class="product-name">${item.name || "Sản phẩm"}</p>
                    </div>

                    <div class="cart-row">
                        <div class="cart-image-wrap">
                            <img class="cart-img"
                                src="${item.image || "https://via.placeholder.com/100?text=No+Image"}"
                                alt="${item.name || "Sản phẩm"}"
                                onerror="this.src='https://via.placeholder.com/100?text=No+Image'">
                        </div>

                        <div class="cart-detail">
                            <div class="cart-meta">
                                <p class="cart-price-label">Đơn giá</p>
                                <p class="cart-price-value">${price.toLocaleString("vi-VN")} VNĐ</p>
                            </div>

                            <div class="cart-meta">
                                <p class="cart-qty-label">Số lượng</p>
                                <div class="quantity-controls">
                                    <button onclick="decreaseQty(${index})">-</button>
                                    <span>${qty}</span>
                                    <button onclick="increaseQty(${index})">+</button>
                                </div>
                            </div>

                            <div class="cart-meta">
                                <p class="cart-subtotal-label">Tạm tính</p>
                                <p class="cart-subtotal-value">${subtotal.toLocaleString("vi-VN")} VNĐ</p>
                            </div>

                            <button class="remove-btn" onclick="removeFromCart(${index})">
                                ❌ Xóa
                            </button>
                        </div>
                    </div>
                </div>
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

            // ❗ CHECK mausac_id trước khi đi thanh toán

            // (Hiện tại dòng dưới này bôi đen là do nó có liên quan tới phần thêm vào giỏ hàng trang chủ sẽ bôi đen gôm 2 phần 1 phần bên html trang chủ  và phần
            // js bên giohang do nếu muốn hiện phần thêm giỏ hàng bên trang chủ mà nó không dính buộc phải chọn màu sắc thì phải bôi đen phần này và phần kia trên
            // js bên js này bôi 2 phần nếu mà sao này không để thêm giỏ hàng bên trang chủ thì có thể ẩn đi phần đó mở lại phần này do phần này bắt buộc chọn màu
            // thì mới mua hàng được còn nếu mà muốn hiện thêm vào giỏ hàng thẳng bên trang chủ luôn mà không cần phải bấm vô xem chi tiết thì phải dùng cách này
            // do không có thời gian để sửa nên dùng các này giờ làm như này thì nó sẽ không bắt lỗi khi thêm vào giỏ hàng ở trang chủ là phải chọn màu rồi mới
            // thêm được cách này cách chữa cháy "Nếu muốn sài giỏ hàng bên ngoài trang chủ thì tắt dòng " const invalidItem " đi)

            const invalidItem = cart.find((item) => !item.mausac_id);
            if (invalidItem) {
                alert("Có sản phẩm chưa chọn màu! Vui lòng chọn lại.");
                return;
            }

            localStorage.setItem("checkoutFromCart", "true");

            console.log("CHECKOUT CART:", cart); // debug

            window.location.href = "/thanhtoan";
        });
    }

    renderCart();
    updateCartCount();
});
function handleAddCartAndGo(id, name, price, image) {
    addToCart(id, name, price, image);

    // đợi add xong rồi mới chuyển trang
    setTimeout(() => {
        window.location.href = "/webbanquanao/giohang";
    }, 100);
}
// Hàm loadCart an toàn (global)
function loadCart() {
    try {
        return JSON.parse(localStorage.getItem("cart")) || [];
    } catch {
        return [];
    }
}
