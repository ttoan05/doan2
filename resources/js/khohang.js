// Hàm hiển thị thông báo
function showNotification(message, type) {
    const notification = document.getElementById("notification");
    notification.textContent = message;
    notification.className = type;

    // Tự động ẩn sau 5 giây
    setTimeout(() => {
        notification.style.display = "none";
    }, 5000);
}

// Hàm thêm dòng mới vào bảng lịch sử
function addHistoryRow(data) {
    const tbody = document.getElementById("table-body");

    // Xóa dòng "Chưa có lịch sử" nếu có
    const emptyRow = tbody.querySelector('tr td[colspan="6"]');
    if (emptyRow) {
        emptyRow.parentElement.remove();
    }

    // Tạo dòng mới
    const tr = document.createElement("tr");
    const loaiClass = data.loai === "nhap" ? "import" : "export";
    const loaiText = data.loai === "nhap" ? "Nhập hàng" : "Xuất hàng";
    const giatri = data.giatri
        ? new Intl.NumberFormat("vi-VN").format(data.giatri)
        : "0";

    // Format thời gian
    const date = new Date(data.created_at);
    const formattedDate = `${date.getDate().toString().padStart(2, "0")}/${(
        date.getMonth() + 1
    )
        .toString()
        .padStart(2, "0")}/${date.getFullYear()} ${date
        .getHours()
        .toString()
        .padStart(2, "0")}:${date.getMinutes().toString().padStart(2, "0")}`;

    tr.innerHTML = `
        <td>${data.id}</td>
        <td>${data.tensanpham}</td>
        <td>${data.soluong}</td>
        <td class="${loaiClass}">${loaiText}</td>
        <td>${giatri} đ</td>
        <td>${formattedDate}</td>
    `;

    // Thêm vào đầu bảng
    tbody.insertBefore(tr, tbody.firstChild);
}

// Xử lý form nhập hàng
const formNhap = document.getElementById("form-nhap");
if (formNhap) {
    formNhap.addEventListener("submit", async function (e) {
        e.preventDefault();

        const formData = new FormData(this);
        const button = this.querySelector('button[type="submit"]');
        button.disabled = true;
        button.textContent = "Đang xử lý...";

        try {
            const response = await fetch(this.action, {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                    Accept: "application/json",
                },
            });

            const data = await response.json();

            if (data.success) {
                showNotification(data.message, "success");
                addHistoryRow(data.lichsu);
                this.reset();
            } else {
                showNotification(data.message, "error");
            }
        } catch (error) {
            showNotification("Có lỗi xảy ra: " + error.message, "error");
        } finally {
            button.disabled = false;
            button.textContent = "Nhập hàng";
        }
    });
}

// Xử lý form xuất hàng
const formXuat = document.getElementById("form-xuat");
if (formXuat) {
    formXuat.addEventListener("submit", async function (e) {
        e.preventDefault();

        const formData = new FormData(this);
        const button = this.querySelector('button[type="submit"]');
        button.disabled = true;
        button.textContent = "Đang xử lý...";

        try {
            const response = await fetch(this.action, {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                    Accept: "application/json",
                },
            });

            const data = await response.json();

            if (data.success) {
                showNotification(data.message, "success");
                addHistoryRow(data.lichsu);
                this.reset();
            } else {
                showNotification(data.message, "error");
            }
        } catch (error) {
            showNotification("Có lỗi xảy ra: " + error.message, "error");
        } finally {
            button.disabled = false;
            button.textContent = "Xuất hàng";
        }
    });
}
