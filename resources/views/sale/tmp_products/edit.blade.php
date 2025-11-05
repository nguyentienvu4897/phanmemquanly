@extends('layouts.app')
@section('title')
    Duyệt hàng hóa tạm
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('approvePro') }}
@endsection
@section('css')
    <link href="{{ asset('lib/dropzone/dropzone.min.css') }}" rel="stylesheet" type="text/css"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection

@section('content')
<div ng-cloak id="ProductEdit">
    <div ng-controller="TmpProductEdit">
        @include('products.form')

        <div class="card">
            <div class="card-header">
                <h4>Ghi chú duyệt <span class="text-danger">(*)</span></h4>
            </div>
            <div class="card-block">
                <textarea ng-model="product.comment" class="form-control" rows="5" ng-class="{'is-invalid': errors && errors.comment}"></textarea>
                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.comment">
                    <strong><% errors.comment[0] %></strong>
                </span>
            </div>
        </div>
        @include('partials.sale.barcodes.createBarcode')
        <hr>
        <div class="text-right">
            <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Duyệt
            </button>
            <button type="button" class="btn btn-danger btn-cons" ng-click="reject()" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-remove"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Không duyệt
            </button>
        </div>
    </div>
</div>

@endsection

@section('script')
    <script src="{{ asset('lib/dropzone/dropzone.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    @include('partials.classes.sale.Product')
    @include('partials.classes.sale.TmpProduct')
    <script>
        Dropzone.autoDiscover = false;
        app.controller('TmpProductEdit', function ($scope, $http) {
            $scope.product = new TmpProduct(@json($product));
			$scope.product.is_copy = true;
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
                var url = "{{ route('tmpProductApprove', $product->id)}}";
                $scope.loading.submit = true;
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
                        window.location.href = "{{ route('tmpProductIndex') }}";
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

            $scope.reject = function() {
                var url = "{{ route('tmpProductReject', $product->id)}}";
                $scope.loading.submit = true;
                $.ajax({
                    type: 'PUT',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    data: {
                        comment: $scope.product.comment
                    },
                    success: function(response) {
                        if (response.success) {
                        window.location.href = "{{ route('tmpProductIndex') }}";
                        toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;

                        }
                    },
                    error: function(error) {
                        $scope.loading.submit = false;
                        toastr.error('Đã có lỗi xảy ra');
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
