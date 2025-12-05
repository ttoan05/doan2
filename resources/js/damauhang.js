document.addEventListener("DOMContentLoaded", function () {
    // Kiểm tra nếu có đơn hàng, ẩn phần "no-orders"
    const orderBoxes = document.querySelectorAll(".order-box");
    const noOrdersDiv = document.getElementById("no-orders");

    if (orderBoxes.length > 0) {
        noOrdersDiv.classList.add("hidden");

        // Mở đơn hàng đầu tiên mặc định (tùy chọn, có thể bỏ nếu muốn tất cả đóng)
        // toggleOrder('order-1');
    } else {
        noOrdersDiv.classList.remove("hidden");
    }

    // Event listener cho toggle (để tránh onclick inline, tốt hơn cho maintainability)
    document.querySelectorAll(".order-header").forEach((header) => {
        header.addEventListener("click", function () {
            const orderId = this.closest(".order-box").id;
            toggleOrder(orderId);
        });
    });
});

/**
 * Toggle mở/đóng đơn hàng
 * @param {string} orderId - ID của order-box (ví dụ: 'order-1')
 */
function toggleOrder(orderId) {
    const orderBox = document.getElementById(orderId);
    const infoSection = document.getElementById(
        `info-${orderId.split("-")[1]}`
    );
    const productsSection = document.getElementById(
        `products-${orderId.split("-")[1]}`
    );
    const totalSection = document.getElementById(
        `total-${orderId.split("-")[1]}`
    );
    const toggleIcon = document.getElementById(
        `toggle-${orderId.split("-")[1]}`
    );

    // Toggle class expanded cho các section
    const isExpanded = infoSection.classList.contains("expanded");

    if (isExpanded) {
        // Đóng
        infoSection.classList.remove("expanded");
        productsSection.classList.remove("expanded");
        totalSection.style.display = "none"; // Ẩn total khi đóng (tùy chọn, có thể dùng class)
        toggleIcon.classList.remove("rotated");
    } else {
        // Mở
        infoSection.classList.add("expanded");
        productsSection.classList.add("expanded");
        totalSection.style.display = "flex"; // Hiện total khi mở
        toggleIcon.classList.add("rotated");

        // Đóng các order khác (accordion style, tùy chọn)
        document.querySelectorAll(".order-box").forEach((otherBox) => {
            if (otherBox.id !== orderId) {
                const otherInfo = document.getElementById(
                    `info-${otherBox.id.split("-")[1]}`
                );
                const otherProducts = document.getElementById(
                    `products-${otherBox.id.split("-")[1]}`
                );
                const otherTotal = document.getElementById(
                    `total-${otherBox.id.split("-")[1]}`
                );
                const otherIcon = document.getElementById(
                    `toggle-${otherBox.id.split("-")[1]}`
                );

                otherInfo.classList.remove("expanded");
                otherProducts.classList.remove("expanded");
                otherTotal.style.display = "none";
                otherIcon.classList.remove("rotated");
            }
        });
    }
}
function toggleMenu() {
    let menu = document.getElementById("menuDropdown");
    menu.style.display = menu.style.display === "flex" ? "none" : "flex";
}
