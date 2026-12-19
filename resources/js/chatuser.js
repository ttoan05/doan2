// user
// chatuser.js   đang là phần chuẩn nhất bên user

// ------------------User---------củ nhất 2--------------------------------------------
const BASEURL = document.querySelector('meta[name="base-url"]').content;
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

function toggleSupportBox() {
    const box = document.getElementById("supportBox");
    if (!box) return;

    if (box.style.display === "none" || box.style.display === "") {
        box.style.display = "flex";
        loadUserMessages();
    } else {
        box.style.display = "none";
    }
}

function sendSupportMessage() {
    const input = document.getElementById("supportInput");
    const msg = input.value.trim();
    if (!msg) return;

    fetch(BASEURL + "/chat/send", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": CSRF,
        },
        body: JSON.stringify({ message: msg }),
    })
        .then((res) => res.json())
        .then((data) => {
            if (data.status === "success") {
                input.value = "";

                // ✅ Đánh dấu đang chờ admin trả lời
                localStorage.setItem("auto_bot_waiting", "1");

                loadUserMessages();
            } else if (data.status === "login_required") {
                alert("⚠️ Bạn cần đăng nhập để có thể chat");
            } else {
                alert("❌ Gửi thất bại");
            }
        });
}

function loadUserMessages() {
    fetch(BASEURL + "/chat/messages")
        .then((res) => res.json())
        .then((data) => {
            const box = document.getElementById("supportBody");
            if (!box) return;

            let html = "";

            // ✅ 1. XIN CHÀO – LUÔN LUÔN CÓ (KHÔNG LIÊN QUAN DB)
            html += `<div class="message bot">Xin chào!Hân hạnh được giúp bạn</div>`;

            // Nếu chưa có tin nhắn nào trong DB → dừng ở đây
            if (!Array.isArray(data) || data.length === 0) {
                box.innerHTML = html;
                box.scrollTop = box.scrollHeight;
                return;
            }

            let hasAdminReply = false;

            // ✅ 2. Tin nhắn thật (DB)
            data.forEach((m) => {
                if (m.sender === "admin") hasAdminReply = true;

                let cls = "message bot";
                if (m.sender === "user") cls = "message user";
                if (m.sender === "admin") cls = "message admin";

                //khi nào nó lỗi kiểu tin nhắn phàn chat dồn về bên thì sử dụng code dưới này là hết
                // let cls = "message bot";
                // if (m.sender == "user" || m.sender == 0) {
                //     cls = "message user";
                // }
                // if (m.sender == "admin" || m.sender == 1) {
                //     cls = "message admin";
                // }

                html += `<div class="${cls}">${m.message}</div>`;
            });

            // ❌ 3. Nếu admin đã trả lời → xoá bot chờ
            if (hasAdminReply) {
                localStorage.removeItem("auto_bot_waiting");
            }

            // ⏳ 4. Nếu đang chờ admin → thêm bot cảm ơn
            if (!hasAdminReply && localStorage.getItem("auto_bot_waiting")) {
                html += `
                    <div class="message bot">
                        Cảm ơn bạn! Chúng tôi sẽ liên hệ lại sớm.
                    </div>
                `;
            }

            box.innerHTML = html;
            box.scrollTop = box.scrollHeight;
        });
}

function handleSupportKey(e) {
    if (e.key === "Enter") {
        sendSupportMessage();
    }
}

// realtime polling
setInterval(() => {
    const box = document.getElementById("supportBox");
    if (box && box.style.display === "flex") {
        loadUserMessages();
    }
}, 3000);
