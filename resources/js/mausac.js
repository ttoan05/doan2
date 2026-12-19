// document.addEventListener("DOMContentLoaded", function () {
//     const mainImage = document.getElementById("main-image");
//     const colorButtons = document.querySelectorAll(".color-btn");

//     let selectedColorId = null;

//     colorButtons.forEach((btn) => {
//         btn.addEventListener("click", function () {
//             const stock = parseInt(this.dataset.stock);

//             // ❌ HẾT HÀNG
//             if (stock <= 0) {
//                 alert("Màu này đã hết hàng!");
//                 return;
//             }

//             // ACTIVE UI
//             colorButtons.forEach((b) => b.classList.remove("active"));
//             this.classList.add("active");

//             // LƯU ID
//             selectedColorId = this.dataset.id;

//             // ĐỔI ẢNH
//             const image = this.dataset.image;

//             if (image && mainImage) {
//                 mainImage.src = image;
//             }
//         });
//     });

//     // AUTO CHỌN MÀU ĐẦU
//     if (colorButtons.length > 0) {
//         colorButtons[0].click();
//     }

//     // EXPORT
//     window.getSelectedColorId = () => selectedColorId;
// });
