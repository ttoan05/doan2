document.addEventListener("DOMContentLoaded", function () {
    // ================= CHART =================
    const ngayLabels = window.chartData.ngayLabels;
    const ngayData = window.chartData.ngayData;

    new Chart(document.getElementById("lineChart"), {
        type: "line",
        data: {
            labels: ngayLabels,
            datasets: [
                {
                    label: "Doanh thu (VNĐ)",
                    data: ngayData,
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                },
            ],
        },
        options: {
            responsive: true,
        },
    });

    const thangLabels = window.chartData.thangLabels;
    const thangData = window.chartData.thangData;

    new Chart(document.getElementById("barChart"), {
        type: "bar",
        data: {
            labels: thangLabels,
            datasets: [
                {
                    label: "Doanh thu (VNĐ)",
                    data: thangData,
                    borderWidth: 1,
                },
            ],
        },
        options: {
            responsive: true,
            animation: {
                duration: 5500,
                easing: "easeOutBounce",
            },
        },
    });

    // ================= CLICK ROW =================
    document.addEventListener("click", function (e) {
        let row = e.target.closest(".product-row");
        if (!row) return;

        let orderId = row.dataset.id;

        if (
            row.nextElementSibling &&
            row.nextElementSibling.classList.contains("detail-row")
        ) {
            row.nextElementSibling.remove();
            return;
        }

        document.querySelectorAll(".detail-row").forEach((el) => el.remove());

        fetch(`/webbanquanao/admin/order-detail/${orderId}`)
            .then((res) => {
                if (!res.ok) throw new Error("Lỗi API");
                return res.json();
            })
            .then((data) => {
                const template = document.getElementById(
                    "order-detail-template",
                );
                const clone = template.content.cloneNode(true);

                clone.querySelector(".js-buyer").textContent = data.buyer ?? "";
                clone.querySelector(".js-phone").textContent = data.phone ?? "";
                clone.querySelector(".js-address").textContent =
                    data.address ?? "";
                clone.querySelector(".js-payment").textContent =
                    data.payment ?? "";

                const itemsBox = clone.querySelector(".js-items");
                itemsBox.innerHTML = "";

                // data.items.forEach((item) => {
                //     const itemRow = document.createElement("div");
                //     itemRow.className = "item-row";

                //     itemRow.innerHTML = `
                //     ${
                //         item.image
                //             ? `<img
                //                     src="${item.image}"
                //                     onerror="this.style.display='none'"
                //                     alt=""
                //                >`
                //             : ""
                //     }
                //     <div class="item-info">
                //         <p class="item-name">${item.name ?? ""}</p>
                //     </div>
                // `;

                //     itemsBox.appendChild(itemRow);
                // });
                data.items.forEach((item) => {
                    const itemRow = document.createElement("div");
                    itemRow.innerHTML = `
                        <div class="item-info">
                            <p class="item-name">${item.name ?? ""}</p>
                        </div>

                        ${
                            item.image
                                ? `<img 
                                        src="${item.image}" 
                                        onerror="this.style.display='none'" 
                                        alt=""
                                >`
                                : ""
                        }
                    `;

                    itemsBox.appendChild(itemRow);
                });

                row.insertAdjacentElement("afterend", clone.firstElementChild);
            })
            .catch((err) => {
                console.error(err);
                alert("Lỗi khi load chi tiết đơn hàng!");
            });
    });
});
