document.addEventListener("DOMContentLoaded", () => {
    const tbody = document.querySelector("#historyTable tbody");
    let orderHistory = JSON.parse(localStorage.getItem("orderHistory")) || [];

    tbody.innerHTML = "";

    if (orderHistory.length === 0) {
        tbody.innerHTML = `<tr><td colspan="5" style="text-align:center;">Chưa có đơn hàng nào</td></tr>`;
    } else {
        orderHistory.forEach((order) => {
            order.items.forEach((item) => {
                const tr = document.createElement("tr");
                tr.innerHTML = `
                    <td>${order.buyer}</td>
                    <td>${item.name}</td>
                    <td>${item.price}₫</td>
                    <td>${item.quantity}</td>
                    <td>${order.time}</td>
                `;
                tbody.appendChild(tr);
            });
        });
    }
});
