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
function updateCartCount() {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    let total = 0;
    cart.forEach((item) => (total += item.quantity));
    document.getElementById("cartCount").textContent = total;
}

function addToCart(productName, price) {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    let existing = cart.find((item) => item.name === productName);
    if (existing) {
        existing.quantity += 1;
    } else {
        cart.push({ name: productName, price: price, quantity: 1 });
    }

    localStorage.setItem("cart", JSON.stringify(cart));

    // cập nhật số hiển thị
    updateCartCount();

    alert(`Đã thêm "${productName}" vào giỏ hàng!`);
}

document.addEventListener("DOMContentLoaded", updateCartCount);

// ================== TÌM KIẾM & LỌC ==================
function filterProducts(category) {
    const products = document.querySelectorAll(".product-card");
    products.forEach((product) => {
        product.style.display =
            category === "all" ||
            product.getAttribute("data-category") === category
                ? "block"
                : "none";
    });
}

function searchProducts() {
    const searchTerm = document
        .getElementById("searchInput")
        .value.toLowerCase();
    const products = document.querySelectorAll(".product-card");

    products.forEach((product) => {
        const productName = product
            .querySelector("h3")
            .textContent.toLowerCase();
        product.style.display = productName.includes(searchTerm)
            ? "block"
            : "none";
    });
}
