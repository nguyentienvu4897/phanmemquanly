@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
    Sửa hồ sơ nhập hàng {{$object->code}}
@endsection

@section('content')
    <div ng-controller="Order">
        @include('orders.import_records.form')
        @include('partials.modals.searchEmployee')
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.order.BuyContractOrderSummaryProductCustomerDetail2')
    @include('partials.classes.order.BuyContractOrderSummaryProductDetail2')
    @include('partials.classes.order.BuyContractOrderSummaryProduct2')
    @include('partials.classes.order.BuyContractOrderSummary2')
    @include('partials.classes.order.BuyContract2')
    <script>
        app.controller('Order', function($scope, $http, $location, $sce) {
            $scope.form = new BuyContract2(@json($object), {mode: 'edit', scope: $scope});
            console.log($scope.form);
            $scope.buyContract2 = $scope.form.buy_contract2;
            $scope.mode = 'edit';

            @include('orders.import_records.formJs')
                @include('orders.buy_contract2.formJs')

                $scope.submit = function(status) {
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

                data.append('buy_contract2_id', $scope.buyContract2.id);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('import-record.update', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('import-record.index') }}";
                        } else {
                            toastr.warning(response.message);
                            $scope.errors = response.errors;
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


            // $scope.getDetails();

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
                            url: "{{ route('buyContract2.deleteFile', $object->id) }}",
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


        })
    </script>
@endsection
