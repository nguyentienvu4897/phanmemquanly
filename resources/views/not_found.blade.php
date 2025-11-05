<!DOCTYPE html>

<html lang="en-us" class="no-js">

	<head>
		<meta charset="utf-8">
		<title>Không có quyền truy cập</title>
		<meta name="description" content="Không tìm thấy trang">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- Favicon -->
        <link rel="shortcut icon" href="img/favicon.ico">
        <link rel="stylesheet" type="text/css" href="{{ asset('lib/bootstrap/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" type="text/css" href="{{ asset('css/404.css') }}"/>
	</head>
	<body>
        <div class="image"></div>
        <!-- Your logo on the top left -->
        <a href="/" class="logo-link" title="Quay về trang chủ">
            <img src="{{ asset('images/logo/tanphat-logo.png') }}" width="200" class="logo" alt="Tân Phát" />
        </a>
        <div class="content">
            <div class="content-box">
                <div class="big-content">
                    <!-- Main squares for the content logo in the background -->
                    <div class="list-square">
                        <span class="square"></span>
                        <span class="square"></span>
                        <span class="square"></span>
                    </div>
                    <!-- Main lines for the content logo in the background -->
                    <div class="list-line">
                        <span class="line"></span>
                        <span class="line"></span>
                        <span class="line"></span>
                        <span class="line"></span>
                        <span class="line"></span>
                        <span class="line"></span>
                    </div>
                    <!-- The animated searching tool -->
                    <i class="fa fa-search" aria-hidden="true"></i>
                    <!-- div clearing the float -->
                    <div class="clear"></div>
                </div>
                <!-- Your text -->
                <h1>Bạn không có quyền truy cập vào chức năng này !</h1>
                <p>Liên hệ Quản trị hệ thống để tìm hiểu thêm.<br>
                    Vui lòng ấn nút quay lại hoặc truy cập những đường dẫn trên Menu.</p>
            </div>
        </div>

        <footer class="light">
            <ul>
                <li><a href="/">Trang chủ</a></li>

                <li><a href="{{ route('quotationIndex') }}">Báo giá</a></li>

                <li><a href="{{ route('quotationIndex') }}">Hợp đồng</a></li>

                <li><a href="{{ route('quotationIndex') }}">Quản lý tài khoản</a></li>

                <li><a href="#"><i class="fa fa-facebook"></i></a></li>

                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
            </ul>

        </footer>
        <script type="text/javascript" src="{{ asset('lib/jquery/js/jquery.min.js') }}"></script>
        <script type="text/javascript" src="{{ asset('lib/popper.js/js/popper.min.js') }}"></script>
        <script type="text/javascript" src="{{ asset('lib/bootstrap/js/bootstrap.min.js') }}"></script>

    </body>

</html>
