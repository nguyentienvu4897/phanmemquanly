@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Phiếu bàn giao công việc - {{ $object['code'] }}
@endsection

@section('content')
<div ng-controller="Sale">
    @include('sale.hand_over_works.form')
    <div class="text-right">
        @if ($object->canApprove())
        <button type="button" class="btn btn-success btn-cons" ng-click="approve()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt
        </button>
        <button type="button" class="btn btn-danger btn-cons" ng-click="reject()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Không duyệt
        </button>
        @endif
        @if ($object->canAcceptance())
        <button type="button" class="btn btn-success btn-cons" ng-click="acceptance()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Tiếp nhận
        </button>
        @endif
        <a href="{{ route('handOverWork.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('sale.hand_over_works.partials.HandOverWorkDetailEmployee')
    @include('sale.hand_over_works.partials.HandOverWorkDetail')
    @include('sale.hand_over_works.partials.HandOverWork')
    <script>
        app.controller('Sale', function ($scope, $http, $sce, $rootScope) {
            $scope.loading = {};
            $scope.form = new HandOverWork(@json($object), {mode: 'show', scope: $scope});
            $scope.show = true;
            $scope.trustAsHtml = function(html) {
                return $sce.trustAsHtml(html);
            }
            @include('sale.hand_over_works.formJs')
            $scope.approve = function (status) {
                $scope.loading.submit = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('handOverWork.approve', $object['id']) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('handOverWork.index') }}?type=all";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.submit = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.reject = function () {
                swal({
                    title: "Xác nhận!",
                    text: `Bạn chắc chắn thực hiện thao tác này? <br>
                    <div class="form-group text-left">
                        <label class="form-label">Ghi chú</label>
                        <span class="text-danger">(*)</span>
                        <textarea rows="3" class="form-control" id="text"></textarea>
                        <span class="invalid-feedback d-none" role="alert" id="required_note">
                            <strong>Bạn phải nhập ghi chú </strong>
                        </span>
                    </div>`,
                    html: true,
                    type: "warning",
                    showCancelButton: true,
                    closeOnConfirm: false,
                    // showLoaderOnConfirm: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                }, function(isConfirm) {
                    let val = document.getElementById('text').value;
                    if (isConfirm === false) return false;
                    if (val === "") {
                        $('#required_note').removeClass('d-none').addClass('d-block')
                        return false
                    } else {
                        $.ajax({
                            type: 'POST',
                            url: "{{ route('handOverWork.reject', $object['id']) }}",
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },
                            data: {
                                comment: val
                            },
                            success: function(response) {
                                if (response.success) {
                                    toastr.success(response.message);
                                    window.location.reload();
                                } else {
                                    $scope.errors = response.errors;
                                    toastr.warning(response.message);
                                }
                            },
                            error: function(err) {
                                toastr.error('Đã có lỗi xảy ra');
                            },
                            complete: function() {
                                $scope.loading = false;
                                $scope.$applyAsync();
                            }
                        });
                    }

                })

            }

            $scope.acceptance = function (status) {
                $scope.loading.submit = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('handOverWork.acceptance', $object['id']) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('handOverWork.index') }}?type=all";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.submit = false;
                        $scope.$applyAsync();
                    }
                });
            }
        });
    </script>
@endsection
