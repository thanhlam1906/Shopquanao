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
    <link rel="stylesheet" href="<?= base_url('scss/product.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('scss/updateproduct.css'); ?>">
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
                    <li><a href="<?= base_url('/dashboard/them_san_pham'); ?>" class="active"><i class="fa-solid fa-square-pen"></i>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Thêm sản phẩm</a></li>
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
                    <h6>Dashboard -> Thêm sản phẩm</h6>
                    <div class="row">
                        <div class="box">
                            <div class="box-content">
                                <p class="title">THÊM SẢN PHẨM</p>
                                <form action="" method="post" enctype="multipart/form-data">
                                    <input type="text" name="ProductId" placeholder="Mã sản phẩm..."><br>
                                    <input type="text" name="ProductName" placeholder="Tên sản phẩm..."><br>
                                    <input type="text" name="Price" placeholder="Giá sản phẩm..."><br>
                                    <input type="text" name="Sale" id="" placeholder="Sale...">
                                    Size: <input type="checkbox" name="Size[]" value="S">S&nbsp;
                                    <input type="checkbox" name="Size[]" value="M">M&nbsp;
                                    <input type="checkbox" name="Size[]" value="L">L&nbsp;
                                    <input type="checkbox" name="Size[]" value="XL">XL&nbsp;
                                    <input type="checkbox" name="Size[]" value="XXL">XXL <br>
                                    Ảnh sản phẩm: <input type="file" name="fileUpload" id="fileUpload"><br>
                                    <input type="text" name="Detail" id="" placeholder="Mô tả sản phẩm..."><br>
                                    <input type="number" name="Inventory" placeholder="Số lượng..."><br>
                                    <select name="ProductKind" id="">
                                        <option value="">Chọn loại sản phẩm</option>
                                        <option value="Thời trang nam nữ">Thời trang nam nữ</option>
                                        <option value="Thời trang nam">Thời trang nam</option>
                                        <option value="Thời trang nữ">Thời trang nữ</option>
                                        <option value="Điện thoại">Điện thoại</option>
                                        <option value="Đồng hồ">Đồng hồ</option>
                                        <option value="Giày dép">Giày dép</option>
                                        <option value="Thiết bị điện tử">Thiết bị điện tử</option>
                                        <option value="Túi sách">Túi sách</option>
                                    </select><br>
                                    <input type="submit" value="THÊM">
                                </form>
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
</body>

</html>