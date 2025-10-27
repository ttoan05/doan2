function editUser(id, taikhoan, matkhau, gmail, role) {
    document.getElementById("userId").value = id;
    document.getElementById("taikhoan").value = taikhoan;
    document.getElementById("matkhau").value = matkhau;
    document.getElementById("gmail").value = gmail;
    document.getElementById("role").value = role;
    document.getElementById("submitBtn").textContent = "Cập nhật tài khoản";
}
