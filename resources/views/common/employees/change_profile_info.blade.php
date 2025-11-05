@extends('layouts.app')
@section('title')
    Cập nhật tài khoản
@endsection
@section('content')
<div class="container" ng-controller="UpdateProfile">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Cập nhật tài khoản</div>
                <div class="card-body">
                    <div class="form-group row">
                        <div class="col-md-4 offset-md-4">
                            <label for="upload-avatar" title="Click để đổi ảnh đại diện" class="employee-image profile-avatar cursor-pointer">
                                <img ng-src="<% profile.image %>" class="w-100">
                            </label>
                            <input class="form-control d-none" type="file" id="upload-avatar" accept="image/*">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="telephone" class="col-md-4 col-form-label text-md-right">Số điện thoại</label>

                        <div class="col-md-6">
                            <input id="telephone" class="form-control"
                                ng-class="{'is-invalid': errors && errors.telephone}" ng-model="profile.telephone">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.telephone">
                                <strong><% errors.telephone[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="address" class="col-md-4 col-form-label text-md-right">Địa chỉ</label>

                        <div class="col-md-6">
                            <textarea id="address" class="form-control" rows="3"
                                ng-class="{'is-invalid': errors && errors.address}" ng-model="profile.address"></textarea>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.address">
                                <strong><% errors.address[0] %></strong>
                            </span>
                        </div>
                    </div>
{{--                    <div class="form-group row">--}}
{{--                        <div class="col-md-6 offset-md-4">--}}
{{--                            <div class="border-checkbox-section">--}}
{{--                                <div class="border-checkbox-group border-checkbox-group-primary">--}}
{{--                                    <input class="border-checkbox" type="checkbox" id="update_password" ng-model="profile.update_password">--}}
{{--                                    <label class="border-checkbox-label m-0" for="update_password">Cập nhật mật khẩu</label>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div ng-if="profile.update_password">--}}
{{--                        <div class="form-group row">--}}
{{--                            <label for="old-password" class="col-md-4 col-form-label text-md-right">Mật khẩu cũ</label>--}}

{{--                            <div class="col-md-6">--}}
{{--                                <div class="input-group mb-0">--}}
{{--                                    <input id="old-password" type="password" class="form-control"--}}
{{--                                        ng-class="{'is-invalid': errors && errors.old_password}" ng-model="profile.old_password">--}}
{{--                                    <span class="input-group-btn">--}}
{{--                                        <button class="btn btn-white show-password" type="button"><i class="fa fa-eye muted"></i></button>--}}
{{--                                    </span>--}}
{{--                                </div>--}}
{{--                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.old_password">--}}
{{--                                    <strong><% errors.old_password[0] %></strong>--}}
{{--                                </span>--}}
{{--                            </div>--}}
{{--                        </div>--}}

{{--                        <div class="form-group row">--}}
{{--                            <label for="password" class="col-md-4 col-form-label text-md-right">Mật khẩu mới</label>--}}

{{--                            <div class="col-md-6">--}}
{{--                                <div class="input-group mb-0">--}}
{{--                                    <input id="password" type="password" class="form-control"--}}
{{--                                        ng-class="{'is-invalid': errors && errors.password}" ng-model="profile.password">--}}
{{--                                    <span class="input-group-btn">--}}
{{--                                        <button class="btn btn-white show-password" type="button"><i class="fa fa-eye muted"></i></button>--}}
{{--                                    </span>--}}
{{--                                </div>--}}
{{--                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.password">--}}
{{--                                    <strong><% errors.password[0] %></strong>--}}
{{--                                </span>--}}
{{--                            </div>--}}
{{--                        </div>--}}

{{--                        <div class="form-group row">--}}
{{--                            <label for="password-confirm" class="col-md-4 col-form-label text-md-right">Xác nhận mật khẩu</label>--}}
{{--                            <div class="col-md-6">--}}
{{--                                <div class="input-group mb-0">--}}
{{--                                    <input id="password-confirm" type="password" class="form-control"--}}
{{--                                        ng-class="{'is-invalid': errors && errors.password_confirmation}" ng-model="profile.password_confirmation">--}}
{{--                                    <span class="input-group-btn">--}}
{{--                                        <button class="btn btn-white show-password" type="button"><i class="fa fa-eye muted"></i></button>--}}
{{--                                    </span>--}}
{{--                                </div>--}}
{{--                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.password_confirmation">--}}
{{--                                    <strong><% errors.password_confirmation[0] %></strong>--}}
{{--                                </span>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4">
                            <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
                                <i ng-if="!loading" class="fa fa-save"></i>
                                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                                Lưu
                            </button>
                            <a href="/" class="btn btn-danger btn-cons">
                                <i class="fa fa-remove"></i> Hủy
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
	$(document).ready(function() {
		$(".show-password").on("click", function() {
			var input = $(this).closest(".form-group").find("input");
			if ($(input).attr("type") == "password") $(input).attr("type", "text");
			else $(input).attr("type", "password")
		})
	})

    app.controller('UpdateProfile', function ($scope) {
        $scope.profile = @json($profile);
        $scope.profile.update_password = false;

        $(document).on('change', "#upload-avatar", function() {
            if (this.files && this.files[0]) {
                var url = "{{ route('uploadEmployeeImg') }}";
                var data = new FormData();
                data.append('_token', CSRF_TOKEN);
                data.append('file[]', this.files[0]);
                $scope.image_loading = true;
                $.ajax({
                    url: url,
                    dataType: 'text',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: data,
                    type: 'post',
                    success: function (res) {
                        res = JSON.parse(res);
                        if (res.success) $scope.profile.image = res.data.pop();
                    },
                    error: function (err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            }
        })

        $scope.submit = function() {
            $scope.loading = true;
            $.ajax({
                type: 'POST',
                url: "{{ route('updateProfileInfo') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: $scope.profile,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        window.location.href = '/';
                    } else {
                        toastr.warning(response.message);
                        $scope.errors = response.errors;
                    }
                },
                error: function(error) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading = false;
                    $scope.$applyAsync();
                }
            });
        }
    });
</script>
@endsection
