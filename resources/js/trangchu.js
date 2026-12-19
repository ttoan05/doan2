// // ================== HỘP HỖ TRỢ ==================

// // ================== YÊU THÍCH ==================

function toggleFavorite(element) {
    element.classList.toggle("active");
    element.textContent = element.classList.contains("active") ? "♥" : "♡";
}

document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchInput");
    const searchSuggest = document.getElementById("searchSuggest");

    if (searchInput && searchSuggest) {
        searchInput.addEventListener("input", function () {
            const keyword = this.value.toLowerCase().trim();

            if (keyword === "") {
                searchSuggest.classList.remove("show");
                searchSuggest.innerHTML = "";
                return;
            }

            const products = document.querySelectorAll(".product-card h3");
            let results = [];

            products.forEach((item) => {
                const name = item.textContent.trim();
                if (name.toLowerCase().includes(keyword)) {
                    results.push(name);
                }
            });

            if (results.length === 0) {
                searchSuggest.classList.remove("show");
                searchSuggest.innerHTML = "";
                return;
            }

            let html = "";

            results.slice(0, 7).forEach((item) => {
                const safeItem = item.replace(/'/g, "\\'");
                const highlight = item.replace(
                    new RegExp(keyword, "gi"),
                    (match) => `<strong>${match}</strong>`,
                );

                html += `
                    <div class="suggest-item" onclick="selectSuggestion('${safeItem}')">
                        🔍 ${highlight}
                    </div>
                `;
            });

            searchSuggest.innerHTML = html;
            searchSuggest.classList.add("show");
        });
    }
});

function filterProducts(category) {
    const products = document.querySelectorAll(".product-card");
    const normalizedCategory = category.toLowerCase().trim();

    products.forEach((product) => {
        const productCategory =
            product.getAttribute("data-category")?.toLowerCase() || "";

        if (normalizedCategory === "all") {
            product.style.display = "block";
        } else if (productCategory.startsWith(normalizedCategory)) {
            product.style.display = "block";
        } else {
            product.style.display = "none";
        }
    });
}

function searchProducts() {
    const inputEl = document.getElementById("searchInput");
    if (!inputEl) return;

    const input = inputEl.value.toLowerCase().trim();
    const products = document.querySelectorAll(".product-card");

    let found = false;

    products.forEach((product) => {
        const h3 = product.querySelector("h3");
        if (!h3) return;

        const productName = h3.textContent.toLowerCase();

        if (productName.includes(input)) {
            product.style.display = "block";
            found = true;
        } else {
            product.style.display = "none";
        }
    });

    if (found) {
        const firstMatch = document.querySelector(
            ".product-card[style*='block']",
        );
        if (firstMatch) {
            firstMatch.scrollIntoView({
                behavior: "smooth",
                block: "start",
            });
        }
    } else {
        alert("Không tìm thấy sản phẩm phù hợp!");
    }
}

function selectSuggestion(text) {
    const searchInput = document.getElementById("searchInput");
    const searchSuggest = document.getElementById("searchSuggest");

    if (!searchInput || !searchSuggest) return;

    searchInput.value = text;
    searchSuggest.classList.remove("show");
    searchProducts();
}

document.addEventListener("click", function (e) {
    const searchInput = document.getElementById("searchInput");
    const searchSuggest = document.getElementById("searchSuggest");

    if (!searchInput || !searchSuggest) return;

    if (!searchInput.contains(e.target) && !searchSuggest.contains(e.target)) {
        searchSuggest.classList.remove("show");
    }
});

function addToCart(id, name, price, image) {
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

function buyNow(id, name, price, image) {
    if (!isLoggedIn) {
        const redirectUrl = encodeURIComponent("/thanhtoan");
        alert("Bạn cần đăng nhập để mua sản phẩm!");
        window.location.href = `/dangnhap?redirect=${redirectUrl}`;
        return;
    }

    localStorage.setItem(
        "checkoutProduct",
        JSON.stringify({ id, name, price: Number(price), image, quantity: 1 }),
    );
    localStorage.removeItem("checkoutFromCart");
    window.location.href = "/thanhtoan";
}

function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem("cart")) || [];
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    const countElement = document.getElementById("cartCount");
    if (countElement) countElement.textContent = totalItems;
}

function toggleMenu() {
    const menu = document.getElementById("dropdownMenu");
    if (!menu) return;
    menu.classList.toggle("show");
}

document.addEventListener("click", function (e) {
    const menu = document.getElementById("dropdownMenu");
    const toggle = document.querySelector(".menu-toggle");

    if (!menu || !toggle) return;

    if (!menu.contains(e.target) && !toggle.contains(e.target)) {
        menu.classList.remove("show");
    }
});
