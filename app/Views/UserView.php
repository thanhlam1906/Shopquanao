<?php
$session = session();
$username = $session->get('username');
?>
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
    <!-- <link rel="stylesheet" href="./assets/fontawesome-free-6.4.2-web/fontawesome-free-6.4.2-web/css/all.css">
    <link rel="stylesheet" href="./assets/scss/style.css"> -->
    <link rel="stylesheet" href="<?= base_url('scss/style.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('scss/user.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('scss/updateproduct.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('fontawesome-free-6.4.2-web/fontawesome-free-6.4.2-web/css/all.css'); ?>">
</head>

<body>
    <div id="main">
        <div id="header">
            <div class="h_row1 container px-0">
                <!-- <p class="container px-0"><span class="ten-user"><?= $username ?>&nbsp;<i class="fa-solid fa-angle-down"></i></span></p> -->
                <div class="dropdown">
                    <button type="button" class="btn dropdown-toggle" data-toggle="dropdown">
                        <span class="ten-user"><?= $username ?>&nbsp;
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#"><i class="fa-regular fa-user"></i>&nbsp;&nbsp;View Profile</a>
                        <a class="dropdown-item" href="#"><i class="fa-solid fa-arrow-right-from-bracket"></i>&nbsp;&nbsp;Sign out</a>
                    </div>
                </div>
            </div>
            <div class="h_row2 container px-0 d-flex">
                <div class="col-lg-3 d-flex" style="padding: 0px">
                    <img src="/img/logo.png" alt="">
                    <p>Trust me</p>
                </div>
                <div class="col-lg-7">
                    <input type="text" placeholder="Tìm kiếm sản phẩm...">
                </div>
                <div class="col-lg-2 d-flex justify-content-between">
                    <a href="<?= base_url('/gio_hang') ?>"><i class="fas fa-shopping-cart"></i></a>
                    <i class="fas fa-truck"></i>
                    <a href="<?= base_url('/user') ?>"><i class="fas fa-user"></i></a>
                </div>
            </div>
            <div class="h_row3 container px-0">
                <ul class="list">
                    <li><a href="<?= base_url('/trang_chu') ?>">Trang chủ</a></li>
                    <li><a href="<?= base_url('/tat_ca_san_pham') ?>">Danh sách sản phẩm</a></li>
                    <!-- <li><a href="">Áo hoodie</a></li>
                    <li><a href="">Đồng hồ</a></li>
                    <li><a href="">Giày</a></li> -->
                </ul>
            </div>
        </div>
        <div id="body" class="container px-0">
            <div class="row">
                <div class="col-lg-3 col_left">
                    <div class="row-1">
                        <div class="row">
                            <div class="col-lg-3">
                                <img src="/img/user.png" alt="">
                            </div>
                            <div class="col-lg-9">
                                <div class="UpdateInfo">
                                    <p><?= $username ?></p>
                                    <a href=""><i class="fa-solid fa-pen"></i>&nbsp;Sửa hồ sơ</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row-2">
                        <ul>
                            <li><a href="" id="btn-info"><i class="fa-solid fa-user"></i>&nbsp;&nbsp;Tài khoản của tôi</a></li>
                            <li><img src="/img/icon-don.png" alt="">&nbsp;&nbsp;<a href="" id="btn-order">Đơn mua</a>
                                <ul>
                                    <li><a href="" id="btn-list_ChoDuyet"><i class="fa-solid fa-hand-point-right"></i>&nbsp;Chờ duyệt</a></li>
                                    <li><a href="" id="btn-list_KhongDuyet"><i class="fa-solid fa-hand-point-right"></i>&nbsp;Không duyệt</a></li>
                                    <li><a href="" id="btn-list_ChoThanhToan"><i class="fa-solid fa-hand-point-right"></i>&nbsp;Chờ thanh toán</a></li>
                                    <li><a href="" id="btn-list_ChoGiaoHang"><i class="fa-solid fa-hand-point-right"></i>&nbsp;Chờ giao hàng</a></li>
                                    <li><a href="" id="btn-list_HoanThanh"><i class="fa-solid fa-hand-point-right"></i>&nbsp;Hoàn thành</a></li>
                                </ul>
                            </li>
                            <li><a href=""><img src="/img/voucher.png" alt="">&nbsp;&nbsp;Kho Voucher</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-9 col_right">
                    <div id="order" class="order">
                        <ul class="Purchase d-flex">
                            <li><a href="" class="btn-order-js">Tất cả</a></li>
                            <li><a href="" class="btn-list_ChoDuyet-js">Chờ duyệt</a></li>
                            <li><a href="" class="btn-list_KhongDuyet-js">Không duyệt</a></li>
                            <li><a href="" class="btn-list_ChoThanhToan-js">Chờ thanh toán</a></li>
                            <li><a href="" class="btn-list_ChoGiaoHang-js">Chờ giao hàng</a></li>
                            <li><a href="" class="btn-list_HoanThanh-js">Hoàn thành</a></li>
                        </ul>
                        <div class="PurchaseList mt-2">
                            <ul class="title d-flex">
                                <li class="detail text-left">CHI TIẾT</li>
                                <li class="order-code text-center">MÃ ĐƠN HÀNG</li>
                                <li class="date text-center">NGÀY TẠO ĐƠN</li>
                                <li class="status text-center">TRẠNG THÁI</li>
                                <li class="sum text-center">TỔNG TIỀN</li>
                                <li class="action text-right">THAO TÁC</li>
                            </ul>
                            <?php if (empty($orders)): ?>
                                <p class="none">Không có sản phẩm nào...</p>
                            <?php else: ?>
                                <?php foreach ($orders as $order): ?>
                                    <ul class="listProduct d-flex">
                                        <li class="detail text-left d-flex align-items-center"><a href="" data-ma_don_hang="<?= $order->ma_don_hang ?>"
                                                class="btnDetailOrderShow"><i class="fa-solid fa-angles-right"></i></a></li>
                                        <li class="order-code d-flex justify-content-center align-items-center" style="color:#029aff"><?= $order->ma_don_hang ?></li>
                                        <li class="date d-flex justify-content-center align-items-center"><?= $order->ngay_tao_don ?></li>
                                        <li class="status d-flex justify-content-center align-items-center badge" title="<?= htmlspecialchars($order->trang_thai_don_hang, ENT_QUOTES, 'UTF-8') ?>"><?= $order->trang_thai_don_hang ?></li>
                                        <li class="sum d-flex justify-content-center align-items-center"><?= number_format($order->tong_tien, 0, ',', '.') ?>&nbsp;đ</li>
                                        <?php if ($order->trang_thai_don_hang == "Không duyệt"): ?>
                                            <li class="action d-flex justify-content-end align-items-center">
                                                <a href="<?= base_url('/user/huy_don?id=' . urlencode($order->ma_don_hang)) ?>" class="btn-XoaDon"
                                                    onclick="return confirm('Bạn có chắc chắn muốn xóa đơn hàng này?');">Xóa</a>
                                            </li>

                                        <?php elseif ($order->trang_thai_don_hang == "Hoàn thành"): ?>
                                            <li class="action d-flex justify-content-end align-items-center">
                                                <p>Đã nhận</p>
                                            </li>

                                        <?php elseif ($order->trang_thai_don_hang == "Đã duyệt, đã thanh toán"): ?>
                                            <li class="action d-flex justify-content-end align-items-center">
                                                <a href="<?= base_url('/user/xac_nhan_don_hang?id=' . urlencode($order->ma_don_hang)) ?>" class="btn-XacNhan">Xác nhận</a>
                                            </li>

                                        <?php elseif ($order->trang_thai_don_hang == "Đã duyệt, chờ thanh toán"): ?>
                                            <li class="action text-right mt-1">
                                                <a href="<?= base_url('/user/huy_don?id=' . urlencode($order->ma_don_hang)) ?>" class="btn-HuyDon"
                                                    onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?');">Hủy đơn</a><br>
                                                <a href="<?= base_url('/user/thanh_toan?id=' . urlencode($order->ma_don_hang)) ?>" class="btn-ThanhToan"
                                                    onclick="return confirm('Bạn muốn thanh toán đơn hàng này?');">Thanh toán</a>
                                            </li>

                                        <?php elseif ($order->trang_thai_don_hang == "Chờ duyệt"): ?>
                                            <li class="action  d-flex justify-content-end align-items-center">
                                                <a href="<?= base_url('/user/huy_don?id=' . urlencode($order->ma_don_hang)) ?>" class="btn-HuyDon"
                                                    onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?');">Hủy đơn</a>
                                            </li>
                                        <?php endif; ?>

                                    </ul>
                                <?php endforeach ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div id="info" class="info">
                        <div class="box-info">
                            <div class="info-content">
                                <p class="title">Thông tin cá nhân</p>
                                <form action="<?= base_url('/user/update_tai_khoan') ?>" method="post" enctype="multipart/form-data">
                                    <div class="row mt-3">
                                        <div class="col-lg-8 col-left">
                                            <label>Tên</label><input type="text" name="ten_tai_khoan" placeholder="Nhập tên của bạn..." value="<?= $user->ten_tai_khoan ?>"><br>
                                            <label>Email</label><input type="text" name="email" value="<?= $user->email ?>"><br>
                                            <label>Số điện thoại</label><input type="text" name="so_dien_thoai" value="<?= $user->so_dien_thoai ?>"><br>
                                            <label>Mật khẩu</label><input type="password" name="mat_khau"><br>
                                            <label>Giới tính</label>
                                            <input type="radio" name="gioi_tinh" value="Nam" <?= ($user->gioi_tinh == 'Nam') ? 'checked' : '' ?>> Nam
                                            &nbsp;&nbsp;
                                            <input type="radio" name="gioi_tinh" value="Nữ" <?= ($user->gioi_tinh == 'Nữ') ? 'checked' : '' ?>> Nữ
                                            <br>
                                            <label>Ngày sinh</label><input type="date" name="ngay_sinh">
                                        </div>
                                        <div class="col-lg-4 col-right">
                                            <?php if (!($user->anh)): ?>
                                                <img src="/img/anh_user.jpg" alt=""><br>
                                            <?php else: ?>
                                                <img src="<?= base_url($user->anh) ?>" alt=""><br>
                                            <?php endif; ?>
                                            <input type="file" name="fileUpload" id="fileUpload" accept=".jpg, .png">
                                            <a href="#" class="btn mt-3 select-anh-user" onclick="document.getElementById('fileUpload').click(); return false;">Chọn Ảnh</a>
                                            <p class="mt-3">Dung lượng tối đa 1MB</p>
                                            <p>Định dạng: .JPG, .PNG</p>
                                        </div>
                                    </div>
                                    <input type="submit" value="Lưu" class="btn btn-primary">
                                </form>
                            </div>
                        </div>
                    </div>
                    <div id="cho-duyet" class="cho-duyet">
                        <ul class="Purchase d-flex">
                            <li><a href="" class="btn-order-js">Tất cả</a></li>
                            <li><a href="" class="btn-list_ChoDuyet-js">Chờ duyệt</a></li>
                            <li><a href="" class="btn-list_KhongDuyet-js">Không duyệt</a></li>
                            <li><a href="" class="btn-list_ChoThanhToan-js">Chờ thanh toán</a></li>
                            <li><a href="" class="btn-list_ChoGiaoHang-js">Chờ giao hàng</a></li>
                            <li><a href="" class="btn-list_HoanThanh-js">Hoàn thành</a></li>
                        </ul>
                        <div class="PurchaseList mt-2">
                            <ul class="title d-flex">
                                <li class="detail text-left">CHI TIẾT</li>
                                <li class="order-code text-center">MÃ ĐƠN HÀNG</li>
                                <li class="date text-center">NGÀY TẠO ĐƠN</li>
                                <li class="status text-center">TRẠNG THÁI</li>
                                <li class="sum text-center">TỔNG TIỀN</li>
                                <li class="action text-right">THAO TÁC</li>
                            </ul>
                            <?php if (empty($waitAgrees)): ?>
                                <p class="none">Không có sản phẩm nào...</p>
                            <?php else: ?>
                                <?php $stt = 1 ?>
                                <?php foreach ($waitAgrees as $waitAgree): ?>
                                    <ul class="listProduct d-flex">
                                        <li class="detail text-left d-flex align-items-center"><a href="" data-ma_don_hang="<?= $order->ma_don_hang ?>"
                                                class="btnDetailOrderShow"><i class="fa-solid fa-angles-right"></i></a></li>
                                        <li class="order-code text-center" style="color:#029aff"><?= $waitAgree->ma_don_hang ?></li>
                                        <li class="date text-center"><?= $waitAgree->ngay_tao_don ?></li>
                                        <li class="status text-center badge" title="<?= htmlspecialchars($waitAgree->trang_thai_don_hang, ENT_QUOTES, 'UTF-8') ?>"><?= $waitAgree->trang_thai_don_hang ?></li>
                                        <li class="sum text-center"><?= number_format($waitAgree->tong_tien, 0, ',', '.') ?>&nbsp;đ</li>
                                        <li class="action text-right">
                                            <a href="<?= base_url('/user/huy_don?id=' . urlencode($waitAgree->ma_don_hang) . '') ?>" class="btn-HuyDon"
                                                onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?');">Hủy đơn</a><br>
                                        </li>
                                    </ul>
                                <?php endforeach ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div id="khong-duyet" class="khong-duyet">
                        <ul class="Purchase d-flex">
                            <li><a href="" class="btn-order-js">Tất cả</a></li>
                            <li><a href="" class="btn-list_ChoDuyet-js">Chờ duyệt</a></li>
                            <li><a href="" class="btn-list_KhongDuyet-js">Không duyệt</a></li>
                            <li><a href="" class="btn-list_ChoThanhToan-js">Chờ thanh toán</a></li>
                            <li><a href="" class="btn-list_ChoGiaoHang-js">Chờ giao hàng</a></li>
                            <li><a href="" class="btn-list_HoanThanh-js">Hoàn thành</a></li>
                        </ul>
                        <div class="PurchaseList mt-2">
                            <ul class="title d-flex">
                                <li class="detail text-left">CHI TIẾT</li>
                                <li class="order-code text-center">MÃ ĐƠN HÀNG</li>
                                <li class="date text-center">NGÀY TẠO ĐƠN</li>
                                <li class="status text-center">TRẠNG THÁI</li>
                                <li class="sum text-center">TỔNG TIỀN</li>
                                <li class="action text-right">THAO TÁC</li>
                            </ul>
                            <?php if (empty($NoAgrees)): ?>
                                <p class="none">Không có sản phẩm nào...</p>
                            <?php else: ?>
                                <?php $stt = 1 ?>
                                <?php foreach ($NoAgrees as $NoAgree): ?>
                                    <ul class="listProduct d-flex">
                                        <li class="detail text-left d-flex align-items-center"><a href="" data-ma_don_hang="<?= $order->ma_don_hang ?>"
                                                class="btnDetailOrderShow"><i class="fa-solid fa-angles-right"></i></a></li>
                                        <li class="order-code text-center" style="color:#029aff"><?= $NoAgree->ma_don_hang ?></li>
                                        <li class="date text-center"><?= $NoAgree->ngay_tao_don ?></li>
                                        <li class="status text-center badge" title="<?= htmlspecialchars($NoAgree->trang_thai_don_hang, ENT_QUOTES, 'UTF-8') ?>"><?= $NoAgree->trang_thai_don_hang ?></li>
                                        <li class="sum text-center"><?= number_format($NoAgree->tong_tien, 0, ',', '.') ?>&nbsp;đ</li>
                                        <li class="action text-right">
                                            <a href="<?= base_url('/user/huy_don?id=' . urlencode($order->ma_don_hang) . '') ?>" class="btn-XoaDon"
                                                onclick="return confirm('Bạn có chắc chắn muốn xóa đơn hàng này?');">Xóa</a>
                                        </li>
                                    </ul>
                                <?php endforeach ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div id="cho-thanh-toan" class="cho-thanh-toan">
                        <ul class="Purchase d-flex">
                            <li><a href="" class="btn-order-js">Tất cả</a></li>
                            <li><a href="" class="btn-list_ChoDuyet-js">Chờ duyệt</a></li>
                            <li><a href="" class="btn-list_KhongDuyet-js">Không duyệt</a></li>
                            <li><a href="" class="btn-list_ChoThanhToan-js">Chờ thanh toán</a></li>
                            <li><a href="" class="btn-list_ChoGiaoHang-js">Chờ giao hàng</a></li>
                            <li><a href="" class="btn-list_HoanThanh-js">Hoàn thành</a></li>
                        </ul>
                        <div class="PurchaseList mt-2">
                            <ul class="title d-flex">
                                <li class="detail text-left">CHI TIẾT</li>
                                <li class="order-code text-center">MÃ ĐƠN HÀNG</li>
                                <li class="date text-center">NGÀY TẠO ĐƠN</li>
                                <li class="status text-center">TRẠNG THÁI</li>
                                <li class="sum text-center">TỔNG TIỀN</li>
                                <li class="action text-right">THAO TÁC</li>
                            </ul>
                            <?php if (empty($orderWaitPays)): ?>
                                <p class="none">Không có sản phẩm nào...</p>
                            <?php else: ?>
                                <?php $stt = 1 ?>
                                <?php foreach ($orderWaitPays as $productWaitPay): ?>
                                    <ul class="listProduct d-flex">
                                        <li class="detail text-left d-flex align-items-center"><a href="?ma_don_hang=<?= $order->ma_don_hang ?>" data-ma_don_hang="<?= $order->ma_don_hang ?>"
                                                class="btnDetailOrderShow"><i class="fa-solid fa-angles-right"></i></a></li>
                                        <li class="order-code d-flex justify-content-center align-items-center" style="color:#029aff"><?= $productWaitPay->ma_don_hang ?></li>
                                        <li class="date d-flex justify-content-center align-items-center"><?= $productWaitPay->ngay_tao_don ?></li>
                                        <li class="status d-flex justify-content-center align-items-center badge" title="<?= htmlspecialchars($productWaitPay->trang_thai_don_hang, ENT_QUOTES, 'UTF-8') ?>"><?= $productWaitPay->trang_thai_don_hang ?></li>
                                        <li class="sum d-flex justify-content-center align-items-center"><?= number_format($productWaitPay->tong_tien, 0, ',', '.') ?>&nbsp;đ</li>
                                        <li class="action text-right mt-1">
                                            <a href="<?= base_url('/user/huy_don?id=' . urlencode($order->ma_don_hang) . '') ?>" class="btn-HuyDon mr-2"
                                                onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?');">Hủy đơn</a><br>
                                            <a href="<?= base_url('/user/thanh_toan?id=' . urlencode($order->ma_don_hang) . '') ?>" class="btn-ThanhToan"
                                                onclick="return confirm('Bạn muốn thanh toán đơn hàng này?');">Thanh toán</a>
                                        </li>
                                    </ul>
                                <?php endforeach ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div id="cho-giao-hang" class="cho-giao-hang">
                        <ul class="Purchase d-flex">
                            <li><a href="" class="btn-order-js">Tất cả</a></li>
                            <li><a href="" class="btn-list_ChoDuyet-js">Chờ duyệt</a></li>
                            <li><a href="" class="btn-list_KhongDuyet-js">Không duyệt</a></li>
                            <li><a href="" class="btn-list_ChoThanhToan-js">Chờ thanh toán</a></li>
                            <li><a href="" class="btn-list_ChoGiaoHang-js">Chờ giao hàng</a></li>
                            <li><a href="" class="btn-list_HoanThanh-js">Hoàn thành</a></li>
                        </ul>
                        <div class="PurchaseList mt-2">
                            <ul class="title d-flex">
                                <li class="detail text-left">CHI TIẾT</li>
                                <li class="order-code text-center">MÃ ĐƠN HÀNG</li>
                                <li class="date text-center">NGÀY TẠO ĐƠN</li>
                                <li class="status text-center">TRẠNG THÁI</li>
                                <li class="sum text-center">TỔNG TIỀN</li>
                                <li class="action text-right">THAO TÁC</li>
                            </ul>
                            <?php if (empty($orderWaitDeliverys)): ?>
                                <p class="none">Không có sản phẩm nào...</p>
                            <?php else: ?>
                                <?php $stt = 1 ?>
                                <?php foreach ($orderWaitDeliverys as $orderWaitDelivery): ?>
                                    <ul class="listProduct d-flex">
                                        <li class="detail text-left d-flex align-items-center"><a href="" data-ma_don_hang="<?= $order->ma_don_hang ?>"
                                                class="btnDetailOrderShow"><i class="fa-solid fa-angles-right"></i></a></li>
                                        <li class="order-code d-flex justify-content-center align-items-center" style="color:#029aff"><?= $orderWaitDelivery->ma_don_hang ?></li>
                                        <li class="date d-flex justify-content-center align-items-center"><?= $orderWaitDelivery->ngay_tao_don ?></li>
                                        <li class="status d-flex justify-content-center align-items-center badge" title="<?= htmlspecialchars($orderWaitDelivery->trang_thai_don_hang, ENT_QUOTES, 'UTF-8') ?>"><?= $orderWaitDelivery->trang_thai_don_hang ?></li>
                                        <li class="sum d-flex justify-content-center align-items-center"><?= number_format($orderWaitDelivery->tong_tien, 0, ',', '.') ?>&nbsp;đ</li>
                                        <?php if ($orderWaitDelivery->trang_thai_don_hang == "Đã duyệt, chờ thanh toán"): ?>
                                            <li class="action text-right mt-1">
                                                <a href="<?= base_url('/user/huy_don?id=' . urlencode($order->ma_don_hang)) ?>" class="btn-HuyDon mr-2"
                                                    onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?');">Hủy đơn</a><br>
                                                <a href="<?= base_url('/user/thanh_toan?id=' . urlencode($order->ma_don_hang)) ?>" class="btn-ThanhToan"
                                                    onclick="return confirm('Bạn muốn thanh toán đơn hàng này?');">Thanh toán</a>
                                            </li>

                                        <?php elseif ($orderWaitDelivery->trang_thai_don_hang == "Đã duyệt, đã thanh toán"): ?>
                                            <li class="action d-flex justify-content-end align-items-center">
                                                <a href="<?= base_url('/user/xac_nhan_don_hang?id=' . urlencode($order->ma_don_hang)) ?>" class="btn-XacNhan">Xác nhận</a>
                                            </li>
                                        <?php endif; ?>

                                    </ul>
                                <?php endforeach ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div id="hoan-thanh" class="hoan-thanh">
                        <ul class="Purchase d-flex">
                            <li><a href="" class="btn-order-js">Tất cả</a></li>
                            <li><a href="" class="btn-list_ChoDuyet-js">Chờ duyệt</a></li>
                            <li><a href="" class="btn-list_KhongDuyet-js">Không duyệt</a></li>
                            <li><a href="" class="btn-list_ChoThanhToan-js">Chờ thanh toán</a></li>
                            <li><a href="" class="btn-list_ChoGiaoHang-js">Chờ giao hàng</a></li>
                            <li><a href="" class="btn-list_HoanThanh-js">Hoàn thành</a></li>
                        </ul>
                        <div class="PurchaseList mt-2">
                            <ul class="title d-flex">
                                <li class="detail text-left">CHI TIẾT</li>
                                <li class="order-code text-center">MÃ ĐƠN HÀNG</li>
                                <li class="date text-center">NGÀY TẠO ĐƠN</li>
                                <li class="status text-center">TRẠNG THÁI</li>
                                <li class="sum text-center">TỔNG TIỀN</li>
                                <li class="action text-right">THAO TÁC</li>
                            </ul>
                            <?php if (empty($orderCompletes)): ?>
                                <p class="none">Không có sản phẩm nào...</p>
                            <?php else: ?>
                                <?php $stt = 1 ?>
                                <?php foreach ($orderCompletes as $orderComplete): ?>
                                    <ul class="listProduct d-flex">
                                        <li class="detail text-left d-flex align-items-center"><a href="" data-ma_don_hang="<?= $order->ma_don_hang ?>"
                                                class="btnDetailOrderShow"><i class="fa-solid fa-angles-right"></i></a></li>
                                        <li class="order-code d-flex justify-content-center align-items-center" style="color:#029aff"><?= $orderComplete->ma_don_hang ?></li>
                                        <li class="date d-flex justify-content-center align-items-center"><?= $orderComplete->ngay_tao_don ?></li>
                                        <li class="status d-flex justify-content-center align-items-center badge" title="<?= htmlspecialchars($orderComplete->trang_thai_don_hang, ENT_QUOTES, 'UTF-8') ?>"><?= $orderComplete->trang_thai_don_hang ?></li>
                                        <li class="sum d-flex justify-content-center align-items-center"><?= number_format($orderComplete->tong_tien, 0, ',', '.') ?>&nbsp;đ</li>
                                        <li></li>
                                    </ul>
                                <?php endforeach ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="modal-detail-order">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h6 class="modal-title pt-2">Chi tiết đơn hàng&nbsp;#<span class="ma-donHang"></span></h6>
                                <button type="button" class="btn btnCloseModalDetailOrder" data-dismiss="modal"><i class="fa-solid fa-xmark"></i></button>
                            </div>
                            <div class="modal-body">
                                <div class="list-order">
                                    <?php if (empty($orders)): ?>
                                        <p class="none">Không có đơn hàng nào...</p>
                                    <?php else: ?>
                                        <?php foreach ($orders as $order): ?>
                                            <?php $sumAll = 0; ?>
                                            <div class="don-hang" data-ma_don_hang="<?= htmlspecialchars($order->ma_don_hang) ?>">
                                                <table>
                                                    <thead>
                                                        <tr>
                                                            <th class="text-left" style="width:15%"></th>
                                                            <th class="text-left" style="width:30%">Tên sản phẩm</th>
                                                            <th class="text-center" style="width:10%">Size</th>
                                                            <th class="text-center" style="width:20%">Đơn giá</th>
                                                            <th class="text-center" style="width:10%">Số lượng</th>
                                                            <th class="text-right" style="width:15%">Tổng tiền</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($order->products as $product): ?>
                                                            <tr>
                                                                <td class="text-left anh-san-pham">
                                                                    <img src="<?= base_url($product->anh_san_pham) ?>" alt="">
                                                                </td>
                                                                <td class="text-left name"><?= htmlspecialchars($product->ten_san_pham) ?></td>
                                                                <td class="text-center size"><?= htmlspecialchars($product->size) ?></td>
                                                                <td class="text-center price"><?= number_format($product->price, 0, ',', '.'); ?>&nbsp;đ</td>
                                                                <td class="text-center quantity"><?= htmlspecialchars($product->so_luong) ?></td>
                                                                <td class="text-right sum"><?= number_format($product->price * $product->so_luong, 0, ',', '.'); ?> đ</td>
                                                            </tr>
                                                            <?php $sumAll += $product->price * $product->so_luong ?>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btnCloseModalDetailOrder" data-dismiss="modal">Đóng</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <footer class=" footer mt-3">
        <div class="footer-top">
            <p>© 2024 TRUST ME. Tất cả các quyền được bảo lưu.</p>
            <p>
                Quốc gia & Khu vực:
                <a href="#">Singapore</a> | <a href="#">Indonesia</a> | <a href="#">Thái Lan</a> | <a href="#">Malaysia</a> |
                <a href="#">Việt Nam</a> | <a href="#">Philippines</a> | <a href="#">Brazil</a> | <a href="#">Mexico</a> |
                <a href="#">Colombia</a> | <a href="#">Chile</a> | <a href="#">Đài Loan</a>
            </p>
        </div>
        <div class="footer-middle">
            <ul>
                <li><a href="#">CHÍNH SÁCH BẢO MẬT</a></li>
                <li><a href="#">QUY CHẾ HOẠT ĐỘNG</a></li>
                <li><a href="#">CHÍNH SÁCH VẬN CHUYỂN</a></li>
                <li><a href="#">CHÍNH SÁCH TRẢ HÀNG VÀ HOÀN TIỀN</a></li>
            </ul>
        </div>
        <div class="footer-bottom">
            <p>Công ty TNHH TRUST ME</p>
            <p>
                Địa chỉ: Tầng 4-5-6-8, Tòa nhà Capital Place, số 29 đường Liễu Giai, Phường Ngọc Khánh, Quận Ba Đình, Thành phố Hà Nội, Việt Nam.
                Tổng đài hỗ trợ: 19001221 - Email: <a href="mailto:cskh@hotro.vn">cskh@hotro.vn</a>
            </p>
            <p>
                Chịu Trách Nhiệm Quản Lý Nội Dung: Nguyễn Bùi An Tuấn
            </p>
            <p>
                Mã số doanh nghiệp: 0106773786 do Sở Kế hoạch & Đầu tư TP Hà Nội cấp lần đầu ngày 10/02/2015
            </p>
            <p>© 2015 - Bản quyền thuộc về Công ty TNHH TRUST ME</p>
        </div>
    </footer>
    </div>
</body>
<script src="<?= base_url('js/event.js'); ?>"></script>
<script src="<?= base_url('js/event_user.js'); ?>"></script>

</html>