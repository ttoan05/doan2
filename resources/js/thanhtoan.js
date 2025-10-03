document.addEventListener("DOMContentLoaded", () => {
    const checkoutForm = document.getElementById("checkoutForm");
    const orderItems = document.getElementById("orderItems");
    const successMsg = document.getElementById("successMsg");

    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    // --- Hàm render tóm tắt đơn hàng ---
    function renderOrderItems(items) {
        orderItems.innerHTML = "";
        if (items.length === 0) {
            orderItems.innerHTML = "<p>Giỏ hàng đang trống</p>";
            return;
        }
        items.forEach((item) => {
            orderItems.innerHTML += `
                <div>
                    <p><strong>${item.name}</strong></p>
                    <p>Giá: ${item.price}₫</p>
                    <p>Số lượng: ${item.quantity}</p>
                </div>
                <hr>
            `;
        });
    }
    renderOrderItems(cart); // hiển thị ngay khi mở trang

    // --- Xử lý thanh toán ---
    checkoutForm.addEventListener("submit", function (e) {
        e.preventDefault();

        const fullName = document.getElementById("fullName").value;
        const phone = document.getElementById("phone").value;
        const address = document.getElementById("address").value;
        const paymentMethod = document.getElementById("paymentMethod").value;
        const note = document.getElementById("note").value;

        // clone cart để lưu đơn hàng
        const order = {
            buyer: fullName,
            items: [...cart],
            phone,
            address,
            payment: paymentMethod,
            note,
            time: new Date().toLocaleString(),
        };

        // lưu vào lịch sử
        let orderHistory =
            JSON.parse(localStorage.getItem("orderHistory")) || [];
        orderHistory.push(order);
        localStorage.setItem("orderHistory", JSON.stringify(orderHistory));

        // xoá cart sau khi mua
        localStorage.removeItem("cart");
        cart = [];

        // cập nhật lại giao diện
        renderOrderItems(order.items); // vẫn hiển thị đơn hàng vừa mua
        checkoutForm.style.display = "none";
        successMsg.style.display = "block";
    });
});
