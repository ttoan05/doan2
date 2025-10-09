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
function filterProducts(type) {
    const products = document.querySelectorAll(".product-card");

    products.forEach((product) => {
        const category = product.getAttribute("data-category");
        const subcategory = product.getAttribute("data-subcategory");

        // Nếu chọn "all" → hiện hết
        if (type === "all") {
            product.style.display = "block";
            return;
        }

        // Nếu type khớp category chính
        if (category === type) {
            product.style.display = "block";
            return;
        }

        // Nếu type khớp subcategory
        if (subcategory === type) {
            product.style.display = "block";
            return;
        }

        // Còn lại thì ẩn
        product.style.display = "none";
    });

    // Tự scroll đến sản phẩm đầu tiên trong nhóm được chọn
    let target = document.querySelector(
        `[data-category="${type}"], [data-subcategory="${type}"]`
    );
    if (target) {
        target.scrollIntoView({ behavior: "smooth", block: "start" });
    }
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
