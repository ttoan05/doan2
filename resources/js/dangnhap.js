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

// Gắn sự kiện cho form
document.getElementById("loginForm").addEventListener("submit", handleLogin);
