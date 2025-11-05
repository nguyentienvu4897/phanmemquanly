@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
    PI: {{ $object->pi_number }}
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.inland_purchase_invoice.form')
    @include('partials.modals.searchEmployee')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(3)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(2)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi
        </button>
        <a href="{{ route('inlandPurchaseInvoice.index')}}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
    @include('partials.modals.searchProduct')
    <div class="modal fade" id="delivery_list_products" tabindex="-1" role="dialog" aria-labelledby="listProductLable" aria-hidden="true">
        <div class="modal-dialog modal-dialog-large">
            <div class="modal-content modal-content-large">
                <div class="modal-header">
                    <h4 id="listProductLable" class="semi-bold">Danh sách hàng hóa</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body modal-body-large">
                    <table class="table table-bordered no-more-tables table-head-border" id="search-product-table">
                        <thead>
                            <tr>
                                <th class="text-center v-align-middle">STT</th>
                                <th class="text-center v-align-middle td-width-300">Tên hàng hóa</th>
                                <th class="text-center v-align-middle">Mã</th>
                                <th class="text-center v-align-middle">Model</th>
                                <th class="text-center v-align-middle">Code đặt hàng</th>
                                <th class="text-center v-align-middle">Xuất xứ</th>
                                <th class="text-center v-align-middle">Đơn vị</th>

                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in delivery_list_products">
                                <td class="text-center"><% $index + 1 %></td>
                                <td class="td-width-300">
                                    <span><% product.english_name %></span>
                                    <div><b>Tên TV: </b><span class="text-danger"><% product.product_name %></span></div>
                                </td>
                                <td><% product.product_code %></td>
                                <td><% product.model_name %></td>
                                <td><% product.all_barcodes %></td>
                                <td><% product.origin_name %></td>
                                <td><% product.unit_name %></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                        Đóng</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.InlandPurchaseInvoice')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new InlandPurchaseInvoice(@json($data), {mode: 'edit', scope: $scope});
    $scope.form.auto_fill_price = true;
    $scope.loading = {};

    $scope.submit = function(status) {
        if (!$scope.form.validateQtyArrived()) {
            return false;
        }

        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $scope.form.fast_deliveries.forEach(function (employee, indexEmployee) {
            employee.customers.forEach(function (customer, indexCustomer) {
                if (customer._file_name) data.append(`fast_deliveries[${indexEmployee}][customers][${indexCustomer}][attachment]`, $('#fast_delivery_document' + indexEmployee + indexCustomer).get(0).files[0]);
            })
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('inlandPurchaseInvoice.update', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inlandPurchaseInvoice.index') }}"+'?type='+ ($scope.form.type == 1 ? 'free' : 'firm') + '&_type=all';
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                    $scope.loading.submit = false;
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.submit = false;
            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }

    $scope.deleteFile = function(file) {
        swal({
            title: "Xác nhận!",
            text: `Bạn chắc chắn muốn xóa file này?`,
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
               sendRequest({
                    type: 'POST',
                    url: "{{ route('inlandPurchaseInvoice.deleteFile', $object->id) }}",
                    data: {
                        file: file
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $scope.form.attachments = response.data.attachments;
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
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

    @include('orders.inland_purchase_invoice.formJs')
    $scope.updateStock($scope.form);
})
</script>
@endsection
