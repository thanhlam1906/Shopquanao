<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- jQuery library -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>

    <!-- Popper JS -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="<?= base_url('fontawesome-free-6.4.2-web/fontawesome-free-6.4.2-web/css/all.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('scss/dashboard.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('scss/statistic.css'); ?>">
</head>

<body>
    <div id="main">
        <div id="mega-menu">
            <div class="head-menu d-flex align-items-center">
                <img src="/img/logo.png" alt="">
                <h6>Trust Me</h6>
            </div>
            <div class="body-menu">
                <p class="title">MENU</p>
                <ul class="list-menu">
                    <li><a href="<?= base_url('/dashboard'); ?>"><i class="fa-solid fa-house"></i>&nbsp;&nbsp;&nbsp;&nbsp;Dashboard</a></li>
                </ul>
                <p class="title">PAGE</p>
                <ul class="list-menu">
                    <li><a href="<?= base_url('/dashboard/danh_sach_san_pham'); ?>"><i class="fa-regular fa-rectangle-list"></i>&nbsp;&nbsp;&nbsp;&nbsp;Danh sách sản phẩm</a></li>
                    <li><a href="<?= base_url('/dashboard/them_san_pham'); ?>"><i class="fa-solid fa-square-pen"></i>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Thêm sản phẩm</a></li>
                    <li><a href="<?= base_url('/dashboard/voucher'); ?>"><img src="/img/voucher.png" alt="">&nbsp;&nbsp;&nbsp;Voucher</a></li>
                    <li><a href="<?= base_url('/dashboard/thong_ke'); ?>" class="active"><i class="fa-solid fa-clipboard-list"></i>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Thống kê</a></li>
                    <li><a href=""><i class="fa-regular fa-address-card"></i>&nbsp;&nbsp;&nbsp;&nbsp;Liên hệ</a></li>
                </ul>
                <p class="title">COMPONENTS</p>
                <ul class="list-menu">
                    <li><a href=""><i class="fa-regular fa-calendar"></i>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Carlendar</a></li>
                    <li><a href=""><i class="fa-solid fa-gear"></i>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Setting</a></li>
                    <li><a href=""><i class="fa-solid fa-user"></i>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Profile</a></li>
                </ul>
            </div>
        </div>
        <div class="page-content">
            <header class="navbar">
                <div></div>
                <div class="d-flex align-items-center">
                    <i class="fa-regular fa-bell xanh"></i>&nbsp;
                    <div class="dropdown">
                        <button type="button" class="btn dropdown-toggle" data-toggle="dropdown">
                            Tên đăng nhập
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="#"><i class="fa-regular fa-user"></i>&nbsp;&nbsp;View Profile</a>
                            <a class="dropdown-item" href="#"><i class="fa-solid fa-arrow-right-from-bracket"></i>&nbsp;&nbsp;Sign out</a>
                        </div>
                    </div>
                </div>
            </header>
            <b-body>
                <h6 class="title">Dashboard -> Thống kê</h6>
                <div class="box">
                    <div class="group-btn">
                        <a href="" class="btn btnAll">Tất cả</a>
                        <a href="" class="btn btnChoDuyet">Chờ duyệt</a>
                        <a href="" class="btn btnChoThanhToan">Chờ thanh toán</a>
                        <a href="" class="btn btnDaThanhToan">Đã thanh toán</a>
                        <a href="" class="btn btnHoanThanh">Hoàn thành</a>
                    </div>
                    <div class="statistic">
                        <p>Danh sách tất cả đơn hàng</p>
                        <div class="table-statistic">
                            <?php if (empty($orders)): ?>
                                <p class="none">Không có sản phẩm nào...</p>
                            <?php else: ?>
                                <table>
                                    <thead>
                                        <tr>
                                            <th class="text-left" style="width:10%">Mã đơn hàng</th>
                                            <th class="text-center" style="width:27%">Tên khách hàng</th>
                                            <th class="text-center" style="width:18%">Ngày tạo đơn</th>
                                            <th class="text-center" style="width:23%">Trạng thái</th>
                                            <th class="text-center" style="width:14%">Tổng tiền</th>
                                            <th class="text-right" style="width:8%">Xem chi tiết</th>
                                        </tr>
                                    </thead>
                                    <?php foreach ($orders as $order): ?>
                                        <tbody>
                                            <tr>
                                                <td class="text-left ma-don-hang"><?= $order->ma_don_hang ?></td>
                                                <td class="text-center ten-user"><?= $order->id_khach_hang ?></td>
                                                <td class="text-center ngay-tao-don"><?= $order->ngay_tao_don ?></td>
                                                <td class="text-center trang-thai">
                                                    <?php if ($order->trang_thai_don_hang === 'Chờ duyệt') { ?>
                                                        <a href="<?= base_url('/dashboard/thong_ke/duyet?id=' . urlencode($order->ma_don_hang)) ?>" class="btn btn-success btn-sm">Duyệt</a>
                                                        <a href="<?= base_url('/dashboard/thong_ke/khong_duyet?id=' . urlencode($order->ma_don_hang)) ?>" class="btn btn-danger btn-sm">Không duyệt</a>
                                                    <?php } elseif ($order->trang_thai_don_hang === 'Đã duyệt, chờ thanh toán') { ?>
                                                        <span class="badge xanh">Đã duyệt, chờ thanh toán</span>
                                                    <?php } elseif ($order->trang_thai_don_hang === 'Đã duyệt, đã thanh toán') { ?>
                                                        <span class="badge xanh">Đã duyệt, đã thanh toán</span>
                                                    <?php } elseif ($order->trang_thai_don_hang === 'Không duyệt') { ?>
                                                        <span class="badge do">Không duyệt</span>
                                                    <?php } elseif ($order->trang_thai_don_hang === 'Hoàn thành') { ?>
                                                        <span class="badge">Hoàn thành</span>
                                                    <?php } ?>
                                                </td>
                                                <td class="text-center price"><?= number_format($order->tong_tien, 0, ',', '.'); ?></span> đ</td>
                                                <td class="text-right btnView"><a href="<?= base_url('dashboard/chi_tiet_don_hang?ma_don_hang=' . urlencode($order->ma_don_hang) . '') ?>"><i class="fa-solid fa-circle-arrow-right"></i></a></td>
                                            </tr>
                                        </tbody>
                                    <?php endforeach; ?>
                                </table>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </b-body>
            <footer class="footer">
                <div class="container">
                    <span>2025 © Minible.</span>
                    <span class="crafted">Crafted with <span class="heart">❤️</span> by Themesbrand</span>
                </div>
            </footer>
        </div>
    </div>
    <script src="<?= base_url('js/event.js'); ?>"></script>
</body>

</html>