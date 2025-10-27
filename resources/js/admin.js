document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("productForm");
    const btn = document.getElementById("submitBtn");
    const hiddenId = document.getElementById("productId");

    // 🟢 Chế độ sửa sản phẩm
    window.editProduct = function (
        id,
        tensanpham,
        gia,
        hinhanh,
        danhmuc,
        phanloai
    ) {
        hiddenId.value = id;
        document.getElementById("tensanpham").value = tensanpham;
        document.getElementById("gia").value = gia;
        document.getElementById("hinhanh").value = hinhanh;
        document.getElementById("danhmuc").value = danhmuc;
        document.getElementById("phanloai").value = phanloai;

        btn.textContent = "Cập nhật sản phẩm";
        btn.style.backgroundColor = "#f6ad55";
        btn.style.color = "#000";

        // Cập nhật action sang route PUT
        form.action = `${BASE_URL}/admin/sanpham/${id}`;
        form.method = "POST";

        // Xóa input _method cũ
        const oldMethod = document.getElementById("methodInput");
        if (oldMethod) oldMethod.remove();

        // Tạo input PUT
        const methodInput = document.createElement("input");
        methodInput.type = "hidden";
        methodInput.name = "_method";
        methodInput.value = "PUT";
        methodInput.id = "methodInput";
        form.appendChild(methodInput);
    };

    // 🟢 Reset form về chế độ thêm
    function resetFormState() {
        form.action = `${BASE_URL}/admin/sanpham/store`;
        form.method = "POST";
        hiddenId.value = "";
        btn.textContent = "Thêm sản phẩm";
        btn.style.backgroundColor = "#48bb78";
        btn.style.color = "#fff";

        const methodInput = document.getElementById("methodInput");
        if (methodInput) methodInput.remove();
    }

    form.addEventListener("reset", resetFormState);
    resetFormState();
});
