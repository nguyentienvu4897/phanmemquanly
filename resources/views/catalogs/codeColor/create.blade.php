@extends('layouts.app')
@section('title')
    Tạo mã màu
@endsection

@section('content')
    <div ng-controller="CodeColors">
            <div class="row">
                <div class="col-md-9 col-xs-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Nhập thông tin</h4>
                            <div class="tools">
                                <a href="javascript:;" class="collapse"></a>
                            </div>
                        </div>
                        <div class="card-block">
                            <div class="form-group">
                                <label class="form-label">Mã màu <span class="text-danger">(*)</span></label>
                                <input class="form-control" id="form1Amount" ng-model="form.code" type="text"  ng-class="{'is-invalid': errors && errors.code}">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.code[0] %></strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tên màu <span class="text-danger">(*)</span></label>
                                <input class="form-control" id="form1Amount" ng-model="form.name" type="text"  ng-class="{'is-invalid': errors && errors.name}">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.name[0] %></strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Ghi chú</label>
                                <input class="form-control" id="form1Amount" name="note" type="text" ng-model="form.note">
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.note[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="text-right">
                <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Lưu
                </button>
                <button type="button" class="btn btn-success btn-cons" ng-click="submit(true)" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Lưu & Làm tiếp
                </button>
                <a href="{{ route('codeColorIndex') }}" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Hủy
                </a>
            </div>

    </div>

@endsection

@section('content')

@endsection


@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script type="text/javascript"
            src="//gyrocode.github.io/jquery-datatables-checkboxes/1.2.12/js/dataTables.checkboxes.min.js"></script>

    <script>
        app.controller('CodeColors', function ($scope, $http, $location, $sce, $timeout) {
            $scope.loading = false;
            $scope.form = {
                code: '',
                name: '',
                note: '',
            };
            //add device-errors
            $scope.submit = function (status = false) {
                $scope.loading = true;
                let data = {
                    code: $scope.code,
                    name: $scope.name
                };
                $.ajax({
                    type: 'POST',
                    url: "{{ route('codeColorStore') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                    },
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            if (status === true) {
                                window.location.href = "{{ route('codeColorCreate') }}";
                            } else {
                                window.location.href = "{{ route('codeColorIndex') }}";
                            }
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading = false;
                        }
                    },
                    error: function () {
                        $scope.loading = false;
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.$applyAsync();
                    }
                });
            }
        })
    </script>
@endsection

