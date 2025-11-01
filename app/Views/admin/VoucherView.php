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
    <link rel="stylesheet" href="<?= base_url('scss/voucher.css'); ?>">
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
                    <li><a href="<?= base_url('/dashboard/voucher'); ?>" class="active"><img src="/img/voucher.png" alt="">&nbsp;&nbsp;&nbsp;Voucher</a></li>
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
                    <h6>Dashboard -> Thêm Voucher</h6>
                    <div class="box">
                        <div class="box-content row">
                            <div class="col-lg-5 update-js">
                                <p class="title">Thêm Voucher</p>
                                <form action="" method="post" class="mt-4">
                                    <input type="text" name="maSP" placeholder="Mã sản phẩm..."><br>
                                    <input type="text" name="Sale" placeholder="Sale..."><br>
                                    <input type="text" name="VoucherDetail" placeholder="Chi tiết Voucher..."><br>
                                    <input type="datetime-local" class="px-3" name="Drought" value="">
                                    <input type="submit" class="mt-4 btn-primary" value="THÊM">
                                </form>
                            </div>
                            <div class="col-lg-7 listVoucher">
                                <p class="title">Danh sách Voucher</p>
                                <div class="boxList">
                                    <div class="row">
                                        <?php if (empty($Vouchers)): ?>
                                            <p class="none">Không có Voucher nào...</p>
                                        <?php else: ?>
                                            <?php foreach ($Vouchers as $Voucher): ?>
                                                <div class="col-lg-6 mt-3">
                                                    <div class="voucher d-flex">
                                                        <div class="v-left d-flex">
                                                            <span class="text-center">
                                                                <img src="/img/voucher.png" alt="">
                                                                <p class="id"><?= $Voucher->VoucherId ?></p>
                                                            </span>
                                                        </div>
                                                        <div class="text">
                                                            <p class="sale">Giảm&nbsp;<?= $Voucher->Sale ?></p>
                                                            <p class="detail"><?= $Voucher->VoucherDetail ?></p>
                                                            <p class="drought"><?= $Voucher->Drought ?></p>
                                                            <a href="<?= base_url('/dashboard/voucher/edit?VoucherId=' . urlencode($Voucher->VoucherId) . '') ?>"
                                                                data-id="<?= $Voucher->VoucherId ?>" data-sale="<?= $Voucher->Sale ?>" 
                                                                data-detail="<?= $Voucher->VoucherDetail ?>" data-drought="<?= $Voucher->Drought ?>" class="btn-update">Sửa</a>
                                                            <a href="<?= base_url('/dashboard/voucher/delete?VoucherId=' . urlencode($Voucher->VoucherId) . '') ?>"
                                                                onclick="return confirm('Bạn có chắc chắn muốn xóa Voucher này?');" class="btn-delete">Xóa</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </b-body>
            <div class="modal-editVoucher">
                <div class="modal-box">
                    <div class="m-header">
                        <h6>Sửa Voucher</h6>
                        <span class="CloseModalEditVoucher"><i class="fa-solid fa-xmark"></i></span>
                    </div>
                    <div class="m-body">
                        <div class="row">
                            <form action="<?= base_url('/dashboard/voucher/update') ?>" method="post" class="mt-4">
                                <input type="text" class="edit-id" name="maSP" placeholder="Mã sản phẩm..." required><br>
                                <input type="text" class="edit-sale" name="Sale" placeholder="Sale..." min="0" required><br>
                                <input type="text" class="edit-detail" name="VoucherDetail" placeholder="Chi tiết Voucher..." required><br>
                                <input type="datetime-local" class="edit-drought" name="Drought" required><br>
                                <button type="submit" class="btn btn-primary">OK</button>
                            </form>
                        </div>
                    </div>
                    <div class="m-footer d-flex justify-content-end">
                        <button class="CloseModalEditVoucher">Close</button>
                    </div>
                </div>
            </div>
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