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
    <link rel="stylesheet" href="<?= base_url('scss/register.css'); ?>">
</head>
<body>
    <div id="main">
        <!-- <div id="header_register">
            <h1>TRUST ME</h1>
            <p>ĐĂNG KÝ</p>
        </div> -->
        <div class="box">
            <img src="/img/logo.png" alt="">
            <form action="" method="post" class="form">
                <p>Đăng ký</p>
                <input type="text" name="email" id="" placeholder="Email..."><br>
                
                <input type="text" name="sdt" id="" placeholder="Số điện thoại..."><br>

                <input type="password" name="mat_khau" id="" placeholder="Mật khẩu..."><br>
                <input type="submit" name="btnRegister" value="TIẾP THEO">
                <p><i style="opacity: 0.7">Bạn đã có tài khoản?&nbsp;</i><b><a href="<?= base_url('dang_nhap') ?>">Đăng nhập</a></b></p>
            </form>
        </div>
    </div>
</body>
</html>