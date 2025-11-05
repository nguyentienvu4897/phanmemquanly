@extends('layouts.app')
@section('title')
    Cập nhật mật khẩu
@endsection
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Cập nhật mật khẩu</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('updatePass') }}">
                        @csrf
                        <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">Mật khẩu cũ</label>

                            <div class="col-md-6">
                                <div class="input-group mb-0">
                                    <input id="password" type="password" class="form-control @error('old_password') is-invalid @enderror" name="old_password"  autocomplete="new-password">
                                    <span class="input-group-btn">
                                        <button class="btn btn-white show-pasword" type="button"><i class="fa fa-eye muted"></i></button>
                                    </span>
                                </div>
                                @error('old_password')
                                    <span class="d-block invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">Mật khẩu mới</label>

                            <div class="col-md-6">
                                <div class="input-group mb-0">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password"  autocomplete="new-password">
                                    <span class="input-group-btn">
                                        <button class="btn btn-white show-pasword" type="button"><i class="fa fa-eye muted"></i></button>
                                    </span>
                                </div>
                                @error('password')
                                    <span class="d-block invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-right">Xác nhận mật khẩu</label>
                            <div class="col-md-6">
                                <div class="input-group mb-0">
                                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation"  autocomplete="new-password">
                                    <span class="input-group-btn">
                                        <button class="btn btn-white show-pasword" type="button"><i class="fa fa-eye muted"></i></button>
                                    </span>
                                </div>
                                @error('password_confirmation')
                                    <span class="d-block invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-success">
                                    <i class="fa fa-save"></i>   Lưu
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
	$(document).ready(function() {
		$(".show-pasword").on("click", function() {
			var input = $(this).closest(".form-group").find("input");
			if ($(input).attr("type") == "password") $(input).attr("type", "text");
			else $(input).attr("type", "password")
		})
	})
</script>
@endsection