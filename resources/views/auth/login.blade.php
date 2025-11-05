@extends('layouts.app')

@section('title')
    Đăng nhập
@endsection

@section('content')
    <section class="login login-page p-fixed d-flex text-center bg-primary common-img-bg">
        <!-- Container-fluid starts -->
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <!-- Authentication card start -->
                    <div class="login-card card-block auth-body">
                        <form class="md-float-material" action="{{ route('dangnhap') }}" method="POST">
                            @csrf
                            <div class="text-center">
                                <img src="{{ asset('images/logo/tanphat-logo.png') }}" alt="logo.png" style="max-width: 180px">
                            </div>
                            <div class="auth-box">
                                {{-- <div class="row m-b-20">
                                    <div class="col-md-12">
                                        <h3 class="text-left txt-primary">Đăng nhập hệ thống</h3>
                                    </div>
                                </div>
                                <hr/> --}}
                                <div class="form-group">
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="Địa chỉ email">

                                    <span class="md-line"></span>
                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <input type="password" class="form-control  @error('password') is-invalid @enderror" name="password" placeholder="Password">
                                    <span class="md-line"></span>
                                    @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="row m-t-25 text-left">
                                    <div class="col-sm-7 col-xs-12">
                                        <div class="checkbox-fade fade-in-primary">
                                            <label>
                                                <input type="checkbox" value="1" name="remember_me">
                                                <span class="cr"><i
                                                        class="cr-icon fa fa-check txt-primary"></i></span>
                                                <span class="text-inverse">Lưu tài khoản</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-5 col-xs-12 forgot-phone text-right">
                                        <a href="#" class="text-right f-w-600 text-inverse">
                                            Quên mật khẩu?</a>
                                    </div>
                                </div>
                                <div class="row m-t-30">
                                    <div class="col-md-12">
                                        <button type="submit"
                                                class="btn btn-primary btn-md btn-block waves-effect text-center m-b-20">
                                            <i class="fa fa-sign-in"></i>   Đăng nhập
                                        </button>
                                    </div>
                                </div>
                                <hr/>
                                <div class="row">
                                    <div class="col-md-10">
                                        <p class="text-inverse text-left m-b-0">Người lao động là người hạnh phúc</p>
                                        <p class="text-inverse text-left"><b>Chính người nhàn rỗi mới là người khốn khổ</b></p>
                                    </div>

                                </div>

                            </div>
                        </form>
                        <!-- end of form -->
                    </div>
                    <!-- Authentication card end -->
                </div>
                <!-- end of col-sm-12 -->
            </div>
            <!-- end of row -->
        </div>
        <!-- end of container-fluid -->
    </section>
@endsection
