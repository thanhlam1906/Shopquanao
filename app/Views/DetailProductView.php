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
    <link rel="stylesheet" href="<?= base_url('fontawesome-free-6.4.2-web/fontawesome-free-6.4.2-web/css/all.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('scss/product.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('scss/detail.css'); ?>">
    <style>
        .disabled {
            opacity: 0.5;
            pointer-events: none;
            cursor: not-allowed;
        }
    </style>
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
        <div id="body">
            <div class="slide container px-0">
                <div class="row">
                    <div class="carousel col-lg-8" data-ride="carousel">
                        <ul class="carousel-indicators">
                            <li data-target="#demo" data-slide-to=""></li>
                            <li data-target="#demo" data-slide-to=""></li>
                            <li data-target="#demo" data-slide-to=""></li>
                        </ul>

                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="/img/slide/anh1.png" alt="Los Angeles">
                            </div>
                            <div class="carousel-item">
                                <img src="/img/slide/anh2.png" alt="Chicago">
                            </div>
                            <div class="carousel-item">
                                <img src="/img/slide/anh3.png" alt="New York">
                            </div>
                        </div>
                    </div>
                    <div class="image col-lg-4">
                        <img src="/img/slide/anh4.png" alt="">
                        <img src="/img/slide/anh5.png" alt="">
                    </div>
                </div>
            </div>
            <div class="product-list container px-0 mt-3">
                <div class="row">
                    <div class="col-lg-9 col-left">
                        <p class="title">CHI TIẾT SẢN PHẨM</p>
                        <div class="box-detail">
                            <div class="row">
                                <div class="col-lg-4 image">
                                    <div class="text-center group">
                                        <img src="<?= base_url($product_image) ?>" alt="">
                                        <p>Chia sẻ: <img src="/img/share/facebook.png" alt="">
                                            <img src="/img/share/messenger.png" alt="">
                                            <img src="/img/share/instagram.png" alt="">
                                        </p>
                                        <div class="btnBack container px-0 mt-4"><a href="javascript:void(0);" onclick="window.location.href='/tat_ca_san_pham';">QUAY LẠI</a></div>
                                    </div>
                                </div>
                                <div class="col-lg-8 content mt-5">
                                    <form action="/chi_tiet_san_pham/update" method="get">
                                        <p class="ProductName mb-3">Tên sản phẩm: <b><?= $product_name ?></b></p>
                                        <p class="ProductId mb-3">Mã sản phẩm: <b><?= $product_id ?></b></p>
                                        <p class="Price mb-3"><?= $product_price ?>&nbsp;<span>đ&nbsp;&nbsp;&nbsp;<em>-&nbsp;<?= $product_sale ?></em></span></p>
                                        <p class="Size mb-3">Size:
                                            <select name="size" required>
                                                <?php if (isset($product_sizes) && is_array($product_sizes)): ?>
                                                    <?php foreach ($product_sizes as $size): ?>
                                                        <option value="<?= esc($size['size']) ?>">
                                                            <?= esc($size['size']) ?> (Tồn kho: <?= esc($size['inventory']) ?>)
                                                        </option>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <option value="">Không có size khả dụng</option>
                                                <?php endif; ?>
                                            </select>
                                        </p>
                                        <p class="Detail mb-3">Mô tả: <?= esc($product_detail) ?></p>
                                        <p class="ProductKind mb-3">Loại sản phẩm: <?= $product_productKind ?></p>
                                        <p class="QuantitySell mb-3">Đã bán: <?= $size['quantitySell'] ?></p>
                                        <p class="Amount mb-5">Số lượng:
                                            <input type="number" id="quantity" name="quantity" value="0" min="0" max="<?= $size['inventory'] ?>" required>
                                        </p>
                                        <input type="hidden" name="ProductId" value="<?= htmlspecialchars($product_id) ?>"><input type="submit" class="basket disabled" value="Thêm Vào Giỏ Hàng" name="btnUpdateCart">
                                        <input type="submit" class="BuyNow disabled" value="Mua Hàng" name="btnBuy" formaction="/chi_tiet_san_pham/buy">
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="row">

                        </div>
                    </div>
                    <div class="col-lg-3 col-right">
                        <div class="list">
                            <p class="title">DANH MỤC</p>
                            <ul>
                                <a href="">
                                    <li><img src="/img/product/anh1.jpg" alt=""></li>
                                </a>
                                <a href="">
                                    <li><img src="/img/product/anh2.jpg" alt=""></li>
                                </a>
                                <a href="">
                                    <li><img src="/img/product/anh3.jpg" alt=""></li>
                                </a>
                                <a href="">
                                    <li><img src="/img/product/anh4.jpg" alt=""></li>
                                </a>
                                <a href="">
                                    <li><img src="/img/product/anh5.jpg" alt=""></li>
                                </a>
                                <a href="">
                                    <li><img src="/img/product/anh6.jpg" alt=""></li>
                                </a>
                                <a href="">
                                    <li><img src="/img/product/anh7.jpg" alt=""></li>
                                </a>
                            </ul>
                        </div>
                    </div>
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
<script src="<?= base_url('js/event.js'); ?>"></script>

</html>