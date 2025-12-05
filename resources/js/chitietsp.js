// chitiet.js - JS cho trang chi tiết sản phẩm

// Xử lý chọn size
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".size-btn").forEach((btn) => {
        btn.addEventListener("click", function () {
            document
                .querySelectorAll(".size-btn")
                .forEach((b) => b.classList.remove("active"));
            this.classList.add("active");
        });
    });

    // Xử lý chọn màu
    document.querySelectorAll(".color-btn").forEach((btn) => {
        btn.addEventListener("click", function () {
            document
                .querySelectorAll(".color-btn")
                .forEach((b) => b.classList.remove("active"));
            this.classList.add("active");
        });
    });

    // Kiểm tra đăng nhập nếu cần
    if (typeof isLoggedIn !== "undefined" && !isLoggedIn) {
        alert("Bạn cần đăng nhập để mua hàng!");
        window.location.href = "/webbanquanao/dangnhap";
    }
});

// Tăng/giảm số lượng
function increaseQty() {
    let qty = parseInt(document.getElementById("quantity").value);
    if (qty < 10) {
        document.getElementById("quantity").value = qty + 1;
    }
}

function decreaseQty() {
    let qty = parseInt(document.getElementById("quantity").value);
    if (qty > 1) {
        document.getElementById("quantity").value = qty - 1;
    }
}

// Hàm Mua ngay từ chi tiết: Lưu vào localStorage và redirect
function buyNowFromDetail(id, name, price, image) {
    // Lấy size, color, quantity
    const selectedSize =
        document.querySelector(".size-btn.active").dataset.size;
    const selectedColor =
        document.querySelector(".color-btn.active").dataset.color;
    const quantity = parseInt(document.getElementById("quantity").value);

    // Lưu vào localStorage (khớp với JS thanhtoan)
    const productData = {
        id: id,
        name: name,
        price: price, // Giữ nguyên, JS thanhtoan sẽ parse
        image: image,
        quantity: quantity,
        size: selectedSize,
        color: selectedColor,
    };

    localStorage.setItem("checkoutProduct", JSON.stringify(productData));
    localStorage.setItem("checkoutFromCart", "false"); // Để JS thanhtoan biết chỉ 1 sản phẩm

    // Redirect đến thanh toán
    window.location.href = "/thanhtoan";
}
function toggleMenu() {
    let menu = document.getElementById("dropdownMenu");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
}
