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
    <link rel="stylesheet" href="<?= base_url('scss/detail_order.css'); ?>">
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
                <div class="group-btn">
                    <a href="" class="btn btnAll">Tất cả</a>
                    <a href="" class="btn btnChoDuyet">Chờ duyệt</a>
                    <a href="" class="btn btnChoThanhToan">Chờ thanh toán</a>
                    <a href="" class="btn btnDaThanhToan">Đã thanh toán</a>
                    <a href="" class="btn btnHoanThanh">Hoàn thành</a>
                    <a href="javascript:void(0);" class="btn btnQuayLai" onclick="window.history.back()"><i class="fa-solid fa-circle-arrow-left"></i>&nbsp;Quay lại</a>
                </div>
                <div class="detail-order">
                    <p>Chi tiết đơn hàng #<span><?= $ma_don_hang ?></span></p>
                    <div class="d-flex">
                        <div class="list-order">
                            <?php $tong_tien = 0; ?>
                            <?php if (empty($productBuys)): ?>
                                <p class="none">Không có sản phẩm nào...</p>
                            <?php else: ?>
                                <table>
                                    <thead>
                                        <tr>
                                            <th class="text-left" style="width:15%"></th>
                                            <th class="text-center" style="width:30%">Tên sản phẩm</th>
                                            <th class="text-center" style="width:10%">Size</th>
                                            <th class="text-center" style="width:20%">Đơn giá</th>
                                            <th class="text-center" style="width:10%">Số lượng</th>
                                            <th class="text-right" style="width:15%">Tổng tiền</th>
                                        </tr>
                                    </thead>
                                    <?php foreach ($productBuys as $productBuy): ?>
                                        <tbody>
                                            <tr>
                                                <td class="text-left anh-san-pham"><img src="<?= base_url($productBuy->anh_san_pham) ?>" alt=""></td>
                                                <td class="text-center name"><?= $productBuy->ten_san_pham ?></td>
                                                <td class="text-center size"><?= $productBuy->size ?></td>
                                                <td class="text-center price"><?= number_format($productBuy->price, 0, ',', '.'); ?>&nbsp;đ</td>
                                                <td class="text-center quantity"><?= $productBuy->so_luong ?></td>
                                                <td class="text-right sum"><?= number_format($productBuy->price * $productBuy->so_luong, 0, ',', '.'); ?> đ</td>
                                            </tr>
                                        </tbody>
                                        <?php $tong_tien += $productBuy->price * $productBuy->so_luong; ?>
                                    <?php endforeach; ?>
                                </table>
                            <?php endif; ?>
                            <div class="pay">
                                <p><span class="text">Tổng tiền hàng: </span><span class="money"><?= number_format($tong_tien, 0, ',', '.'); ?>&nbsp;đ</span< /p>
                                        <p class="ship"><span class="text">Phí vận chuyển: </span><span class="money">31.000&nbsp;đ</span> </p>
                                        <p><span class="text">Tổng tiền thanh toán:</span> <span class="money"> <?= number_format($tong_tien + 31000, 0, ',', '.'); ?>&nbsp;đ</span></p>
                            </div>
                            <div class="delivery d-flex">
                                <p>Phương thức vận chuyển</p>
                                <p><img src="/img/share/delivery.png" alt="">&nbsp;&nbsp;Giao hàng tiết kiệm</p>
                            </div>
                            <div class="status d-flex">
                                <p>Trạng thái đơn hàng</p>
                                <?php if (empty($order)): ?>
                                <?php else: ?>
                                    <?php if ($order->trang_thai_don_hang === 'Chờ duyệt') { ?>
                                        <div>
                                            <a href="<?= base_url('/dashboard/thong_ke/duyet?id=' . urlencode($order->ma_don_hang)) ?>" class="btn btn-success btn-sm">Duyệt</a>
                                            <a href="<?= base_url('/dashboard/thong_ke/khong_duyet?id=' . urlencode($order->ma_don_hang)) ?>" class="btn btn-danger btn-sm">Không duyệt</a>
                                        </div>
                                    <?php } elseif ($order->trang_thai_don_hang === 'Đã duyệt, chờ thanh toán') { ?>
                                        <span class="badge xanh-nhat">Đã duyệt, chờ thanh toán</span>
                                    <?php } elseif ($order->trang_thai_don_hang === 'Đã duyệt, đã thanh toán') { ?>
                                        <span class="badge xanh">Đã duyệt, đã thanh toán</span>
                                    <?php } elseif ($order->trang_thai_don_hang === 'Không duyệt') { ?>
                                        <span class="badge do">Không duyệt</span>
                                    <?php } elseif ($order->trang_thai_don_hang === 'Hoàn thành') { ?>
                                        <span class="badge">Hoàn thành</span>
                                    <?php } ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="detail">
                            <p>Thông tin đơn hàng</p>
                            <!-- Code chèn vào ở đây -->
                            <div class="order-info-container">
                                <div class="info-row">
                                    <div class="info-label">Mã đơn hàng:</div>
                                    <div class="info-value">#<span style="color: #029aff;font-weight:500"><?= $ma_don_hang ?></span><br>(SS011514.MNT1 K5 <?= random_int(1000000, 9999999); ?>)</div>
                                </div>

                                <div class="info-row">
                                    <div class="info-label">Trạng thái:</div>
                                    <div class="info-value"><span class="status-badge">
                                            <?php if (empty($order)): ?>
                                            <?php else: ?>
                                                <?php if ($order->trang_thai_don_hang === 'Chờ duyệt') { ?>
                                                    <span class="badge" style="color: #f0ad4e;">Chờ duyệt</span>
                                                <?php } elseif ($order->trang_thai_don_hang === 'Đã duyệt, chờ thanh toán') { ?>
                                                    <span class="badge" style="color: #027699;">Đã duyệt, chờ thanh toán</span>
                                                <?php } elseif ($order->trang_thai_don_hang === 'Đã duyệt, đã thanh toán') { ?>
                                                    <span class="badge" style="color: #029aff;">Đã duyệt, đã thanh toán</span>
                                                <?php } elseif ($order->trang_thai_don_hang === 'Không duyệt') { ?>
                                                    <span class="badge" style="color: #dc3545;">Không duyệt</span>
                                                <?php } elseif ($order->trang_thai_don_hang === 'Hoàn thành') { ?>
                                                    <span class="badge" style="color: #28a745;">Hoàn thành</span>
                                                <?php } ?>
                                            <?php endif; ?>
                                        </span></div>
                                </div>

                                <div class="info-row">
                                    <div class="info-label">Ngày tạo đơn:</div>
                                    <div class="info-value"><?= $order->ngay_tao_don ?></div>
                                </div>

                                <div class="section-header">Khách hàng</div>

                                <div class="info-row">
                                    <div class="info-label">Họ tên:</div>
                                    <div class="info-value"><?= $order->ho_ten_khach_hang ?></div>
                                </div>

                                <div class="info-row">
                                    <div class="info-label">Email:</div>
                                    <div class="info-value"><?= $order->id_khach_hang ?></div>
                                </div>

                                <div class="info-row">
                                    <div class="info-label">Số điện thoại:</div>
                                    <div class="info-value"><?= $account->so_dien_thoai ?></div>
                                </div>

                                <div class="section-header">Địa chỉ giao hàng</div>

                                <div class="info-row">
                                    <div class="info-label">Thành phố:</div>
                                    <div class="info-value">Thành phố Hà Nội</div>
                                </div>

                                <div class="info-row">
                                    <div class="info-label">Quận/huyện:</div>
                                    <div class="info-value">Huyện Hoài Đức</div>
                                </div>

                                <div class="info-row">
                                    <div class="info-label">Xã/Phường/Thị trấn:</div>
                                    <div class="info-value">Xã Kim Chung</div>
                                </div>

                                <div class="info-row">
                                    <div class="info-label">Địa chỉ:</div>
                                    <div class="info-value">Tòa CT1, chung cư Newtatco, Lai Xá, Kim Chung, Hoài Đức</div>
                                </div>

                                <div class="section-header">Ghi chú</div>
                                <textarea placeholder="Ghi chú"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </b-body>
        </div>
    </div>
    <script src="<?= base_url('js/event.js'); ?>"></script>
</body>

</html>