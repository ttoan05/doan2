function addToCart(name, price) {
    // Lấy giỏ hàng từ localStorage
    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    // Kiểm tra sản phẩm đã có chưa
    let existing = cart.find(item => item.name === name);
    if (existing) {
        existing.quantity += 1; // nếu có rồi thì +1
    } else {
        cart.push({
            name: name,
            price: price,
            quantity: 1
        });
    }

    // Lưu lại vào localStorage
    localStorage.setItem("cart", JSON.stringify(cart));

    alert("✅ Đã thêm " + name + " vào giỏ hàng!");
}
