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

    function renderItems() {
        orderItems.innerHTML = "";
        if (!itemsToShow || itemsToShow.length === 0) {
            orderItems.innerHTML =
                "<p>Không có sản phẩm nào để thanh toán.</p>";
            return;
        }

        let total = 0;
        itemsToShow.forEach((item) => {
            const price =
                parseFloat(
                    (item.price || 0).toString().replace(/[^0-9.]/g, "")
                ) || 0;
            const qty = parseInt(item.quantity) || 1;
            const subtotal = price * qty;
            total += subtotal;

            const div = document.createElement("div");
            div.innerHTML = `
                <div class="checkout-item">
                    <img src="${
                        item.image ||
                        "https://via.placeholder.com/70?text=No+Image"
                    }" width="70" height="70" style="border-radius:8px;margin-right:10px;" onerror="this.src='https://via.placeholder.com/70?text=No+Image'">
                    <div>
                        <p><strong>${item.name}</strong></p>
                        <p>Giá: ${price.toLocaleString()} VNĐ</p>
                        <p>Số lượng: ${qty}</p>
                        <p><strong>Tạm tính:</strong> ${subtotal.toLocaleString()} VNĐ</p>
                    </div>
                </div>
                <hr>
            `;
            orderItems.appendChild(div);
        });

        const totalDiv = document.createElement("p");
        totalDiv.innerHTML = `<strong>Tổng cộng:</strong> ${total.toLocaleString()} VNĐ`;
        orderItems.appendChild(totalDiv);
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

        // chuẩn hóa items gửi lên: đảm bảo có product_id, price number, quantity int, name
        const items = itemsToShow.map((it) => {
            const pid = it.id || it.product_id || it.productId || null;
            const price =
                parseFloat(
                    (it.price || 0).toString().replace(/[^0-9.]/g, "")
                ) || 0;
            const quantity = parseInt(it.quantity) || 1;
            return {
                id: pid,
                name: it.name || null,
                price: price,
                quantity: quantity,
            };
        });

        // nếu bất kỳ item thiếu id -> log warning (tùy bạn muốn chặn)
        const missingId = items.some((i) => !i.id);
        if (missingId) {
            console.warn(
                "⚠️ Một số item thiếu ID:",
                items.filter((i) => !i.id)
            );
        }

        const orderData = {
            buyer,
            phone,
            address,
            payment_method,
            note,
            items,
        };

        try {
            const response = await fetch(THANH_TOAN_URL || "/thanhtoan", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                },
                body: JSON.stringify(orderData),
            });

            const data = await response.json();
            console.log("Server trả về:", data);

            if (data.success) {
                alert("✅ Thanh toán thành công! Đơn hàng đã được lưu.");

                // THÊM PHẦN NÀY: Lưu tên và phone vào localStorage (override nếu thay đổi)
                if (isLoggedIn && userId) {
                    const nameStorageKey = `shippingName_${userId}`;
                    const phoneStorageKey = `shippingPhone_${userId}`;
                    localStorage.setItem(nameStorageKey, buyer);
                    localStorage.setItem(phoneStorageKey, phone);
                }

                // dọn localStorage cart
                if (fromCart) {
                    localStorage.removeItem("cart");
                    localStorage.removeItem("checkoutFromCart");
                }
                localStorage.removeItem("checkoutProduct");

                form.style.display = "none";
                successMsg.style.display = "block";
                // redirect sau 1.5s
                setTimeout(() => {
                    window.location.href = "/webbanquanao/";
                }, 1500);
            } else {
                alert(
                    "❌ Thanh toán thất bại: " + (data.message || "Lỗi server")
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
