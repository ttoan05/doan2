// Xử lý toggle hiển thị mật khẩu
document
    .getElementById("togglePassword")
    .addEventListener("click", function () {
        const passwordInput = document.getElementById("password");
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            this.textContent = "Ẩn";
        } else {
            passwordInput.type = "password";
            this.textContent = "Hiện";
        }
    });

// Hàm kiểm tra đăng nhập
function handleLogin(event) {
    event.preventDefault();

    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value.trim();
    const errorBox = document.getElementById("error");

    if (username === "admin" && password === "123456") {
        // Lưu trạng thái đăng nhập
        sessionStorage.setItem("isLoggedIn", "true");
        sessionStorage.setItem("username", username);

        alert("Đăng nhập thành công!");
        window.location.href = "/webbanquanao"; // Chuyển hướng đến trang chủ
    } else {
        errorBox.textContent = "Sai tên đăng nhập hoặc mật khẩu!";
        errorBox.classList.remove("hidden");
    }
}

// Hiệu ứng ẩn thông báo sai tk mk sau 3 giây

setTimeout(() => {
    document.querySelectorAll(".alert").forEach((el) => {
        el.style.transition = "opacity 0.5s";
        el.style.opacity = "0";
        setTimeout(() => el.remove(), 500);
    });
}, 3000);
localStorage.setItem(
    "currentUser",
    JSON.stringify({
        email: "user1@gmail.com",
        name: "Người dùng 1",
    })
);
