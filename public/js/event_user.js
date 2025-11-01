document.addEventListener("DOMContentLoaded", function () {
    var info = document.getElementById('info');
    var order = document.getElementById('order');
    var choDuyet = document.getElementById('cho-duyet');
    var khongDuyet = document.getElementById('khong-duyet');
    var choThanhToan = document.getElementById('cho-thanh-toan');
    var choGiaoHang = document.getElementById('cho-giao-hang');
    var hoanThanh = document.getElementById('hoan-thanh');
    const modalDetailOrder = document.querySelector('.modal-detail-order');
    const btnCloseModalDetailOrders = document.querySelectorAll('.btnCloseModalDetailOrder');
    const btnDetailOrderShows = document.querySelectorAll('.btnDetailOrderShow');

    document.getElementById("btn-info").addEventListener("click", function (event) {
        event.preventDefault();
        info.style.display = "block";
        order.style.display = "none";
        choDuyet.style.display = "none";
        khongDuyet.style.display = "none";
        choThanhToan.style.display = "none";
        choGiaoHang.style.display = "none";
        hoanThanh.style.display = "none";
        modalDetailOrder.style.display = 'none';
    });

    document.getElementById("btn-order").addEventListener("click", function (event) {
        event.preventDefault();
        info.style.display = "none";
        order.style.display = "block";
        choDuyet.style.display = "none";
        khongDuyet.style.display = "none";
        choThanhToan.style.display = "none";
        choGiaoHang.style.display = "none";
        hoanThanh.style.display = "none";
        modalDetailOrder.style.display = 'none';
    });

    document.getElementById("btn-list_ChoDuyet").addEventListener("click", function (event) {
        event.preventDefault();
        info.style.display = "none";
        order.style.display = "none";
        choDuyet.style.display = "block";
        khongDuyet.style.display = "none";
        choThanhToan.style.display = "none";
        choGiaoHang.style.display = "none";
        hoanThanh.style.display = "none";
        modalDetailOrder.style.display = 'none';
    });

    document.getElementById("btn-list_KhongDuyet").addEventListener("click", function (event) {
        event.preventDefault();
        info.style.display = "none";
        order.style.display = "none";
        choDuyet.style.display = "none";
        khongDuyet.style.display = "block";
        choThanhToan.style.display = "none";
        choGiaoHang.style.display = "none";
        hoanThanh.style.display = "none";
        modalDetailOrder.style.display = 'none';
    });

    document.getElementById("btn-list_ChoThanhToan").addEventListener("click", function (event) {
        event.preventDefault();
        info.style.display = "none";
        order.style.display = "none";
        choDuyet.style.display = "none";
        khongDuyet.style.display = "none";
        choThanhToan.style.display = "block";
        choGiaoHang.style.display = "none";
        hoanThanh.style.display = "none";
        modalDetailOrder.style.display = 'none';
    });

    document.getElementById("btn-list_ChoGiaoHang").addEventListener("click", function (event) {
        event.preventDefault();
        info.style.display = "none";
        order.style.display = "none";
        choDuyet.style.display = "none";
        khongDuyet.style.display = "none";
        choThanhToan.style.display = "none";
        choGiaoHang.style.display = "block";
        hoanThanh.style.display = "none";
        modalDetailOrder.style.display = 'none';
    });

    document.getElementById("btn-list_HoanThanh").addEventListener("click", function (event) {
        event.preventDefault();
        info.style.display = "none";
        order.style.display = "none";
        choDuyet.style.display = "none";
        khongDuyet.style.display = "none";
        choThanhToan.style.display = "none";
        choGiaoHang.style.display = "none";
        hoanThanh.style.display = "block";
        modalDetailOrder.style.display = 'none';
    });

    let btnOders = document.querySelectorAll(".btn-order-js");
    for (let btnOder of btnOders) {
        btnOder.addEventListener("click", function (event) {
            event.preventDefault();
            info.style.display = "none";
            order.style.display = "block";
            choDuyet.style.display = "none";
            khongDuyet.style.display = "none";
            choThanhToan.style.display = "none";
            choGiaoHang.style.display = "none";
            hoanThanh.style.display = "none";
            modalDetailOrder.style.display = 'none';
        });
    }

    let btnListChoDuyets = document.querySelectorAll(".btn-list_ChoDuyet-js");
    for (let btnListChoDuyet of btnListChoDuyets) {
        btnListChoDuyet.addEventListener("click", function (event) {
            event.preventDefault();
            info.style.display = "none";
            order.style.display = "none";
            choDuyet.style.display = "block";
            khongDuyet.style.display = "none";
            choThanhToan.style.display = "none";
            choGiaoHang.style.display = "none";
            hoanThanh.style.display = "none";
            modalDetailOrder.style.display = 'none';
        });
    }

    let btnListKhongDuyets = document.querySelectorAll(".btn-list_KhongDuyet-js");
    for (let btnListKhongDuyet of btnListKhongDuyets) {
        btnListKhongDuyet.addEventListener("click", function (event) {
            event.preventDefault();
            info.style.display = "none";
            order.style.display = "none";
            choDuyet.style.display = "none";
            khongDuyet.style.display = "block";
            choThanhToan.style.display = "none";
            choGiaoHang.style.display = "none";
            hoanThanh.style.display = "none";
            modalDetailOrder.style.display = 'none';
        });
    }

    let btnListDaDuyets = document.querySelectorAll(".btn-list_ChoThanhToan-js");
    for (let btnListDaDuyet of btnListDaDuyets) {
        btnListDaDuyet.addEventListener("click", function (event) {
            event.preventDefault();
            info.style.display = "none";
            order.style.display = "none";
            choDuyet.style.display = "none";
            khongDuyet.style.display = "none";
            choThanhToan.style.display = "block";
            choGiaoHang.style.display = "none";
            hoanThanh.style.display = "none";
            modalDetailOrder.style.display = 'none';
        });
    }

    let btnListChoGiaoHangs = document.querySelectorAll(".btn-list_ChoGiaoHang-js");
    for (let btnListChoGiaoHang of btnListChoGiaoHangs) {
        btnListChoGiaoHang.addEventListener("click", function (event) {
            event.preventDefault();
            info.style.display = "none";
            order.style.display = "none";
            choDuyet.style.display = "none";
            khongDuyet.style.display = "none";
            choThanhToan.style.display = "none";
            choGiaoHang.style.display = "block";
            hoanThanh.style.display = "none";
            modalDetailOrder.style.display = 'none';
        });
    }

    let btnListHoanThanhs = document.querySelectorAll(".btn-list_HoanThanh-js");
    for (let btnListHoanThanh of btnListHoanThanhs) {
        btnListHoanThanh.addEventListener("click", function (event) {
            event.preventDefault();
            info.style.display = "none";
            order.style.display = "none";
            choDuyet.style.display = "none";
            khongDuyet.style.display = "none";
            choThanhToan.style.display = "none";
            choGiaoHang.style.display = "none";
            hoanThanh.style.display = "block";
            modalDetailOrder.style.display = 'none';
        });
    }

    // *** 🔹 THÊM HÀM LẤY ma_don_hang TỪ URL ***
    function getMaDonHangFromURL() {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get('ma_don_hang'); // Trả về giá trị hoặc null nếu không có
    }

    // *** 🔹 THÊM HÀM LỌC ĐƠN HÀNG THEO ma_don_hang ***
    function filterOrdersByMaDonHang() {
        const currentMaDonHang = getMaDonHangFromURL();

        document.querySelectorAll('.don-hang').forEach(order => {
            if (!currentMaDonHang || order.getAttribute('data-ma_don_hang') === currentMaDonHang) {
                order.style.display = "block"; // Hiển thị đơn hàng phù hợp
            } else {
                order.style.display = "none"; // Ẩn đơn hàng không khớp
            }
        });

        // Cập nhật mã đơn hàng hiển thị trên giao diện (nếu có)
        let maDonHangSpan = document.querySelector('.ma-donHang');
        if (maDonHangSpan) {
            maDonHangSpan.textContent = currentMaDonHang ? `${currentMaDonHang}` : "";
        }
    }

    // *** 🔹 GỌI HÀM LỌC ĐƠN HÀNG KHI TRANG TẢI XONG ***
    filterOrdersByMaDonHang();

    // *** 🔹 XỬ LÝ KHI CLICK VÀO CHI TIẾT ĐƠN HÀNG ***
    for (let btnDetailOrderShow of btnDetailOrderShows) {
        btnDetailOrderShow.addEventListener('click', function (event) {
            event.preventDefault();

            // Ẩn tất cả danh mục
            info.style.display = "none";
            order.style.display = "none";
            choDuyet.style.display = "none";
            khongDuyet.style.display = "none";
            choThanhToan.style.display = "none";
            choGiaoHang.style.display = "none";
            hoanThanh.style.display = "none";
            modalDetailOrder.style.display = 'block';

            // *** 🔹 LẤY ma_don_hang TỪ NÚT ĐƯỢC NHẤN ***
            const ma_don_hang = btnDetailOrderShow.getAttribute('data-ma_don_hang');

            // *** 🔹 CẬP NHẬT URL KHÔNG TẢI LẠI TRANG ***
            const newUrl = window.location.pathname + '?ma_don_hang=' + encodeURIComponent(ma_don_hang);
            history.pushState(null, '', newUrl);

            // *** 🔹 GỌI LẠI HÀM LỌC ĐƠN HÀNG ĐỂ CẬP NHẬT GIAO DIỆN ***
            filterOrdersByMaDonHang();
        });
    }

    // *** 🔹 XỬ LÝ KHI NHẤN "QUAY LẠI" TRÊN TRÌNH DUYỆT ***
    window.addEventListener('popstate', function () {
        filterOrdersByMaDonHang();
    });

    // *** 🔹 XỬ LÝ KHI ĐÓNG MODAL ***
    for (let btnCloseModalDetailOrder of btnCloseModalDetailOrders) {
        btnCloseModalDetailOrder.addEventListener('click', function (event) {
            event.preventDefault();

            // Hiển thị lại danh sách đơn hàng
            info.style.display = "none";
            order.style.display = "block";
            choDuyet.style.display = "none";
            khongDuyet.style.display = "none";
            choThanhToan.style.display = "none";
            choGiaoHang.style.display = "none";
            hoanThanh.style.display = "none";
            modalDetailOrder.style.display = 'none';

            // *** 🔹 XÓA ma_don_hang KHỎI URL KHI ĐÓNG MODAL ***
            const newUrl = window.location.pathname;
            history.pushState(null, '', newUrl);

            // Gọi lại hàm lọc đơn hàng để hiển thị toàn bộ đơn hàng
            filterOrdersByMaDonHang();
        });
    }


})

