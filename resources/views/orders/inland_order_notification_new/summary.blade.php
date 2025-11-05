@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
@endsection

@section('title')
Tạo đơn hỏi hàng - PO
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.inland_order_summary_new.form')
    @include('partials.modals.searchEmployee')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(3)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>

        @if (auth()->user()->can('Tự Duyệt đơn hỏi hàng - PO trong nước'))
        <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(2)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Tổng hợp và duyệt
        </button>
        @else
        <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(5)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Tổng hợp & Gửi
        </button>
        @endif
        <a href="{{ route('orderNotification.forCreator') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>

</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('partials.classes.order.InlandOrderSummaryNew')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new InlandOrderSummaryNew(@json($data), {mode: 'create', scope: $scope});
    console.log($scope.form);
    $scope.form.created_at = null;
    $scope.loading = {};
    $scope.errors = {};
    $scope.is_create = true;
    $scope.submit = function(status, skip_check = 0) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        console.log(data);
        data.status = status;
        data.skip_check = skip_check;
        $.ajax({
            type: 'POST',
            url: "{{ route('inlandOrderNotificationNew.summaryStore', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inlandOrderSummaryNew.index') }}?type={{ $data['type'] }}&_type=all";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                    if (response.need_check) {
                        swal({
                            title: "Có phiếu yêu cầu chưa được tổng hợp!",
                            text: "Bạn có chắc chắn muốn thực hiện?",
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonClass: "btn-danger",
                            confirmButtonText: "Xác nhận",
                            cancelButtonText: "Tổng hợp lại",
                            closeOnConfirm: true,
                            closeOnCancel: true
                        }, function (isConfirm) {
                            if (isConfirm) {
                                $scope.submit(status, 1);
                            } else {
                                window.location.reload();
                            }
                        })
                    }
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.updateEnglishUnit = function(product) {
        if (!product.update_english_unit_name) return product.update_unit = false;
        swal({
            title: "Bạn chắc chắn muốn lưu tên này?",
            text: "Bạn có chắc chắn muốn thực hiện?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true,
            closeOnCancel: true
        }, function (isConfirm) {
            if (isConfirm) {
                sendRequest({
                    type: 'POST',
                    url: "/admin/units/" + product.unit_id + "/updateEnglishName",
                    data: {
                        english_name: product.update_english_unit_name
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            product.english_unit_name = response.data.english_name;
                            product.unit_name = response.data.english_name;
                            product.update_unit = false;
                        } else {
                            toastr.warning(response.message);
                        }
                    }
                }, $scope);
            } else {
                product.update_unit = false;
                $scope.$applyAsync();
            }
        })
    }

    $scope.updateEnglishProduct = function(product) {
        if (!product.update_english_name) return product.update_product = false;
        swal({
            title: "Bạn chắc chắn muốn lưu tên này!",
            text: "Bạn có chắc chắn muốn thực hiện?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true,
            closeOnCancel: true
        }, function (isConfirm) {
            if (isConfirm) {
                sendRequest({
                    type: 'POST',
                    url: "/admin/products/" + product.product_id + "/updateEnglishName",
                    data: {
                        english_name: product.update_english_name
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            product.english_name = response.data.english_name;
                            product.product_name = response.data.english_name;
                            product.update_product = false;
                        } else {
                            toastr.warning(response.message);
                        }
                    }
                }, $scope);
            } else {
                product.update_product = false;
                $scope.$applyAsync();
            }
        })
    }

    @include('orders.inland_order_summary_new.formJs')
    $scope.updateStock($scope.form);
})
</script>
@endsection
