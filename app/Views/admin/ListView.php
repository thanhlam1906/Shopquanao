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
                    <li><a href="<?= base_url('/dashboard/danh_sach_san_pham'); ?>" class="active"><i class="fa-regular fa-rectangle-list"></i>&nbsp;&nbsp;&nbsp;&nbsp;Danh sách sản phẩm</a></li>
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
                    <h6>Dashboard -> Danh sách sản phẩm</h6>
                    <div class="row list-product">
                        <div class="table-list">
                            <?php if (empty($products)): ?>
                                <p class="none">Không có sản phẩm nào...</p>
                            <?php else: ?>
                                <table>
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width:60px">ID</th>
                                            <th class="text-center" style="width:100px">Tên sản phẩm</th>
                                            <th class="text-center" style="width:120px">Ảnh sản phẩm</th>
                                            <th class="text-center" style="width:100px">Giá</th>
                                            <th class="text-center" style="width:100px">Sale</th>
                                            <th class="text-center" style="width:200px">Mô tả sản phẩm</th>
                                            <th class="text-center" style="width:60px">Đã bán</th>
                                            <th class="text-center" style="width:100px">Loại sản phẩm</th>
                                            <th class="text-center" style="width:60px">Hành động</th>
                                        </tr>
                                    </thead>
                                    <?php foreach ($products as $product): ?>
                                        <tbody>
                                            <tr>
                                                <td class="text-center id-sanpham"><b><?= ($product['ProductId']) ?></b></td>
                                                <td class="text-center ten-sanpham"><?= ($product['ProductName']) ?></td>
                                                <td class="text-center anh-sanpham"><img src="<?= base_url(($product['Image'])) ?>" alt="Ảnh sản phẩm"></td>
                                                <td class="text-center gia-sanpham"><span><?= number_format($product['Price'], 0, ',', '.'); ?></span> đ</td>
                                                <td class="text-center sale">Giảm&nbsp;<?= ($product['Sale']); ?></td>
                                                <td class="text-justify mota-sanpham"><?= ($product['Detail']); ?></td>
                                                <td class="text-center"><?= ($product['QuantitySell']); ?></td>
                                                <td class="text-center loai-sanpham"><?= ($product['ProductKind']); ?></td>
                                                <td class="text-center">
                                                    <a class="btnUpdate xanh" href="<?= base_url('/dashboard/edit?id=' . urlencode($product['ProductId'])) ?>">Sửa
                                                        &nbsp;&nbsp;<i class="fa-solid fa-pen"></i></a><br>
                                                    <a class="btnDelete do" href="<?= base_url('/dashboard/delete?id=' . urlencode($product['ProductId'])) ?>"
                                                    onclick="return confirm('Bạn có chắc chắn muốn xóa đơn hàng này?');">Xóa&nbsp;&nbsp;<i class="fa-solid fa-trash-can"></i></a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    <?php endforeach; ?>
                                </table>
                            <?php endif; ?>
                        </div>
                        <div class="btnThem">
                            <a href="<?= base_url('/dashboard/them_san_pham'); ?>" class="btn-info">Thêm Sản Phẩm</a>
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