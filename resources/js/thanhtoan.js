const VNPAY_INDEX_URL = "http://localhost/webbanquanao/vnpay_php/index.php";
const MOMO_URL = "http://localhost/momo_php/index.php"; // link momo của bạn
document.addEventListener("DOMContentLoaded", () => {
    // kiểm tra đăng nhập
    if (typeof isLoggedIn !== "undefined" && !isLoggedIn) {
        const redirectUrl = encodeURIComponent(window.location.href);
        alert("Bạn cần đăng nhập để thanh toán!");
        window.location.href = `/webbanquanao/dangnhap?redirect=${redirectUrl}`;
        return;
    }

    const orderItems = document.getElementById("orderItems");
    const successMsg = document.getElementById("successMsg");
    const form = document.getElementById("checkoutForm");

    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    let checkoutProduct = JSON.parse(localStorage.getItem("checkoutProduct"));
    let fromCart = localStorage.getItem("checkoutFromCart") === "true";

    let itemsToShow = fromCart
        ? cart
        : checkoutProduct
          ? [checkoutProduct]
          : [];

    // function renderItems() {
    //     orderItems.innerHTML = "";
    //     if (!itemsToShow || itemsToShow.length === 0) {
    //         orderItems.innerHTML =
    //             "<p>Không có sản phẩm nào để thanh toán.</p>";
    //         return;
    //     }

    //     let total = 0;
    //     itemsToShow.forEach((item) => {
    //         const price =
    //             parseFloat(
    //                 (item.price || 0).toString().replace(/[^0-9.]/g, ""),
    //             ) || 0;
    //         const qty = parseInt(item.quantity) || 1;
    //         const subtotal = price * qty;
    //         total += subtotal;

    //         const div = document.createElement("div");
    //         div.innerHTML = `
    //             <div class="checkout-item">
    //                 <img src="${
    //                     item.image ||
    //                     "https://via.placeholder.com/70?text=No+Image"
    //                 }" width="70" height="70" style="border-radius:8px;margin-right:10px;" onerror="this.src='https://via.placeholder.com/70?text=No+Image'">
    //                 <div>
    //                     <p><strong>${item.name}</strong></p>
    //                     <p>Giá: ${price.toLocaleString()} VNĐ</p>
    //                     <p>Số lượng: ${qty}</p>
    //                     <p><strong>Tạm tính:</strong> ${subtotal.toLocaleString()} VNĐ</p>
    //                 </div>
    //             </div>
    //             <hr>
    //         `;
    //         orderItems.appendChild(div);
    //     });

    //     const totalDiv = document.createElement("p");
    //     totalDiv.innerHTML = `<strong>Tổng cộng:</strong> ${total.toLocaleString()} VNĐ`;
    //     orderItems.appendChild(totalDiv);
    // }
    function renderItems() {
        orderItems.innerHTML = "";

        if (!itemsToShow || itemsToShow.length === 0) {
            orderItems.innerHTML =
                "<p>Không có sản phẩm nào để thanh toán.</p>";
            const totalPriceEl = document.getElementById("totalPrice");
            if (totalPriceEl) totalPriceEl.textContent = "0đ";
            return;
        }

        let total = 0;

        itemsToShow.forEach((item) => {
            const price =
                parseFloat(
                    (item.price || 0).toString().replace(/[^0-9.]/g, ""),
                ) || 0;
            const qty = parseInt(item.quantity) || 1;
            const subtotal = price * qty;
            total += subtotal;

            const div = document.createElement("div");
            div.className = "order-item";
            div.innerHTML = `
                <img src="${
                    item.image || "https://via.placeholder.com/70?text=No+Image"
                }" alt="${item.name || "Sản phẩm"}"
                onerror="this.src='https://via.placeholder.com/70?text=No+Image'">

                <div class="order-info">
                    <p class="item-name"><strong>${item.name || "Sản phẩm"}</strong></p>
                    <p class="item-meta">Giá: ${price.toLocaleString("vi-VN")} VNĐ</p>
                    <p class="item-meta">Số lượng: ${qty}</p>
                    <p class="item-meta"><strong>Tạm tính:</strong> ${subtotal.toLocaleString("vi-VN")} VNĐ</p>
                </div>
            `;
            orderItems.appendChild(div);
        });

        const totalPriceEl = document.getElementById("totalPrice");
        if (totalPriceEl) {
            totalPriceEl.textContent = total.toLocaleString("vi-VN") + "đ";
        }

        const amountEl = document.getElementById("amount");
        if (amountEl) {
            amountEl.value = total;
        }
    }

    renderItems();

    // THÊM PHẦN NÀY: Tự động điền tên và phone từ localStorage (riêng cho từng user)
    if (isLoggedIn && userId) {
        const buyerNameInput = document.getElementById("buyerName");
        const phoneInput = document.getElementById("phone");

        // Key riêng cho từng user
        const nameStorageKey = `shippingName_${userId}`;
        const phoneStorageKey = `shippingPhone_${userId}`;

        if (buyerNameInput) {
            let savedName = localStorage.getItem(nameStorageKey);
            // Nếu chưa lưu, dùng từ session
            if (!savedName || savedName.trim() === "") {
                savedName = userName;
            }
            // Điền nếu có giá trị
            if (savedName && savedName.trim() !== "") {
                buyerNameInput.value = savedName.trim();
            }
        }

        if (phoneInput) {
            let savedPhone = localStorage.getItem(phoneStorageKey);
            // Điền nếu có (lần đầu phone trống, user phải nhập)
            if (savedPhone && savedPhone.trim() !== "") {
                phoneInput.value = savedPhone.trim();
            }
        }
    }

    // Phần submit form: LƯU TÊN VÀ PHONE VÀO LOCALSTORAGE SAU KHI THÀNH CÔNG
    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        // lấy thông tin
        const buyer = document.getElementById("buyerName").value.trim();
        const phone = document.getElementById("phone").value.trim();
        const address = document.getElementById("address").value.trim();
        const payment_method = document.getElementById("paymentMethod").value;
        const note = document.getElementById("note").value.trim();

        if (!buyer || !phone || !address) {
            alert("Vui lòng nhập đầy đủ thông tin giao hàng.");
            return;
        }

        // chuẩn hóa items
        const items = itemsToShow.map((it) => {
            const pid = it.id || it.product_id || it.productId || null;

            const price =
                parseFloat(
                    (it.price || 0).toString().replace(/[^0-9.]/g, ""),
                ) || 0;

            const quantity = parseInt(it.quantity) || 1;

            return {
                id: pid,
                name: it.name || null,
                price: price,
                quantity: quantity,
                mausac_id: it.mausac_id || null, // ✅ THÊM DÒNG NÀY
            };
        });

        const orderData = {
            buyer,
            phone,
            address,
            payment_method,
            note,
            items,
        };

        /*
    =====================
    THANH TOÁN MOMO
    =====================
    */

        if (payment_method === "momo") {
            let total = items.reduce((sum, item) => {
                return sum + item.price * item.quantity;
            }, 0);

            window.location.href =
                "http://localhost/webbanquanao/momo_payment?amount=" + total;

            return;
        }

        /*
    =====================
    THANH TOÁN VNPAY
    =====================
    */

        if (payment_method === "vnpay") {
            let total = items.reduce((sum, item) => {
                return sum + item.price * item.quantity;
            }, 0);

            localStorage.setItem(
                "pendingOrder",
                JSON.stringify({
                    user_id: userId,
                    buyer: buyer,
                    phone: phone,
                    address: address,
                    note: note,
                    items: items, // 🔥 THÊM DÒNG NÀY
                }),
            );

            window.location.href =
                "http://localhost/webbanquanao/vnpay_php/vnpay_create_payment.php?amount=" +
                total +
                "&order_desc=Thanh_toan_don_hang";

            return;
        }

        /*
    =====================
    THANH TOÁN COD
    =====================
    */

        try {
            const response = await fetch(THANH_TOAN_URL || "/thanhtoan", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]',
                    ).content,
                },
                body: JSON.stringify(orderData),
            });

            //const data = await response.json();
            const text = await response.text();

            console.log("RAW RESPONSE:", text);

            let data;
            try {
                data = JSON.parse(text);
            } catch (e) {
                alert("Server lỗi:\n" + text);
                return;
            }
            console.log("Server trả về:", data);

            if (data.success) {
                alert("✅ Thanh toán thành công! Đơn hàng đã được lưu.");

                // lưu tên + phone
                if (isLoggedIn && userId) {
                    const nameStorageKey = `shippingName_${userId}`;
                    const phoneStorageKey = `shippingPhone_${userId}`;
                    localStorage.setItem(nameStorageKey, buyer);
                    localStorage.setItem(phoneStorageKey, phone);
                }

                // xóa giỏ hàng
                if (fromCart) {
                    localStorage.removeItem("cart");
                    localStorage.removeItem("checkoutFromCart");
                }

                localStorage.removeItem("checkoutProduct");

                form.style.display = "none";
                successMsg.style.display = "block";

                setTimeout(() => {
                    window.location.href = "/webbanquanao/";
                }, 1500);
            } else {
                alert(
                    "❌ Thanh toán thất bại: " + (data.message || "Lỗi server"),
                );
            }
        } catch (err) {
            console.error("Lỗi gửi đơn:", err);
            alert("❌ Lỗi kết nối server. Vui lòng thử lại.");
        }
    });
});
//---- thanh 3 gạch
function toggleMenu() {
    const menu = document.getElementById("navMenu");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
}

//--------------Thanh toán bên ngân hàng------------------

function getCartItems() {
    try {
        return JSON.parse(localStorage.getItem("cart")) || [];
    } catch {
        return [];
    }
}

function getTotalAmount() {
    return getCartItems().reduce((sum, item) => {
        return sum + item.price * (item.quantity || 1);
    }, 0);
}

function renderOrderItems() {
    var items = getCartItems();
    var container = document.getElementById("orderItems");

    if (!items.length) {
        container.innerHTML = "<p>Giỏ hàng trống.</p>";
        return;
    }

    var html = "";
    var total = 0;

    items.forEach(function (item) {
        var sub = item.price * (item.quantity || 1);
        total += sub;

        html += `
        <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
            <span>${item.name} x${item.quantity || 1}</span>
            <span>${sub.toLocaleString("vi-VN")} đ</span>
        </div>
        `;
    });

    html += `
    <hr>
    <div style="display:flex;justify-content:space-between;font-weight:bold;">
        <span>Tổng cộng:</span>
        <span>${total.toLocaleString("vi-VN")} đ</span>
    </div>
    `;

    container.innerHTML = html;
}

renderOrderItems();
