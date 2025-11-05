@extends('layouts.app')
@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link type="text/css" href="//gyrocode.github.io/jquery-datatables-checkboxes/1.2.12/css/dataTables.checkboxes.css" rel="stylesheet" />

    <style>
        .select2-dropdown {
            z-index: 10000;
        }
        .basic-table {
            max-height: calc(100vh - 50px);
            width: 100%;
            overflow: scroll;
        }
        .basic-table .table {
            border-collapse: collapse;
            border-radius: 0.25em;
            margin-bottom: 0;
        }
        .basic-table th, .basic-table td {
            white-space: nowrap;
            padding: 0.25rem 0.5rem;
        }
        .basic-table thead{
            position: sticky;
            top: 0; /* Don't forget this, required for the stickiness */
            box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
            z-index: 3;
        }
        .fix-footer {
            position: sticky;
            bottom: 0; /* Don't forget this, required for the stickiness */
            box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.4);
            background-color: #F9FAFB;
            z-index: 3;
        }
        .fix-header {

        }

        .disabled {
            pointer-events: none;
        }

        .is-exists {
            background-color: rgb(28 128 0 / 21%);
        }

        .table-responsive {
            max-height: 700px;
        }
        .table-responsive th {
            position: sticky;
            position: -webkit-sticky;
            top: 0;
        }
    </style>

    <style>
        .basic-table {
            max-height: calc(100vh - 50px);
            min-height: 400px;
            width: 100%;
            overflow: scroll;
            position: relative;
        }
        .basic-table .table {
            border-collapse: collapse;
            border-radius: 0.25em;
            margin-bottom: 0;
        }
        .basic-table th, .basic-table td {
            white-space: nowrap;
            padding: 0.25rem 0.5rem;
        }
        .basic-table thead{
            position: sticky;
            top: 0; /* Don't forget this, required for the stickiness */
            box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
            z-index: 3;
        }
        .basic-table .head-col-1 {
            min-width: 50px;
            position: sticky;
            left: 0;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
        .basic-table .head-col-2 {
            position: sticky;
            left: 50px;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
        .basic-table .head-col-3 {
            min-width: 200px;
            position: sticky;
            left: 0;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
        .basic-table .head-col-4 {
            min-width: 200px;
            position: sticky;
            left: 200px;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
        .basic-table .head-col-5 {
            position: sticky;
            left: 400px;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
        .text-primary-row {
            color: #1abc9c!important;
        }
        .text-primary-row a {
            color: #1abc9c!important;
        }
    </style>
@endsection
@section('title')
    Sửa nhanh hàng hóa
@endsection

@section('breadcrumb')
@endsection
@section('content')

    <div ng-controller="UpdateProducts">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Chi tiết</h4>
                        <div class="text-right">
                            <button type="button" class="btn btn-primary" ng-click="searchProductForUpdate()">
                                <i class="fa fa-plus"></i> Hàng hóa
                            </button>

                            <button class="btn btn-primary" ng-click="updateProducts()">
                                <div ng-if="loading.update">
                                    <i class="fa fa-spin fa-spinner"></i> Đang cập nhật
                                </div>

                                <div ng-if="!loading.update">
                                    Cập nhật
                                </div>

                            </button>
                        </div>

                    </div>
                    <div class="card-block collapse show" id="filter">
                        <div class="table-responsive basic-table">
                            <table class="table table-condensed table-bordered table-head-border" style="max-width: unset !important; width: max-content;">
                                <thead class="sticky-thead">
                                <tr>
                                    <th style="width: 30px; text-align: left" class="">
                                        <input class="border-checkbox" type="checkbox" ng-model="form.checkAllProduct">
                                    </th>
                                    <th class="">STT</th>
                                    <th class="head-col-3">Mã</th>
                                    <th class="head-col-4">Model</th>
                                    <th class="head-col-5" style="width: 300px">Tên hàng hóa</th>
                                    <th style="width: 300px">Tên Tiếng Anh</th>
                                    <th style="width: 300px">Tính chất hàng hóa</th>
                                    <th style="width: 300px"> Loại hàng hóa</th>
                                    <th style="width: 100px">SL tồn tối thiểu</th>
                                    <th style="width: 100px">SL tồn tối đa</th>
                                    <th style="width: 220px">Code đặt hàng</th>
                                    <th style="width: 150px">Thương hiệu</th>
                                    <th style="width: 150px">Hãng sản xuất</th>
                                    <th style="width: 150px">Xuất xứ</th>
                                    <th style="width: 150px">Nhóm hàng hóa</th>
                                    <th style="width: 250px">Tên khai báo HQ</th>
                                    <th style="width: 120px">HS code</th>
                                    <th style="width: 100px">% VAT</th>
                                    <th style="width: 100px; white-space: normal">Thuế nhập khẩu (có CO)</th>
                                    <th style="width: 100px; white-space: normal">Thuế nhập khẩu (không có CO)</th>
                                    <th style="width: 100px; white-space: normal">SL tối thiểu nhập mua</th>
                                    <th style="width: 300px; white-space: normal">Ghi chú</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="row in products track by $index">
                                    <td class="">
                                        <input class="border-checkbox" type="checkbox" id="row<% $index %>" ng-model="row.checked">
                                    </td>
                                    <td class=""><% (current.page - 1) * per_page + $index + 1 %></td>
                                    <td class="v-align-middle head-col-3"><% row.code  %></td>
                                    <td class="v-align-middle head-col-4" ><% row.model.name %></td>
                                    <td class="v-align-middle head-col-5">
                                        <input class="form-control" type="text" ng-model="row.name" title="<% row.name %>">
                                        <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.products[row.id]['name'] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" type="text" ng-model="row.english_name" title="<% row.english_name %>">
                                    </td>
                                    <td class="v-align-middle">
                                        <select class="form-control" ng-model="row.product_type" ng-select2>
                                            <option value="">Chọn tính chất hàng hóa</option>
                                            <option ng-repeat="type in product_types" ng-value="type.value" ng-selected="row.product_type == type.value" title="<% type.name %>">
                                                <% type.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.products[row.id]['product_cate'] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle"> <select class="form-control" ng-model="row.product_cate" ng-select2>
                                            <option value="">Chọn loại hàng hóa</option>
                                            <option ng-repeat="cate in cates" ng-value="cate.id" ng-selected="row.product_cate == cate.id" title="<% cate.name %>"><% cate.name %></option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.products[row.id]['product_cate'] %></strong>
                                    </span>
                                    </td>

                                    <td><input class="form-control" type="number" min="0"
                                               ng-model="row.min_stock_qty">
                                        <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.products[row.id]['min_stock_qty'] %></strong>
                                    </span>
                                    </td>

                                    <td><input class="form-control" type="number" min="0"
                                               ng-model="row.max_stock_qty">
                                        <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.products[row.id]['max_stock_qty'] %></strong>
                                    </span>
                                    </td>

                                    <td class="v-align-middle">
                                        <select ng-model="row.barcode_id"
                                                class="form-control" ng-select2 id="select-barcode<% row.id %>">
                                            <option value="">Code đặt hàng</option>
                                            <option ng-repeat="bc in availableBarcode(row)" ng-value="bc.id" ng-selected="row.barcode_id == bc.id"><% bc.name %></option>
                                        </select>
                                    </td>

                                    <td class="v-align-middle" ><% row.brand.name  %></td>
                                    <td class="v-align-middle"><% row.manufacture.name  %></td>
                                    <td class="v-align-middle">
                                        <select ng-model="row.origin_id" name="origin_id"
                                                class="form-control" ng-select2 ng-class="{'is-invalid': errors && errors.origin_id}">
                                            <option value="">Chọn xuất xứ</option>
                                            @foreach ($origins as $origin)
                                                <option value="{{$origin->id}}" ng-selected="row.origin_id == {{$origin->id}}" title="{{$origin->name}}">{{$origin->name}}</option>
                                            @endforeach
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.products[row.id]['origin_id'] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle"><% row.group.name  %></td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-class="{'is-invalid': errors && errors.customs_name}"
                                               type="text" ng-model="row.customs_name" title="<% row.customs_name %>">
                                    </td>
                                    <td>
                                        <input class="form-control" ng-class="{'is-invalid': errors && errors.hs_code}"
                                               type="text" ng-model="row.hs_code">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.hs_code">
                                            <strong><% errors.hs_code[0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input type="number" ng-model="row.vat_percent" class="form-control">
                                    </td>
                                    <td>
                                        <input type="number" ng-model="row.import_tax_has_co" class="form-control">
                                    </td>
                                    <td>
                                        <input type="number" ng-model="row.import_tax" class="form-control">
                                    </td>
                                    <td>
                                        <input type="number" ng-model="row.min_buy_qty" class="form-control">
                                    </td>

                                    <td class="v-align-middle">
                                        <input class="form-control"
                                               type="text" ng-model="row.note" title="<% row.note %>">
                                    </td>
                                </tr>

                                <tr ng-if="!products.length">
                                    <td colspan="18">Chưa có dữ liệu</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-right">
                            <ul uib-pagination ng-change="pageChanged()" total-items="total_items" ng-model="current.page" max-size="10"
                                class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›" first-text="«" last-text="»">
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        @include('partials.modals.searchProductForUpdate')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>

    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script type="text/javascript"
            src="//gyrocode.github.io/jquery-datatables-checkboxes/1.2.12/js/dataTables.checkboxes.min.js"></script>
    @include('partials.classes.sale.Product')
    <script !src="">

        angular.module("App").requires.push('ui.bootstrap');
        app.controller('UpdateProducts', function ($scope) {
            $scope.product_cates = cates;
            $scope.product = new Product({
                galleries: [],
                promotion: false
            });
            $scope.form = {};

            $scope.arrayInclude = arrayInclude;

            // end

            // lấy danh sách hồ sơ hàng hóa
            $scope.cates = cates;
            $scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));
            $scope.brands = @json(\App\Model\Product\Brand::getForSelect());
            $scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
            $scope.origins = @json(\App\Model\Product\Origin::getForSelect());
            $scope.groups = @json(\App\Model\Product\Group::getForSelect());
            $scope.models = @json(\App\Model\Product\ProductModel::getForSelect());
            $scope.vehicleManufacts = @json(\App\Model\Common\VehicleManufact::getForSelect());
            $scope.vehicleBrands = @json(\App\Model\Common\VehicleBrand::getForSelect());
            $scope.vehicleModels = @json(\App\Model\Common\VehicleModel::getForSelect());
            $scope.vehicleLifes = @json(\App\Model\Common\VehicleLife::getForSelect());
            $scope.barcodes = @json(\App\Model\Product\Barcode::getForSelect());

            var barcode = @json(\App\Model\Product\Barcode::getForSelect());

            let groupClassify =  @json(\App\Model\Product\ProductGroupClassify::getForSelect());
            $scope.availableGroup = function(obj) {
                if (!obj.scope_id && !obj.chapter_id && !obj.job_group_id && !obj.job_cluster_id) return $scope.groups;
                let classify = groupClassify;
                if (obj.scope_id) {
                    classify = classify.filter(val => val.scope_id == obj.scope_id);
                }
                if (obj.chapter_id) {
                    classify = classify.filter(val => val.chapter_id == obj.chapter_id);
                }
                if (obj.job_group_id) {
                    classify = classify.filter(val => val.job_group_id == obj.job_group_id);
                }
                if (obj.job_cluster_id) {
                    classify = classify.filter(val => val.job_cluster_id == obj.job_cluster_id);
                }
                let group_ids = classify.map(val => val.group_id);
                return $scope.groups.filter(val => arrayInclude(group_ids, val.id));
            }

            $scope.availableBarcode = function(obj) {
                let barcodes;
                if (!obj.manufacture_id) return [];
                barcodes = $scope.barcodes.filter(val => val.manufacture_id == obj.manufacture_id)

                return barcodes;
            }

            $scope.search = {
                name: "",
                model: "",
                product_type: "",
                product_cates: [],
                product_cate: "",
                brand_id: "",
                group_id: "",
                origin_id: "",
                manufacture_id: "",
                scope_id: "",
                chapter_id: "",
                job_group_id: "",
                job_cluster_id: "",
                group_id_use: "",
                product_id_use: "",
                vehicle_manufact_id: "",
                vehicle_brand_id: "",
                vehicle_model_id: "",
                vehicle_life_id: "",
                check_in_stock: "",
            };

            let table;
            $scope.searchProductForUpdate = function(options = {}) {
                $("#searchProduct").modal('show');
                $scope.resetSearchProduct();
            };

            $scope.getListProducts = function () {
                if(! table) {
                    table = $('#search-product-table').DataTable({
                        processing: true,
                        serverSide: true,
                        order: [],
                        ajax: {
                            url: '{!! route('searchProductStockBuyer') !!}',
                            data: function (d) {
                                d.for_update_list_products = true;
                                d.name = $scope.search.name;
                                d.is_service_quotation = $scope.search.is_service_quotation;
                                d.code = $scope.search.code;
                                d.model = $scope.search.model;
                                d.product_type = $scope.search.product_type;
                                d.brand_id = $scope.search.brand_id;
                                d.group_id = $scope.search.group_id;
                                d.origin_id = $scope.search.origin_id;
                                d.manufacture_id = $scope.search.manufacture_id;
                                d.product_cate = $scope.search.product_cate;
                                d.product_cates = $scope.search.product_cates;
                                d.scope_id = $scope.search.scope_id;
                                d.chapter_id = $scope.search.chapter_id;
                                d.job_group_id = $scope.search.job_group_id;
                                d.job_cluster_id = $scope.search.job_cluster_id;
                                d.group_id_use = $scope.search.group_id_use;
                                d.product_id_use = $scope.search.product_id_use;
                                d.vehicle_manufact_id = $scope.search.vehicle_manufact_id;
                                d.vehicle_brand_id = $scope.search.vehicle_brand_id;
                                d.vehicle_model_id = $scope.search.vehicle_model_id;
                                d.vehicle_life_id = $scope.search.vehicle_life_id;
                                d.check_in_stock = $scope.search.check_in_stock;
                            }
                        },
                        columnDefs: [
                            {
                                'targets': 0,
                                'checkboxes': {
                                    'selectAllPages': true
                                }
                            }
                        ],
                        select: {
                            'style': 'multi'
                        },
                        language: i18nDataTable,
                        columns: [
                            {data: 'id', orderable: false},
                            {data: 'DT_RowIndex', orderable: false, className: "text-center", title: "STT"},
                            {data: 'avatar', orderable: false, className: "text-center product-fancy", title: "Ảnh"},
                            {data: 'name', className: "product-name", orderable: false, title: "Tên hàng hóa"},
                            {data: 'model_name', title: "Model"},
                            {data: 'code', orderable: false, title: "Mã"},
                            {data: 'product_type', orderable: false, title: "Tính chất hàng hóa"},
                            {data: 'in_stock', orderable: false, title: "Tồn"},
                            {
                                data: 'note',
                                title: "Lưu ý",
                                orderable: false,
                                render: function(data) {
                                    return `<span class="text-danger">${data || ''}</span>`;
                                }
                            },
                        ],
                    });
                } else {
                    table.draw();
                }
            }

            $scope.resetSearchProduct = function() {
                $scope.search = {
                    "name": "",
                    "model": "",
                    "product_type": "",
                    "product_cate": "",
                    "product_cates": [],
                    "brand_id": "",
                    "group_id": "",
                    "origin_id": "",
                    "manufacture_id": "",
                    scope_id: "",
                    chapter_id: "",
                    job_group_id: "",
                    job_cluster_id: "",
                    is_liquidation_product: "",
                    is_service_quotation: false
                };
                setTimeout(() => {
                    $('.select2-in-modal').trigger('change');
                    $('.select2-model-in-modal').val('').trigger('change');
                })
                $scope.getListProducts();
            }

            // end

            // click button chọn danh sách hàng hóa
            $scope.product_ids = [];
            $scope.chooseProducts = function () {
                $scope.product_ids  = [];

                var rows_selected = table.column(0).checkboxes.selected();

                $.each(rows_selected, function (index, rowId) {
                    $scope.product_ids.push(rowId);
                });

                if(! $scope.product_ids.length) {
                    toastr.warning('Chưa chọn hàng hoá');

                    return;
                }

                $("#searchProduct").modal('hide');
                $scope.filter(1);



            }

            $scope.chooseAllProducts = function () {
                var allPages = table.nodes();
                $('input[type="checkbox"]', allPages).prop('checked', false);

                console.log(2);
            }

            /// end

            /// danh sách hồ sơ hàng hóa muốn đồng bộ
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 20;
            $scope.loading = {};

            $scope.filter = (page = 1) => {
                $scope.current.page = page;
                $scope.loading.search = true;
                $scope.$applyAsync();

                $.ajax({
                    url: "{{ route('searchDataForUpdateProductScreen') }}",
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        product_ids : $scope.product_ids,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                    },
                    success: function (response) {
                        if (response.success) {
                            $scope.products = response.data.data;
                            $scope.products = $scope.products.map(val => ({...val,
                                min_stock_qty: Number(val.min_stock_qty),
                                max_stock_qty: Number(val.max_stock_qty),
                                vat_percent: Number(val.vat_percent),
                                import_tax: Number(val.import_tax),
                                import_tax_has_co: Number(val.import_tax_has_co),
                                min_buy_qty: Number(val.min_buy_qty),
                            }));
                            $scope.total_items = response.data.total;
                            $scope.current.page = response.data.current_page;
                            $scope.loading.search = false;

                            $scope.form.checkAllProduct = true;

                            $scope.products = $scope.products.map(val => {
                                return {...val, checked: true}
                            });

                            // $scope.products.forEach((val, k) => {
                            //     $("#select-barcode"+val.id).append('<option value="' + val.barcode_id + '" selected>' + val.barcode?.name + '</option>')
                            // })


                            console.log( $scope.products);
                            $("#list-product-info").modal('hide');
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.loading.search = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);

                $scope.checkall = false;
            };
            // end

            // chọn tất cả bản ghi trên danh sách hồ sơ hàng hóa muốn đồng bộ
            $scope.$watch('form.checkAllProduct', function () {
                if($scope.products) {
                    if($scope.form.checkAllProduct) {
                        $scope.products = $scope.products.map(val => {
                            return {...val, checked: true}
                        });
                    } else {
                        $scope.products = $scope.products.map(val => {
                            return {...val, checked: false}
                        });
                    }
                }
            })
            // end

            $scope.data_exists = null;

            // lấy tên kiểu hàng hóa
            $scope.getProductCate = function (type){
                return $scope.product_cates.find(val => val.id == type).name;
            }

            $scope.closeModalSearchProductInfo = function (){
                $("#searchProduct").modal('hide');
            }


            // click cập nhật hàng hóa
            $scope.updateProducts = function () {
                let productChecked = {};

                if(! $scope.products) {
                    toastr.warning('Chưa chọn hàng hoá');
                    return;
                }

                if($scope.products) {
                    productChecked = $scope.products.filter(val => val.checked);
                }

                if($scope.products && ! productChecked.length) {
                    toastr.warning('Chưa chọn hàng hoá');
                    return;
                }

                $scope.errors = {};

                $scope.errors.products = [];

                $scope.loading.update = true;

                let data = {
                    productChecked: productChecked,
                }

                $.ajax({
                    type: 'POST',
                    url: "{{ route('product.startUpdateListProducts') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: JSON.stringify(data),
                    contentType: "application/json; charset=utf-8",
                    dataType: "json",

                    success: function(response) {
                        if (! response.success) {
                            $scope.errors.products = response.errors;
                            console.log( $scope.errors.product);


                        } else {
                            // đồng bộ hàng hóa
                            // $scope.filter($scope.current.page)
                            ///////
                            toastr.success(response.message);
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.update = false;
                        $scope.$applyAsync();
                    }
                });

            }

            @include('products.productClassifyJs')
        });
    </script>
    @include('partials.confirm')
@endsection
