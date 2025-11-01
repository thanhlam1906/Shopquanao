// Xử lý modal edit voucher
const modalEditVoucher = document.querySelector('.modal-editVoucher');
const btnEditVouchers = document.querySelectorAll('.btn-update');
const btnCloseModalEditVouchers = document.querySelectorAll('.CloseModalEditVoucher');
const editId = document.querySelector('.edit-id');
const editSale = document.querySelector('.edit-sale');
const editDetail = document.querySelector('.edit-detail');
const editDrought = document.querySelector('.edit-drought');

for (let btnEditVoucher of btnEditVouchers) {
    btnEditVoucher.addEventListener('click', function (event) {
        event.preventDefault();
        modalEditVoucher.classList.add('open');
        const voucherId = this.getAttribute('data-id');
        const voucherSale = this.getAttribute('data-sale');
        const voucherDetail = this.getAttribute('data-detail');
        const voucherDrought = this.getAttribute('data-drought');

        editId.value = voucherId;
        editSale.value = voucherSale;
        editDetail.value = voucherDetail;
        editDrought.value = voucherDrought;
    })
}

for (btnCloseModalEditVoucher of btnCloseModalEditVouchers) {
    btnCloseModalEditVoucher.addEventListener('click', function (event) {
        modalEditVoucher.classList.remove('open');
    })
}


// xử lý nút mua hàng
const quantityInput = document.getElementById('quantity');
const btnUpdateCart = document.querySelector('.basket');
const btnBuyNow = document.querySelector('.BuyNow');

function validateForm() {
    const quantitySelected = parseInt(quantityInput.value) > 0;

    if (quantitySelected) {
        btnUpdateCart.classList.remove('disabled');
        btnBuyNow.classList.remove('disabled');
    } else {
        btnUpdateCart.classList.add('disabled');
        btnBuyNow.classList.add('disabled');
    }
}

quantityInput.addEventListener('input', validateForm);


// Đóng mở modal
const modalUpdate = document.querySelector('.modal-update');
const btnCloses = document.querySelectorAll('.btn-Close');
const btnUpdates = document.querySelectorAll('.update');
const modalTenSp = modalUpdate.querySelector('.ten-sp');
const modalSize = modalUpdate.querySelector('.size');
const modalQuantity = modalUpdate.querySelector('#quantity');
const id = modalUpdate.querySelector('#id-input');

for (let btnClose of btnCloses) {
    btnClose.addEventListener('click', function () {
        modalUpdate.classList.remove('open');
    })
}

for (let btnUpdate of btnUpdates) {
    btnUpdate.addEventListener('click', function (event) {
        event.preventDefault();
        modalUpdate.classList.add('open');
        const name = btnUpdate.getAttribute('data-name');
        const id1 = btnUpdate.getAttribute('data-id');
        const size = btnUpdate.getAttribute('data-size');
        const quantity = btnUpdate.getAttribute('data-soluong');

        modalTenSp.textContent = name;
        modalQuantity.value = quantity;
        modalSize.value = size;
        modalSize.textContent = size;
        id.value = id1;
    })
}



// Xử lý submit giỏ hàng
document.addEventListener('DOMContentLoaded', function () {
    const checkSelect = document.querySelectorAll('.checkProduct');
    const checkAll = document.querySelectorAll('.checkAll');
    const totalSumElement = document.querySelector('.totalSum');

    // Hàm cập nhật trạng thái cho tất cả checkbox
    function updateAllCheckboxes(isChecked) {
        checkSelect.forEach(checkbox => {
            checkbox.checked = isChecked;
        });
        checkAll.forEach(checkbox => {
            checkbox.checked = isChecked;
        });
        calculateTotalSum();
    }

    function calculateTotalSum() {
        let totalSum = 0;

        checkSelect.forEach(checkbox => {
            if (checkbox.checked) {
                const productItem = checkbox.closest('li'); // Tìm thẻ cha <li>
                const sumText = productItem.closest('ul').querySelector('.sum').textContent.trim();
                console.log(sumText) // Lấy giá trị sum
                const sumValue = parseFloat(
                    sumText.replace(/\./g, '') // Loại bỏ tất cả dấu chấm
                        .replace(',', '.') // Thay dấu phẩy thành dấu chấm (nếu cần thiết)
                        .replace(/[^\d.-]/g, '') // Loại bỏ ký tự không phải số, dấu trừ hoặc dấu chấm
                );
                totalSum += sumValue;
            }
        });

        // Áp dụng giảm giá
        let discountAmount = 0;
        if (saleValue.includes('%')) {
            let discountPercent = parseFloat(saleValue.replace('%', ''));
            discountAmount = (totalSum * discountPercent) / 100;
        } else if (saleValue.includes('k')) {
            let discountFixed = parseFloat(saleValue.replace('k', '')) * 1000;
            discountAmount = discountFixed;
        }

        // Tính tổng tiền sau khi giảm giá, đảm bảo không bị âm
        let finalTotal = Math.max(totalSum - discountAmount, 0);

        // Cập nhật tổng tiền hiển thị
        totalSumElement.textContent = finalTotal.toLocaleString('vi-VN', { style: 'currency', currency: 'VND' });
    }

    // Sự kiện cho các checkbox "Check All"
    checkAll.forEach(checkAllBox => {
        checkAllBox.addEventListener('change', function () {
            updateAllCheckboxes(this.checked);
        });
    });

    // Sự kiện cho các checkbox sản phẩm
    checkSelect.forEach(checkBox => {
        checkBox.addEventListener('change', function () {
            // Cập nhật trạng thái của "Check All"
            const allChecked = [...checkSelect].every(checkbox => checkbox.checked);
            checkAll.forEach(checkAllBox => {
                checkAllBox.checked = allChecked;
            });
            calculateTotalSum();
            // Nếu checkbox được chọn, lấy thông tin sản phẩm
            if (this.checked) {
                const productItem = this.closest('li'); // Tìm thẻ cha <li> của checkbox
                const name = productItem.querySelector('.name').textContent.trim();
                const price = productItem.closest('ul').querySelector('.price').textContent.trim();
                const quantity = productItem.closest('ul').querySelector('.quantity').textContent.trim();
                const sum = productItem.closest('ul').querySelector('.sum').textContent.trim();

                console.log(sum)
            }
        });
    });

});



