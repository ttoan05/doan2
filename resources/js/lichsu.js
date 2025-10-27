document.addEventListener("DOMContentLoaded", async () => {
    const container = document.getElementById("historyContainer");

    try {
        const response = await fetch(API_LICHSU_URL);
        const data = await response.json();

        if (!data.success || !data.orders || data.orders.length === 0) {
            container.innerHTML =
                "<tr><td colspan='9'>Chưa có đơn hàng nào!</td></tr>";
            return;
        }

        const orders = data.orders;
        container.innerHTML = "";

        orders.forEach((order) => {
            const date = new Date(order.created_at).toLocaleString("vi-VN");

            const tr = document.createElement("tr");
            tr.innerHTML = `
                <td>${order.id}</td>
                <td>${order.buyer || "Khách"}</td>
                <td>${order.phone || ""}</td>
                <td>${order.address || ""}</td>
                <td>${order.payment || ""}</td>
                <td>${Number(order.total).toLocaleString()}đ</td>
                <td>${date}</td>
                <td>${order.status || "pending"}</td>
            `;
            container.appendChild(tr);
        });
    } catch (err) {
        console.error("Lỗi khi tải lịch sử:", err);
        container.innerHTML =
            "<tr><td colspan='9'>❌ Không thể tải dữ liệu!</td></tr>";
    }
});
