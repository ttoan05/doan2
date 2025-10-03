document.addEventListener("DOMContentLoaded", () => {
    const productForm = document.getElementById("productForm");
    const tableBody = document.querySelector("#adminProductTable tbody");

    let products = JSON.parse(localStorage.getItem("products")) || [];

    // Hàm render sản phẩm ra bảng
    function renderProducts() {
        tableBody.innerHTML = "";
        products.forEach((p, index) => {
            tableBody.innerHTML += `
                <tr>
                    <td><img src="${p.image}" width="60"></td>
                    <td>${p.name}</td>
                    <td>${p.price.toLocaleString()} VNĐ</td>
                    <td>${p.category}</td>
                    <td>
                        <button onclick="editProduct(${index})">✏️ Sửa</button>
                        <button onclick="deleteProduct(${index})">🗑 Xóa</button>
                    </td>
                </tr>
            `;
        });
    }

    // Thêm sản phẩm
    productForm.addEventListener("submit", (e) => {
        e.preventDefault();
        const newProduct = {
            name: document.getElementById("name").value,
            price: parseFloat(document.getElementById("price").value),
            category: document.getElementById("category").value,
            image: document.getElementById("image").value,
        };
        products.push(newProduct);
        localStorage.setItem("products", JSON.stringify(products));
        renderProducts();
        productForm.reset();
    });

    // Xóa sản phẩm
    window.deleteProduct = (index) => {
        products.splice(index, 1);
        localStorage.setItem("products", JSON.stringify(products));
        renderProducts();
    };

    // Sửa sản phẩm
    window.editProduct = (index) => {
        const p = products[index];
        document.getElementById("name").value = p.name;
        document.getElementById("price").value = p.price;
        document.getElementById("category").value = p.category;
        document.getElementById("image").value = p.image;
        deleteProduct(index); // Xóa trước, lưu lại khi nhấn Thêm
    };

    renderProducts();
});
