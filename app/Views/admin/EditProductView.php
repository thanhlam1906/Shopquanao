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
    <link rel="stylesheet" href="<?= base_url('scss/edit.css'); ?>">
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
                <div class="box">
                    <div class="box-content">
                        <?php if (empty($data)): ?>
                            <p class="none">Không có sản phẩm nào...</p>
                        <?php else: ?>
                            <p class="title">SỬA SẢN PHẨM</p>
                            <form action="" method="post" enctype="multipart/form-data">
                                <p class="d-flex justify-content-between id"><b>Mã sản phẩm:</b> &nbsp;<input name="id" type="text" value="<?= $data['id'] ?>"></p>
                                <p class="d-flex justify-content-between name"><b>Tên sản phẩm:</b> &nbsp;<input name="name" type="text" value="<?= $data['name'] ?>"></p>
                                <p class="d-flex justify-content-between img">
                                    <b>Ảnh sản phẩm: <img src="<?= base_url($data['img']) ?>" alt="">
                                    <input type="file" name="fileUpload_anh" id="fileUpload_anh" accept=".jpg, .png, .webp">
                                    <a href="#" class="btn mt-3 select-anh-user" onclick="document.getElementById('fileUpload_anh').click(); return false;">Thay đổi</a></b>&nbsp;
                                </p>
                                <p class="d-flex justify-content-between size">
                                    <b>Size:
                                        <select name="size" id="sizeSelect">
                                            <?php
                                            $defaultSizes = ['S', 'M', 'L', 'XL', 'XXL']; // Danh sách size mặc định
                                            foreach ($defaultSizes as $size): ?>
                                                <option value="<?= esc($size) ?>"><?= esc($size) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </b>&nbsp;
                                </p>
                                <p class="d-flex justify-content-between price"><b>Giá (VND):</b> &nbsp;<input name="price" type="text" value="<?= $data['price'] ?> "></p>
                                <p class="d-flex justify-content-between sale"><b>Sale:</b> &nbsp;<input name="sale" type="text" value="<?= $data['sale'] ?>"></p>
                                <p class="d-flex justify-content-between detail"><b>Mô tả:</b> &nbsp;<input name="detail" type="text" value="<?= $data['detail'] ?>"></p>
                                <p class="d-flex justify-content-between inventory"><b>Tồn kho:</b> &nbsp;<input id="inventoryInput" name="inventory" type="text" readonly></p>
                                <p class="d-flex justify-content-between product-kind"><b>Loại sản phẩm:</b> &nbsp;<input name="loai-sp" type="text" value="<?= $data['product_kind'] ?>"></p>
                                <div class="group-btn"><a href="javascript:void(0);" class="btn btn-primary btnQuayLai" onclick="window.history.back();">QUAY LẠI</a>
                                    <input type="submit" class="btn btn-warning ml-3" value="Sửa" name="btnUpdate">
                                </div>
                            </form>
                        <?php endif; ?>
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
    <script>
        const inventoryData = <?= json_encode($inventoryLists) ?>;
    </script>
    <script src="<?= base_url('js/event.js'); ?>"></script>
    <script src="<?= base_url('js/edit_product.js'); ?>"></script>

</body>

</html>