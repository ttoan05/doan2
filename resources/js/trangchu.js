// ================== HỘP HỖ TRỢ ==================
function toggleSupportBox() {
    const box = document.getElementById("supportBox");
    box.style.display = box.style.display === "flex" ? "none" : "flex";
}

function sendSupportMessage() {
    const input = document.getElementById("supportInput");
    const msg = input.value.trim();
    if (msg === "") return;

    const chatBody = document.getElementById("supportBody");

    // tin nhắn user
    const userMsg = document.createElement("div");
    userMsg.className = "message user";
    userMsg.innerText = msg;
    chatBody.appendChild(userMsg);

    // phản hồi bot giả lập
    setTimeout(() => {
        const botMsg = document.createElement("div");
        botMsg.className = "message bot";
        botMsg.innerText = "Cảm ơn bạn! Chúng tôi sẽ liên hệ lại sớm.";
        chatBody.appendChild(botMsg);
        chatBody.scrollTop = chatBody.scrollHeight;
    }, 800);

    input.value = "";
    chatBody.scrollTop = chatBody.scrollHeight;
}

function handleSupportKey(event) {
    if (event.key === "Enter") {
        sendSupportMessage();
    }
}

// ================== YÊU THÍCH ==================
function toggleFavorite(element) {
    element.classList.toggle("active");
    element.textContent = element.classList.contains("active") ? "♥" : "♡";
}

// ================== QUẢNG CÁO SLIDE ==================
let currentAd = 0;
const slides = document.querySelectorAll(".ad-slide");

function showNextAd() {
    if (slides.length === 0) return;
    slides[currentAd].classList.remove("active");
    currentAd = (currentAd + 1) % slides.length;
    slides[currentAd].classList.add("active");
}

setInterval(showNextAd, 4000); // đổi slide mỗi 4 giây

// ================== GIỎ HÀNG ==================

function filterProducts(category) {
    const products = document.querySelectorAll(".product-card");
    const normalizedCategory = category.toLowerCase().trim();

    products.forEach((product) => {
        const productCategory = product
            .getAttribute("data-category")
            .toLowerCase();

        // Trường hợp hiển thị tất cả
        if (normalizedCategory === "all") {
            product.style.display = "block";
        }
        // Trường hợp chọn "áo" -> hiển thị tất cả sản phẩm có chữ "áo" ở đầu
        else if (productCategory.startsWith(normalizedCategory)) {
            product.style.display = "block";
        }
        // Các trường hợp không khớp -> ẩn
        else {
            product.style.display = "none";
        }
    });
}

// 🔍 Hàm tìm kiếm gần đúng theo tên sản phẩm
function searchProducts() {
    const input = document
        .getElementById("searchInput")
        .value.toLowerCase()
        .trim();
    const products = document.querySelectorAll(".product-card");

    products.forEach((product) => {
        const productName = product
            .querySelector("h3")
            .textContent.toLowerCase();

        if (input === "") {
            product.style.display = "block";
            return;
        }

        if (productName.includes(input)) {
            product.style.display = "block";
        } else {
            product.style.display = "none";
        }
    });

    const firstMatch = Array.from(products).find(
        (p) => p.style.display === "block"
    );
    if (firstMatch) {
        firstMatch.scrollIntoView({ behavior: "smooth", block: "start" });
    }
}

// ================== TRANG CHỦ (trangchu.js) - CẬP NHẬT CHO LOGIN CHECK ==================
// (Giữ nguyên các hàm khác như toggleSupportBox, showNextAd, filterProducts, searchProducts)
// Thay thế phần giỏ hàng bằng localStorage, nhưng check login trước khi add/buy

// --- Thêm sản phẩm vào giỏ ---
function addToCart(id, name, price, image) {
    // ✅ KIỂM TRA ĐĂNG NHẬP TRƯỚC KHI THÊM
    if (!isLoggedIn) {
        const redirectUrl = encodeURIComponent(window.location.href);
        alert("Bạn cần đăng nhập để thêm sản phẩm vào giỏ hàng!");
        window.location.href = `/dangnhap?redirect=${redirectUrl}`;
        return;
    }

    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    const existing = cart.find((item) => item.id === id);
    if (existing) {
        existing.quantity += 1;
    } else {
        cart.push({ id, name, price: Number(price), image, quantity: 1 });
    }

    localStorage.setItem("cart", JSON.stringify(cart));
    alert("Đã thêm sản phẩm vào giỏ hàng!");

    updateCartCount();
}

// --- Mua ngay ---
function buyNow(id, name, price, image) {
    // ✅ KIỂM TRA ĐĂNG NHẬP TRƯỚC KHI MUA NGAY
    if (!isLoggedIn) {
        const redirectUrl = encodeURIComponent("/thanhtoan");
        alert("Bạn cần đăng nhập để mua sản phẩm!");
        window.location.href = `/dangnhap?redirect=${redirectUrl}`;
        return;
    }

    // Lưu sản phẩm tạm cho mua ngay
    localStorage.setItem(
        "checkoutProduct",
        JSON.stringify({ id, name, price: Number(price), image, quantity: 1 })
    );
    localStorage.removeItem("checkoutFromCart"); // Đảm bảo không từ cart

    // Chuyển sang trang thanh toán
    window.location.href = "/thanhtoan";
}

// --- Cập nhật số lượng hiển thị trên biểu tượng giỏ hàng ---
function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem("cart")) || [];
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    const countElement = document.getElementById("cartCount");
    if (countElement) countElement.textContent = totalItems;
}

// Khởi tạo count khi load trang
document.addEventListener("DOMContentLoaded", function () {
    updateCartCount();
    // ... các init khác
});
//thanh nap ban menu
function toggleMenu() {
    let menu = document.getElementById("dropdownMenu");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
}

// Ấn ra ngoài để đóng menu
document.addEventListener("click", function (e) {
    const menu = document.getElementById("dropdownMenu");
    const toggle = document.querySelector(".menu-toggle");

    if (!menu.contains(e.target) && !toggle.contains(e.target)) {
        menu.style.display = "none";
    }
});
