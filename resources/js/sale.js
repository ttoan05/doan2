function toggleMenu() {
    const menu = document.getElementById("dropdownMenu");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
}

document.addEventListener("click", function (e) {
    const menu = document.getElementById("dropdownMenu");
    const icon = document.querySelector(".menu-icon");

    if (!menu.contains(e.target) && !icon.contains(e.target)) {
        menu.style.display = "none";
    }
});

// ===== COUNTDOWN SALE =====

function updateCountdown() {
    const countdownEl = document.getElementById("countdown");
    const saleBox = document.querySelector(".sale-container");

    if (!window.saleEndTime) {
        countdownEl.innerText = "Không có sale";
        return;
    }

    const now = Date.now();
    const distance = window.saleEndTime - now;

    // ⛔ HẾT GIỜ → ẨN SALE
    if (distance <= 0) {
        countdownEl.innerText = "Đã kết thúc";

        // 🔥 ẨN TOÀN BỘ FLASH SALE
        saleBox.style.display = "none";

        // (Tuỳ chọn) Thông báo
        alert("⚠️ Flash Sale đã kết thúc!");

        clearInterval(window.saleInterval);
        return;
    }

    const h = Math.floor(distance / (1000 * 60 * 60));
    const m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const s = Math.floor((distance % (1000 * 60)) / 1000);

    countdownEl.innerText =
        String(h).padStart(2, "0") +
        ":" +
        String(m).padStart(2, "0") +
        ":" +
        String(s).padStart(2, "0");
}

// ⏱️ CHẠY
updateCountdown();
window.saleInterval = setInterval(updateCountdown, 1000);
