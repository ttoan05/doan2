document.addEventListener("DOMContentLoaded", () => {
    const registerForm = document.getElementById("registerForm");
    const togglePassword = document.getElementById("togglePassword");
    const passwordInput = document.getElementById("password");
    const errorMsg = document.getElementById("error");

    // Ẩn/hiện mật khẩu
    togglePassword.addEventListener("click", () => {
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            togglePassword.textContent = "Ẩn";
        } else {
            passwordInput.type = "password";
            togglePassword.textContent = "Hiện";
        }
    });

    // Xử lý submit form
    registerForm.addEventListener("submit", (e) => {
        e.preventDefault();

        const username = document.getElementById("username").value.trim();
        const email = document.getElementById("email").value.trim();
        const password = document.getElementById("password").value.trim();
        const phone = document.getElementById("phone").value.trim();

        if (!username || !email || !password || !phone) {
            errorMsg.textContent = "Vui lòng nhập đầy đủ thông tin.";
            errorMsg.classList.remove("hidden");
            return;
        }

        if (phone.length < 10) {
            errorMsg.textContent = "Số điện thoại phải có ít nhất 10 số.";
            errorMsg.classList.remove("hidden");
            return;
        }

        errorMsg.classList.add("hidden");

        // Gửi dữ liệu sang server (Laravel route)
        fetch("{{ url('/dangky') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
            },
            body: JSON.stringify({ username, email, password, phone }),
        })
            .then((res) => res.json())
            .then((data) => {
                if (data.success) {
                    alert("Đăng ký thành công!");
                    window.location.href = "{{ url('/dangnhap') }}";
                } else {
                    errorMsg.textContent = data.message || "Đăng ký thất bại!";
                    errorMsg.classList.remove("hidden");
                }
            })
            .catch(() => {
                errorMsg.textContent = "Lỗi kết nối server!";
                errorMsg.classList.remove("hidden");
            });
    });
});
