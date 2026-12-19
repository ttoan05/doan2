// //-------------------------------chat hỗ trợ-------------------------------------

// ------------------Admin---------củ nhất 2--------------------------------------------

// resources/js/chatadmin.js
// ĐÃ SỬA: thêm log chi tiết, xử lý lỗi rõ ràng hơn, kiểm tra currentRoom kỹ hơn

const BASE_URL = document.querySelector('meta[name="base-url"]').content || "";
const CSRF = document.querySelector('meta[name="csrf-token"]').content || "";

let currentRoom = null;

function loadChatSessions() {
    fetch(BASE_URL + "/admin/chatadmin/sessions")
        .then((res) => res.json())
        .then((data) => {
            let html = "";
            data.forEach((u) => {
                html += `
                <div class="user-item ${currentRoom == u.room_id ? "active" : ""}"
                     onclick="selectUser(${u.room_id}, '${u.user_name}', this)">
                    <div class="avatar">${u.user_name.charAt(0).toUpperCase()}</div>
                    <div>
                        <b>${u.user_name}</b><br>
                        <small>${u.last_message || "Chưa có tin nhắn"}</small><br>
                        <small style="color:#aaa">${u.time}</small>
                    </div>
                </div>`;
            });

            document.getElementById("userList").innerHTML = html;
            if (currentRoom) loadAdminMessages();
        })
        .catch((err) => {
            console.error("Lỗi load danh sách phòng chat:", err);
        });
}

function selectUser(roomId, userName, el) {
    currentRoom = roomId;

    document.getElementById("currentUser").innerText = userName;

    document
        .querySelectorAll(".user-item")
        .forEach((i) => i.classList.remove("active"));
    el.classList.add("active");

    loadAdminMessages();
}

function loadAdminMessages() {
    if (!currentRoom) {
        console.log("Chưa có phòng nào được chọn");
        return;
    }

    fetch(BASE_URL + "/admin/chatadmin/messages/" + currentRoom)
        .then((res) => {
            if (!res.ok) throw new Error(`Load messages failed: ${res.status}`);
            return res.json();
        })
        .then((data) => {
            let html = "";
            data.forEach((m) => {
                let cls =
                    m.sender === "admin" ? "msg msg-admin" : "msg msg-user";
                html += `<div class="${cls}">${m.message}</div>`;
            });

            const chatBody = document.getElementById("chatBody");
            if (chatBody) {
                chatBody.innerHTML =
                    html ||
                    '<p style="color:#888; text-align:center; margin-top:50px;">Chưa có tin nhắn</p>';
                chatBody.scrollTop = chatBody.scrollHeight;
            }
        })
        .catch((err) => console.error("Lỗi load tin nhắn:", err));
}

function sendAdminMessage() {
    if (!currentRoom) {
        alert("Vui lòng chọn một khách hàng trước khi gửi tin nhắn");
        return;
    }

    const input = document.getElementById("adminInput");
    const msg = input.value.trim();
    if (!msg) {
        alert("Vui lòng nhập nội dung tin nhắn");
        return;
    }

    console.log("Đang gửi tin từ admin:", {
        room_id: currentRoom,
        message: msg,
    });

    fetch(BASE_URL + "/admin/chatadmin/reply", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": CSRF,
            Accept: "application/json",
        },
        body: JSON.stringify({ room_id: currentRoom, message: msg }),
    })
        .then((res) => {
            console.log("Trạng thái phản hồi:", res.status, res.statusText);
            if (!res.ok) {
                return res.text().then((text) => {
                    throw new Error(`Lỗi server: ${res.status} - ${text}`);
                });
            }
            return res.json();
        })
        .then((data) => {
            console.log("Phản hồi từ server:", data);
            if (data.status === "success") {
                input.value = "";
                loadAdminMessages();
                loadChatSessions();
            } else {
                alert(
                    "Gửi thất bại: " +
                        (data.message || "Lỗi không xác định từ server"),
                );
            }
        })
        .catch((err) => {
            console.error("LỖI KHI GỬI TIN NHẮN ADMIN:", err);
            alert("Lỗi khi gửi tin nhắn: " + err.message);
        });
}

// Khởi tạo + polling
window.addEventListener("DOMContentLoaded", () => {
    loadChatSessions();

    setInterval(() => {
        loadChatSessions();
    }, 5000); // tăng lên 5 giây để đỡ tải server khi debug
});
