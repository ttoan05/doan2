// // chitiet.js - JS cho trang chi tiết sản phẩm

// // Xử lý chọn size
// document.addEventListener("DOMContentLoaded", function () {
//     document.querySelectorAll(".size-btn").forEach((btn) => {
//         btn.addEventListener("click", function () {
//             document
//                 .querySelectorAll(".size-btn")
//                 .forEach((b) => b.classList.remove("active"));
//             this.classList.add("active");
//         });
//     });

//     // Xử lý chọn màu
//     document.querySelectorAll(".color-btn").forEach((btn) => {
//         btn.addEventListener("click", function () {
//             document
//                 .querySelectorAll(".color-btn")
//                 .forEach((b) => b.classList.remove("active"));
//             this.classList.add("active");
//         });
//     });

//     // Kiểm tra đăng nhập nếu cần
//     if (typeof isLoggedIn !== "undefined" && !isLoggedIn) {
//         alert("Bạn cần đăng nhập để mua hàng!");
//         window.location.href = "/webbanquanao/dangnhap";
//     }
// });

// // Tăng/giảm số lượng
// function increaseQty() {
//     let qty = parseInt(document.getElementById("quantity").value);
//     if (qty < 10) {
//         document.getElementById("quantity").value = qty + 1;
//     }
// }

// function decreaseQty() {
//     let qty = parseInt(document.getElementById("quantity").value);
//     if (qty > 1) {
//         document.getElementById("quantity").value = qty - 1;
//     }
// }

// // Hàm Mua ngay từ chi tiết: Lưu vào localStorage và redirect
// function buyNowFromDetail(id, name, price, image) {
//     // Lấy size, color, quantity
//     const selectedSize =
//         document.querySelector(".size-btn.active").dataset.size;
//     const selectedColor =
//         document.querySelector(".color-btn.active").dataset.color;
//     const quantity = parseInt(document.getElementById("quantity").value);

//     // Lưu vào localStorage (khớp với JS thanhtoan)
//     const productData = {
//         id: id,
//         name: name,
//         price: price, // Giữ nguyên, JS thanhtoan sẽ parse
//         image: image,
//         quantity: quantity,
//         size: selectedSize,
//         color: selectedColor,
//     };

//     localStorage.setItem("checkoutProduct", JSON.stringify(productData));
//     localStorage.setItem("checkoutFromCart", "false"); // Để JS thanhtoan biết chỉ 1 sản phẩm

//     // Redirect đến thanh toán
//     window.location.href = "/thanhtoan";
// }
// function toggleMenu() {
//     let menu = document.getElementById("dropdownMenu");
//     menu.style.display = menu.style.display === "block" ? "none" : "block";
// }

/// chitiet.js - JS cho trang chi tiết sản phẩm

// chitiet.js - JS cho trang chi tiết sản phẩm

// chitiet.js - JS cho trang chi tiết sản phẩm

document.addEventListener("DOMContentLoaded", function () {
    const mainImage = document.getElementById("main-image");
    const sizeButtons = document.querySelectorAll(".size-btn");
    const colorButtons = document.querySelectorAll(".color-btn");
    const quantityInput = document.getElementById("quantity");

    let selectedColorId = null;

    // SIZE
    sizeButtons.forEach((btn) => {
        btn.addEventListener("click", function () {
            sizeButtons.forEach((b) => b.classList.remove("active"));
            this.classList.add("active");
        });
    });

    // COLOR
    colorButtons.forEach((btn) => {
        btn.addEventListener("click", function () {
            colorButtons.forEach((b) => b.classList.remove("active"));
            this.classList.add("active");

            selectedColorId = this.dataset.id;
            console.log("COLOR SELECTED:", selectedColorId);

            const rawImage = this.dataset.image || "";

            if (rawImage && mainImage) {
                mainImage.src = rawImage;
            }
        });
    });

    // AUTO CHỌN MÀU
    if (colorButtons.length > 0) {
        colorButtons[0].click();
    }

    // GLOBAL
    window.getSelectedColorId = function () {
        return selectedColorId;
    };
});

// QUANTITY
function increaseQty() {
    const input = document.getElementById("quantity");
    let qty = parseInt(input.value) || 1;
    if (qty < 10) input.value = qty + 1;
}

function decreaseQty() {
    const input = document.getElementById("quantity");
    let qty = parseInt(input.value) || 1;
    if (qty > 1) input.value = qty - 1;
}

// ================= MUA NGAY =================
function buyNowFromDetail(id, name, price, image) {
    const selectedSize =
        document.querySelector(".size-btn.active")?.dataset.size || "M";

    const selectedColorId = window.getSelectedColorId(); // ✅ FIX CHÍNH

    const quantity = parseInt(document.getElementById("quantity")?.value) || 1;

    const selectedImage = document.getElementById("main-image")?.src || image;

    const productData = {
        id: id,
        product_id: id, // thêm cho chắc
        name: name,
        price: price,
        image: selectedImage,
        quantity: quantity,
        size: selectedSize,
        mausac_id: selectedColorId, // ✅ CHUẨN
    };

    console.log("DATA MUA:", productData);

    localStorage.setItem("checkoutProduct", JSON.stringify(productData));
    localStorage.setItem("checkoutFromCart", "false");

    window.location.href = "/thanhtoan";
}

// ================= MENU =================
function toggleMenu() {
    const menu = document.getElementById("dropdownMenu");
    if (!menu) return;

    menu.style.display = menu.style.display === "block" ? "none" : "block";
}
