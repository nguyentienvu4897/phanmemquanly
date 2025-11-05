@extends('layouts.app')
@section('title')
    Thông tin hàng hóa - {{ $product->code }}
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('showPro') }}
@endsection
@section('css')
    <link href="{{ asset('lib/dropzone/dropzone.min.css') }}" rel="stylesheet" type="text/css"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <style>
        .select2.phanloai ~ .select2-container {
            max-width: calc(100% - 35px)!important;
        }
    </style>
@endsection

@section('content')
    <div ng-cloak id="ProductEdit">
        <div ng-controller="ProductEdit">
            @include('products.formShow')
            <hr>
            <div class="text-right">
{{--                <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">--}}
{{--                    <i ng-if="!loading.submit" class="fa fa-save"></i>--}}
{{--                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>--}}
{{--                    Lưu--}}
{{--                </button>--}}
                <a href="{{ route('proList') }}" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Quay lại
                </a>
            </div>
            @include('partials.sale.barcodes.createBarcode')
        </div>
        @include('partials.sale.createBrandModal')
        @include('partials.sale.createGroupModal')
        @include('partials.sale.createManufactureModal')
        @include('partials.sale.createOriginModal')
        @include('partials.sale.models.createModel')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/dropzone/dropzone.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    @include('partials.classes.sale.Product')
    <script>
        Dropzone.autoDiscover = false;
        app.controller('ProductEdit', function ($scope, $http) {
            $scope.product = new Product(@json($product));
            $scope.product.suppliers = $scope.product.suppliers.map(val => val.id);
            $scope.product.barcodes = $scope.product.barcodes.map(val => val.id);

            @include('products.formJs')
            $scope.changeGroup = function(init) {
                if($scope.product.group_id != "") {
                    sendRequest({
                        type: 'GET',
                        url: `/admin/attributes/byGroup/${$scope.product.group_id}`,
                        success: function(response) {
                            if (init) {
                                let tmp = $scope.product.attributes;
                                $scope.product.attributes = response.attributes
                                for (let i = 0; i < $scope.product.attributes.length; i ++) {
                                    for (let j = 0; j < tmp.length; j ++) {
                                        if ($scope.product.attributes[i].id == tmp[j].attribute_id) {
                                            $scope.product.attributes[i]['value'] = tmp[j].value;
                                            $scope.product.attributes[i]['unittech_id'] = tmp[j].unittech_id;
                                            $scope.product.attributes[i].require = true;
                                            $scope.product.attributes[i].need_print = !!tmp[j].need_print;
                                        }
                                    }
                                }
                            } else {
                                response.attributes.forEach(val => {
                                    val.require = true;
                                })
                                $scope.product.attributes = response.attributes;
                            }
                        }
                    }, $scope);
                }
            };

            $scope.changeGroup(true);

            $scope.submit = function() {
                if ($scope.product.same_price_warning) {
                    swal({
                        title: "Bạn chắc chắn để giá vốn bằng giá niêm yết?",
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
                            submitData();
                        }
                    })
                } else if($scope.product.rate_liquidation == 0) {
                    swal( {
                        title: "% giảm giá thanh lý sẽ bằng 0",
                        text: "Bạn có chắc chắn muốn thực hiện?",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonClass: "btn-danger",
                        confirmButtonText: "Xác nhận",
                        cancelButtonText: "Hủy",
                        closeOnConfirm: true
                    }, function(isConfirm) {
                        if (isConfirm) {
                            submitData();
                        }
                    })
                } else {
                    submitData();
                }
            }

            function submitData() {
                var url = "{{ route('productUpdate', $product->id)}}";

                $scope.$applyAsync();
                let data = $scope.product.submit_data;
                data = jsonToFormData(data);
                $scope.product.tech_attachments.forEach((val, index) => {
                    val.addition_attachments.forEach((a, i) => {
                        data.append(`tech_attachments[${index}][attachments][${i}]`, $(`#document${index}-${i}`).get(0).files[0]);
                    })
                });

                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    data: data,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('proList') }}";
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;
                        }
                    },
                    error: function(error) {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;
                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }

                });

            }

            var product_galleries = @json($product->product_galleries) || [];

            $scope.product.galleries = product_galleries.map(function (val) {
                return val.url
            });

        })
    </script>

@endsection
