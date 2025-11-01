// Lấy các phần tử HTML cần thao tác
const sizeSelect = document.getElementById("sizeSelect");
const inventoryInput = document.getElementById("inventoryInput");

// Biến lưu size trước đó
let previousSize = sizeSelect.value;

// Hàm cập nhật tồn kho dựa trên size
function updateInventory() {
    const selectedSize = sizeSelect.value;

    if (inventoryData[selectedSize] !== undefined) {
        inventoryInput.value = inventoryData[selectedSize]; // Nếu có tồn kho, hiển thị số lượng
        previousSize = selectedSize; // Cập nhật size trước đó
    } else {
        inventoryInput.value = "Không có sản phẩm size này";
        // Hiển thị hộp thoại xác nhận
        const confirmResult = confirm("Không có sản phẩm size này!");
        if (confirmResult) {
            sizeSelect.value = previousSize; // Nếu ấn OK hoặc Cancel, quay lại size trước đó
            updateInventory(); // Cập nhật lại tồn kho
        }
    }
}

// Gán giá trị tồn kho ban đầu khi trang load
updateInventory();

// Cập nhật tồn kho khi thay đổi size
sizeSelect.addEventListener("change", updateInventory);