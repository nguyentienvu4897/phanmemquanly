@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        .employee-area {
            border: 1px dashed green !important;
            border-radius: 4px;
        }

        .employee-item {
            background-color: #2ecc71 !important;
            color: white;
            border-radius: 4px;
        }
    </style>
@endsection

@section('title')
Yêu cầu mua dịch vụ
@endsection

@section('content')

    <div ng-controller="buyService">
        @include('orders.buy_service_requests.form')
        <div class="col-md-12">
            <div class="text-right">
                <button ng-if="!show" type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Lưu
                </button>
                @if ($object->canDepartmentApprove())
                <button type="button" class="btn btn-success btn-cons" ng-click="departmentApprove()" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    TP duyệt
                </button>
                <button type="button" class="btn btn-danger btn-cons" ng-click="reject(1)" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Không duyệt
                </button>
                @endif
                @if ($object->canKsApprove())
                <button type="button" class="btn btn-success btn-cons" ng-click="ksApprove()" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Kiểm soát duyệt
                </button>
                <button type="button" class="btn btn-danger btn-cons" ng-click="reject(2)" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Không duyệt
                </button>
                @endif
                @if ($object->canSendKsApproveAgain())
                <button type="button" class="btn btn-success btn-cons" ng-click="sendKsApproveAgain()" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Gửi yêu cầu duyệt lại giá
                </button>
                @endif
                @if ($object->canCancel())
                <button type="button" class="btn btn-success btn-cons" ng-click="cancel()" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Hủy yêu cầu
                </button>
                @endif
                <a href="{{ route('buyServiceRequest.index') }}?type=all" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Quay lại
                </a>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('orders.buy_service_requests.partials.BuyServiceRequest')
    @include('orders.buy_service_requests.partials.BuyServiceRequestDetail')
    <script>
        app.controller('buyService', function($scope, $http, $location, $timeout) {
            $scope.loading = false;
            $scope.show = true;
            $scope.form = new BuyServiceRequest(@json($object), { mode: 'show', scope: $scope});

            @include('orders.buy_service_requests.formJS');

            $scope.departmentApprove = function () {
                $scope.loading = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('buyServiceRequest.departmentApprove', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        comment: $scope.form.comment
                    },
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('buyServiceRequest.index') }}?type=for-approve";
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

            $scope.ksApprove = function () {
                $scope.loading = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('buyServiceRequest.ksApprove', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form.submit_data,
                        ks_comment: $scope.form.ks_comment
                    },
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('buyServiceRequest.index') }}?type=for-approve";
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

            $scope.reject = function (type) {
                $scope.loading = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('buyServiceRequest.reject', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        comment: $scope.form.comment,
                        ks_comment: $scope.form.ks_comment,
                        type: type
                    },
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('buyServiceRequest.index') }}?type=for-approve";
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

            $scope.sendKsApproveAgain = function () {
                $scope.loading = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('buyServiceRequest.sendKsApproveAgain', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form.submit_data,
                    },
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('buyServiceRequest.index') }}?type=all";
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

            $scope.cancel = function () {
                $scope.loading = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('buyServiceRequest.cancel', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('buyServiceRequest.index') }}?type=all";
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
