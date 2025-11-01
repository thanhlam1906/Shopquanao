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
    <link rel="stylesheet" href="<?= base_url('scss/cart.css'); ?>">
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
            <div class="ten-trang mb-4 align-items-center ">
                <div class=" d-flex align-items-center">
                    <img src="/img/logo.png" alt="">
                    <a href="<?= base_url('/trang_chu') ?>">Trust me |&nbsp;</a>
                    <p>Giỏ hàng</p>
                </div>
                <div class="btnBack"><a href="javascript:void(0);" onclick="window.history.back();">QUAY LẠI</a></div>
            </div>
            <div class="ProductList">
                <div class="title">
                    <ul class="d-flex">
                        <li class="check"><input class="checkAll" type="checkbox" name="" id="">&nbsp;&nbsp;&nbsp;Sản Phẩm</li>
                        <li class="price">Đơn Giá</li>
                        <li class="quantity">Số Lượng</li>
                        <li class="sum">Số tiền</li>
                        <li class="action">Thao tác</li>
                    </ul>
                </div>
                <div class="listProduct">
                    <?php if (empty($productCarts)): ?>
                        <p class="none">Không có sản phẩm nào...</p>
                    <?php else: ?>
                        <?php $stt = 0 ?>
                        <?php foreach ($productCarts as $productCart): ?>
                            <?php $stt++ ?>
                            <ul class="d-flex align-items-center">
                                <li class="check d-flex"><input class="checkProduct" type="checkbox" data-id="<?= $productCart->stt ?>" name="" id="">
                                    <p class="name ml-3"><?= $stt ?>.&nbsp;<?= $productCart->ten_san_pham ?>,&nbsp;<span class="size"><?= $productCart->size ?></span></p>
                                </li>
                                <li class="price text-center"><?= number_format($productCart->price, 0, ',', '.') ?>&nbsp;đ</li>
                                <li class="quantity text-center"><?= $productCart->so_luong ?></li>
                                <li class="sum text-center"><?= number_format(($productCart->so_luong * $productCart->price), 0, ',', '.') ?>&nbsp;đ</li>
                                <li class="action text-center">
                                    <a class="delete" href="<?= base_url('/gio_hang/delete?id=' . urlencode($productCart->stt)) ?>"
                                        onclick="return confirm('Bạn có chắc chắn muốn xóa đơn hàng này?');">Xóa</a>&nbsp;&nbsp;&nbsp;&nbsp;
                                    <a class="update" href="" data-name="<?= $productCart->ten_san_pham ?>"
                                        data-id="<?= $productCart->stt ?>" data-size="<?= $productCart->size ?>" data-soluong="<?= $productCart->so_luong ?>">Sửa</a>
                                </li>
                            </ul>
                        <?php endforeach ?>
                    <?php endif; ?>
                    <div class="voucher d-flex align-items-center mt-3">
                        <img src="/img/voucher.png" alt="">
                        <p>Voucher giảm giá đến 10%</p>
                        <a href="" class="openModalVoucher">Xem thêm voucher&nbsp;<i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <div class="ShipPrice d-flex align-items-center mt-3 mb-3">
                        <i class="fa-solid fa-truck-fast"></i>
                        <p>Giảm ₫300.000 phí vận chuyển đơn tối thiểu ₫0; Giảm ₫500.000 phí vận chuyển đơn tối thiểu ₫500.000</p>
                    </div>
                </div>
                <div class="buyNow mt-2">
                    <div class="row-1 d-flex">
                        <img src="/img/voucher.png" alt="">
                        <p>Sử dụng Voucher</p>
                        <a href="" class=openModalUseVoucher>Chọn hoặc nhập mã</a>
                    </div>
                    <div class="row-3">
                        <div class="select d-flex">
                            <input class="checkAll" type="checkbox" name="" id="">
                            <p>Chọn tất cả&nbsp;(<?php if (empty($stt)): ?> <?php else: ?><?= $stt ?><?php endif ?>)</p>
                            <a href="" class="deleteSelected">Xóa</a>
                        </div>
                        <div class="buy d-flex justify-content-end">
                            <script>
                                var saleValue = "<?= $sale ?>";
                            </script>
                            <?php if (empty($sale)): ?>
                                <p>Tổng thanh toán:&nbsp;<b class="totalSum"></b></p>
                                <a href="" class="buySelected">Mua Hàng</a>
                            <?php else: ?>
                                <p>Tổng thanh toán:</span>&nbsp;<b class="totalSum"></b>&nbsp;&nbsp;<span class="sale">-<?= $sale ?></p>
                                <a href="" class="buySelected">Mua Hàng</a>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-update">
            <div class="modal-box">
                <div class="modal-header">
                    <h5>Sửa Đơn Hàng</h5>
                    <span class="btn-Close">&times;</span>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('/gio_hang/update') ?>" method="post">
                        <input type="hidden" id="id-input" name="id" value="">
                        <p class="mb-3">Tên sản phẩm: <b class="ten-sp"></b></p>
                        <p class="mb-3">Size:
                            <select name="product_size" id="">
                                <option value="" class="size"></option>
                                <option value="S">S</option>
                                <option value="M">M</option>
                                <option value="L">L</option>
                                <option value="XL">XL</option>
                                <option value="XXL">XXL</option>
                            </select>
                        </p>
                        <p class="Amount mb-3">Số lượng:
                            <input type="number" id="quantity" name="quantity" value="0" min="0" max="" required>
                        </p>
                        <input class="save" type="submit" value="Lưu">
                    </form>
                </div>
                <div class="footer d-flex justify-content-end">
                    <button class="btn-Close">Close</button>
                </div>
            </div>
        </div>
        <div class="modal-voucher">
            <div class="modal-box">
                <div class="m-header">
                    <h6>Danh sách Voucher</h6>
                    <span class="btnClose"><i class="fa-solid fa-xmark"></i></span>
                </div>
                <div class="m-body">
                    <div class="row">
                        <?php if (empty($vouchers)): ?>
                            <p class="none">Không có Voucher nào...</p>
                        <?php else: ?>
                            <?php foreach ($vouchers as $voucher): ?>
                                <div class="col-lg-6 mt-3">
                                    <div class="voucher d-flex">
                                        <div class="v-left d-flex">
                                            <span class="text-center">
                                                <img src="/img/voucher.png" alt="">
                                                <p class="id"><?= $voucher->VoucherId ?></p>
                                            </span>
                                        </div>
                                        <div class="text">
                                            <p class="sale">Giảm&nbsp;<?= $voucher->Sale ?></p>
                                            <p class="detail"><?= $voucher->VoucherDetail ?></p>
                                            <p class="drought"><?= $voucher->Drought ?></p>
                                            <a href="<?= base_url('/gio_hang/save_voucher?VoucherId=' . urlencode($voucher->VoucherId)) ?>" class="btn-save btn-primary">Lưu</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="m-footer d-flex justify-content-end">
                    <button class="btnClose">Close</button>
                </div>
            </div>
        </div>
        <div class="modal-UseVoucher">
            <div class="modal-box">
                <div class="m-header">
                    <h6>Danh sách Voucher</h6>
                    <span class="CloseModal"><i class="fa-solid fa-xmark"></i></span>
                </div>
                <div class="m-body">
                    <div class="row">
                        <?php if (empty($useVouchers)): ?>
                            <p class="none">Không có Voucher nào...</p>
                        <?php else: ?>
                            <?php foreach ($useVouchers as $useVoucher): ?>
                                <div class="col-lg-6 mt-3">
                                    <div class="voucher d-flex">
                                        <div class="v-left d-flex">
                                            <span class="text-center">
                                                <img src="/img/voucher.png" alt="">
                                                <p class="id"><?= $useVoucher->VoucherId ?></p>
                                            </span>
                                        </div>
                                        <div class="text">
                                            <p class="sale">Giảm&nbsp;<?= $useVoucher->Sale ?></p>
                                            <p class="detail"><?= $useVoucher->VoucherDetail ?></p>
                                            <p class="drought"><?= $useVoucher->Drought ?></p>
                                            <a href="<?= base_url('/gio_hang?VoucherId=' . urlencode($useVoucher->VoucherId) . '') ?>" class="btn-use">Sử dụng</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="m-footer d-flex justify-content-end">
                    <button class="CloseModal">Close</button>
                </div>
            </div>
        </div>
        <footer class="footer mt-3">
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
<script>
    const deleteSelectUrl = "<?= base_url('/gio_hang/delete_select') ?>";
    const buySelectedUrl = "<?= base_url('/gio_hang/buy_select') ?>";
</script>
<script src="<?= base_url('js/event.js'); ?>"></script>

</html>