document.addEventListener("DOMContentLoaded", function () {
    const checkSelects = document.querySelectorAll(".checkProduct"); // Các checkbox sản phẩm
    const deleteSelectedBtn = document.querySelector(".deleteSelected"); // Nút Xóa
    const buySelectedBtn = document.querySelector(".buySelected"); // Nút Mua Hàng

    // Xóa sản phẩm khỏi giỏ hàng
    deleteSelectedBtn.addEventListener("click", function (event) {
        let selectedProducts = [];

        checkSelects.forEach(checkbox => {
            if (checkbox.checked) {
                const productId = checkbox.getAttribute("data-id");

                if (productId) {
                    selectedProducts.push(productId);
                }
            }
        });

        if (selectedProducts.length === 0) {
            alert("Vui lòng chọn ít nhất một sản phẩm để xóa!");
            return;
        }

        if (confirm("Bạn có chắc chắn muốn xóa các sản phẩm đã chọn?")) {
            const queryParams = new URLSearchParams({ product_ids: JSON.stringify(selectedProducts) }).toString();
            const urlWithParams = `${deleteSelectUrl}?${queryParams}`;

            fetch(urlWithParams, {
                method: "GET"
            })
            .then(response => response.json()) // Chuyển đổi response thành JSON
            .then(data => {
                console.log("Server Response:", data);
                if (data.status === "success") {
                    alert(data.message);
                } else {
                    alert("Error: " + data.message);
                }
            })
            .catch(error => console.error("Fetch error:", error));
        }
    });

    // Chuyển sản phẩm sang danh sách mua hàng
    buySelectedBtn.addEventListener("click", function (event) {
        let selectedProducts = [];

        checkSelects.forEach(checkbox => {
            if (checkbox.checked) {
                const productId = checkbox.getAttribute("data-id");

                if (productId) {
                    selectedProducts.push(productId);
                }
            }
        });

        if (selectedProducts.length === 0) {
            alert("Vui lòng chọn ít nhất một sản phẩm để mua!");
            return;
        }

        if(confirm("Bạn muốn mua các mặt hàng này?")){
            const queryParams = new URLSearchParams({ product_ids: JSON.stringify(selectedProducts) }).toString();
            const urlWithParams = `${buySelectedUrl}?${queryParams}`;
            console.log(urlWithParams);
            
            fetch(urlWithParams, {
                method: "GET"
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("Mua hàng thành công!");
                    location.reload(); // Tải lại trang để cập nhật giỏ hàng
                } else {
                    alert("Lỗi khi mua hàng!");
                }
            })
            .catch(error => console.error("Lỗi khi mua hàng:", error));
            
        }
    });
});





// Đóng mở modal Voucher
const btnOpenModalVoucher = document.querySelector('.openModalVoucher');
const modalVoucher = document.querySelector('.modal-voucher');
let BtnCloses = document.querySelectorAll('.btnClose');

btnOpenModalVoucher.addEventListener('click', function (event) {
    event.preventDefault();
    modalVoucher.classList.add('open');
})


for (let BtnClose of BtnCloses) {
    BtnClose.addEventListener('click', function () {
        modalVoucher.classList.remove('open');
    })
}


const btnOpenModalUseVoucher = document.querySelector('.openModalUseVoucher');
const modalUseVoucher = document.querySelector('.modal-UseVoucher');
let CloseModals = document.querySelectorAll('.CloseModal');

btnOpenModalUseVoucher.addEventListener('click', function (event) {
    event.preventDefault();
    modalUseVoucher.classList.add('open');
})

for (let CloseModal of CloseModals) {
    CloseModal.addEventListener('click', function () {
        modalUseVoucher.classList.remove('open');
    })
}



