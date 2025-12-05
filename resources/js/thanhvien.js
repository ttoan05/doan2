function editUser(id, taikhoan, gmail, role) {
    document.getElementById("userId").value = id;
    document.getElementById("taikhoan").value = taikhoan;
    document.getElementById("gmail").value = gmail;
    document.getElementById("role").value = role;
    document.getElementById("submitBtn").textContent = "Cập nhật tài khoản";
}
