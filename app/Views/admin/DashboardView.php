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
</head>

<body>
    <div id="main">
        <div id="mega-menu">
            <div class="head-menu d-flex align-items-center">
                <img src="./img/logo.png" alt="">
                <h6>Trust Me</h6>
            </div>
            <div class="body-menu">
                <p class="title">MENU</p>
                <ul class="list-menu">
                    <li><a href="<?= base_url('/dashboard'); ?>" class="active"><i class="fa-solid fa-house"></i>&nbsp;&nbsp;&nbsp;&nbsp;Dashboard</a></li>
                </ul>
                <p class="title">PAGE</p>
                <ul class="list-menu">
                    <li><a href="<?= base_url('/dashboard/danh_sach_san_pham'); ?>"><i class="fa-regular fa-rectangle-list"></i>&nbsp;&nbsp;&nbsp;&nbsp;Danh sách sản phẩm</a></li>
                    <li><a href="<?= base_url('/dashboard/them_san_pham'); ?>"><i class="fa-solid fa-square-pen"></i>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Thêm sản phẩm</a></li>
                    <li><a href="<?= base_url('/dashboard/voucher'); ?>"><img src="/img/voucher.png" alt="">&nbsp;&nbsp;&nbsp;Voucher</a></li>
                    <li><a href="<?= base_url('/dashboard/thong_ke'); ?>"><i class="fa-solid fa-clipboard-list"></i>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Thống kê</a></li>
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
                <div class="content container-fluid">
                    <h6>Dashboard</h6>
                    <div class="row">
                        <div class="col-lg-3 statistical">
                            <div class="box">
                                <div class="p-3">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <h3 class="SoThongKe xanh">
                                                <p>
                                                    <?php $so_luong = 0 ?>
                                                    <?php foreach ($productBuys as $productBuy): ?>
                                                        <?php $so_luong += $productBuy->so_luong ?>
                                                    <?php endforeach ?>
                                                    <?= $so_luong ?>
                                                </p>
                                            </h3><br>
                                        </div>
                                        <div class="col-lg-6 text-center">
                                            <div class="progress">
                                                <div class="progress-bar progress-bar-striped bg-success"
                                                    role="progressbar"
                                                    style="width: <?= min(($so_luong / 800) * 100, 100) ?>%;"
                                                    aria-valuenow="<?= $so_luong ?>"
                                                    aria-valuemin="0"
                                                    aria-valuemax="100">
                                                </div>
                                            </div>
                                            <p class="chi-tieu">(<?= $so_luong ?> / 800)</p>
                                        </div>
                                    </div>
                                    <p class="text">Tổng số lượng sản phẩm đã bán</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 statistical">
                            <div class="box">
                                <div class="p-3">
                                    <div class="row">
                                        <div class="col-lg-9">
                                            <h3 class="SoThongKe do">
                                                <?php $doanh_thu = 0 ?>
                                                <?php foreach ($productBuys as $productBuy): ?>
                                                    <?php $doanh_thu += $productBuy->so_luong * $productBuy->price ?>
                                                <?php endforeach ?>
                                                <?= number_format(($doanh_thu), 0, ',', '.') ?>&nbsp;<span style="font-size: 14px;">VND</span>
                                            </h3>
                                            <p class="kind mb-3">Doanh Thu</p>
                                        </div>
                                        <div class="col-lg-3 text-center d-flex justify-content-center">
                                            <p style="font-size: 25px; margin-top: -5px">💰</p>
                                        </div>
                                    </div>
                                    <p class="text"><span class="do"><i class="fa-solid fa-arrow-down"></i>&nbsp;5%</span>&nbsp;&nbsp;&nbsp;since last week</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 statistical">
                            <div class="box">
                                <div class="p-3">
                                    <div class="row">
                                        <div class="col-lg-9">
                                            <h4 class="SoThongKe xanh">106</h4>
                                            <p class="kind">Khách hàng</p>
                                        </div>
                                        <div class="col-lg-3 text-center d-flex justify-content-center"><i class="fa-solid fa-user" style="font-size: 22px; margin-top: 5px"></i></div>
                                    </div>
                                    <p class="text"><span style="color: rgba(52, 195, 143, 1);"><i class="fa-solid fa-arrow-up"></i>&nbsp;0.82&nbsp;%</span>&nbsp;&nbsp;since last week</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 statistical">
                            <div class="box">
                                <div class="p-3">
                                    <div class="row">
                                        <div class="col-lg-9">
                                            <h3 class="mb-0 do" style="font-weight:500; margin-top: -2px">0&nbsp;<span style="font-size: 14px;">%</span></h3>
                                            <p class="kind">Tỉ lệ hoàn trả hàng</p>
                                        </div>
                                        <div class="col-lg-3 text-center">
                                            <p style="font-size: 25px; margin-top: -3px">📊</p>
                                        </div>
                                    </div>
                                    <p class="text">Uy tín đến từng sản phẩm ✅</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-lg-8 top-list">
                            <div class="box">
                                <div class="row">
                                    <div class="col-lg-6 top-user">
                                        <div class="pt-3 pl-3 pb-3">
                                            <h6 class="title">Top khách hàng</h6>
                                            <div class="user-list">
                                                <?php if (empty($users)): ?>
                                                    <p class="none">Không có khách hàng nào...</p>
                                                <?php else: ?>
                                                    <?php $stt = 1 ?>
                                                    <?php foreach ($users as $user): ?>
                                                        <div class="user d-flex justify-content-between">
                                                            <p class="stt"><?= $stt++ ?></p>
                                                            <?php if (empty($user->anh)): ?>
                                                                <img src="./img/anh_user.jpg" alt="">
                                                            <?php else: ?>
                                                                <img src="<?= base_url($user->anh) ?>" alt="">
                                                            <?php endif; ?>

                                                            <?php if (empty($user->ten_tai_khoan)): ?>
                                                                <p class="name" title="<?= $user->email ?>"><?= $user->email ?></p>
                                                            <?php else: ?>
                                                                <p class="name" title="<?= $user->ten_tai_khoan ?>"><?= $user->ten_tai_khoan ?></p>
                                                            <?php endif; ?>

                                                            <p class="money"><?= number_format($userMoneys[$user->email] ?? 0, 0, ',', '.') ?> VND</p>
                                                        </div>
                                                    <?php endforeach ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 top-selling-product">
                                        <div class="pt-3 pr-3">
                                            <div class="head d-flex justify-content-between align-item-center">
                                                <h6 class="title mb-0">Top Selling Products</h6>
                                                <div class="dropdown">
                                                    <a class="dropdown-toggle" href="#" id="dropdownMenuButton1" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <span class="fw-semibold">Sắp xếp theo:</span>
                                                        <span class="text-muted">Năm <i class="mdi mdi-chevron-down ms-1"></i></span>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton1">
                                                        <a class="dropdown-item" href="#">Tháng</a>
                                                        <a class="dropdown-item" href="#">Năm</a>
                                                        <a class="dropdown-item" href="#">Tuần</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="product_top">
                                                <div class="product d-flex justify-content-between">
                                                    <ul>
                                                        <?php if (empty($products)): ?>
                                                            <p class="none">Không có sản phẩm nào...</p>
                                                        <?php else: ?>
                                                            <?php
                                                            $stt = 0;
                                                            $colors = ['bg-success', 'bg-info', 'bg-warning', 'bg-danger', 'bg-primary']; // Mảng màu
                                                            ?>
                                                            <ul>
                                                                <?php foreach ($products as $product): ?>
                                                                    <?php
                                                                    $soLuongTon = $productQuantity[$product['ProductId']];
                                                                    $soLuongBan = $productQuantitySell[$product['ProductId']];
                                                                    $tongSoLuong = $soLuongTon + $soLuongBan; // Tổng số lượng
                                                                    $progressWidth = ($tongSoLuong > 0) ? ($soLuongBan / $tongSoLuong) * 100 : 0; // Tránh chia cho 0
                                                                    $color = $colors[$stt % count($colors)]; // Chọn màu theo vòng lặp

                                                                    ?>
                                                                    <li>
                                                                        <p class="name"><?= htmlspecialchars($product['ProductName']) ?></p>
                                                                        <div class="progress">
                                                                            <div class="progress-bar progress-bar-striped <?= $color ?>"
                                                                                role="progressbar"
                                                                                style="width: <?= $progressWidth ?>%;"
                                                                                aria-valuenow="<?= $soLuongBan ?>"
                                                                                aria-valuemin="0"
                                                                                aria-valuemax="<?= $tongSoLuong ?>">
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                    <?php $stt++; ?>
                                                                <?php endforeach; ?>
                                                            </ul>
                                                        <?php endif; ?>

                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 recent-activity">
                            <div class="box">
                                <img src="/img/banner.png" alt="">
                                <div class="box-content p-3">
                                    <h6>Nguồn xã hội</h6>
                                    <div class="row">
                                        <div class="col-4">
                                            <div class="social-source text-center mt-2">
                                                <div class="avatar-xs mx-auto mb-3">
                                                    <img src="./img/facebook.png" alt="">
                                                </div>
                                                <h6 class="font-size-15" _msttexthash="110734" _msthash="303">Facebook</h6>
                                                <p class="text-muted mb-0" _msttexthash="179153" _msthash="304">125 bán hàng</p>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="social-source text-center mt-2">
                                                <div class="avatar-xs mx-auto mb-3">
                                                    <img src="./img/twitter.png" alt="">
                                                </div>
                                                <h6 class="font-size-15" _msttexthash="98995" _msthash="305">Twitter</h6>
                                                <p class="text-muted mb-0" _msttexthash="178698" _msthash="306">112 bán hàng</p>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="social-source text-center mt-2">
                                                <div class="avatar-xs mx-auto mb-3">
                                                    <img src="./img/instagram.png" alt="">
                                                </div>
                                                <h6 class="font-size-15" _msttexthash="134732" _msthash="307">Instagram</h6>
                                                <p class="text-muted mb-0" _msttexthash="174668" _msthash="308">104 Bán hàng</p>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="text">Tìm hiểu thêm&nbsp;<i class="fa-solid fa-arrow-right"></i></p>
                                </div>
                            </div>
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
    <script src="<?= base_url('js/dashboard.js'); ?>"></script>
    <script>
        var target = <?= $so_luong ?>;
    </script>
</body>

</html>