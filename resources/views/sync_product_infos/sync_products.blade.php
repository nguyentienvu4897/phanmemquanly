@extends('layouts.app')
@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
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

    </style>
@endsection
@section('title')
    Danh mục cần đồng bộ
@endsection

@section('breadcrumb')
@endsection
@section('content')

    <div ng-controller="SyncCategory">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Bộ lọc</h4>
                        <div class="card-header-right">
                            <i class="fa fa-chevron-up" data-toggle="collapse" href="#filter" aria-expanded="true"></i>
                        </div>
                    </div>
                    <div class="card-block collapse show" id="filter">
                        <div class="row">
{{--                            <div class="col-md-3">--}}
{{--                                <div class="form-group custom-group">--}}
{{--                                    <label class="form-label required-label">Lĩnh vực</label>--}}
{{--                                    <select class="form-control select2" ng-model="classify.scope_id"  ng-change="getChapters(classify.scope_id)">--}}
{{--                                        <option ng-repeat="s in scopes" ng-value="s.id">--}}
{{--                                            <% s.name %>--}}
{{--                                        </option>--}}
{{--                                    </select>--}}

{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <div class="col-md-3">--}}
{{--                                <div class="form-group custom-group">--}}
{{--                                    <label class="form-label required-label">Chương</label>--}}
{{--                                    <select class="form-control select2" ng-model="classify.chapter_id"  ng-change="getJobGroups(classify.chapter_id)">--}}
{{--                                        <option ng-repeat="c in chapters" ng-value="c.id">--}}
{{--                                            <% c.name %>--}}
{{--                                        </option>--}}
{{--                                    </select>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <div class="col-md-3">--}}
{{--                                <div class="form-group custom-group">--}}
{{--                                    <label class="form-label">Nhóm công việc</label>--}}
{{--                                    <select class="form-control select2" ng-model="classify.job_group_id"  ng-change="getClusters(classify.job_group_id)">--}}
{{--                                        <option ng-repeat="j in jobGroups" ng-value="j.id">--}}
{{--                                            <% j.name %>--}}
{{--                                        </option>--}}
{{--                                    </select>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <div class="col-md-3">--}}
{{--                                <div class="form-group custom-group">--}}
{{--                                    <label class="form-label">Cụm công việc</label>--}}
{{--                                    <select class="form-control select2" ng-model="classify.cluster_id" >--}}
{{--                                        <option ng-repeat="clu in clusters" ng-value="clu.id">--}}
{{--                                            <% clu.name %>--}}
{{--                                        </option>--}}
{{--                                    </select>--}}
{{--                                </div>--}}
{{--                            </div>--}}

                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <button type="button" class="btn btn-primary" ng-click="searchProductInfo()">
                                        <i class="fa fa-plus"></i> Hàng hóa
                                    </button>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-3">
                                Lĩnh vực <span class="text-danger">(*)</span>:

                                <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.scope_id %></strong>
                            </span>

                                <div class="classify-section">
                                    <div class="border-checkbox-section mb-1" ng-repeat="s in scopes track by $index">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="scope<% $index %>"
                                                   name="scopes[]" ng-value="s.id" ng-click="toggleScope($event)" ng-checked="arrayInclude(product.scopes, s.id)">
                                            <label class="border-checkbox-label m-0" for="scope<% $index %>"><% s.name %></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                Chương <span class="text-danger">(*)</span>:

                                <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.chapter_id %></strong>
                                </span>
                                <div class="classify-section">
                                    <div ng-repeat="s in product.scopes track by $index">
                                        <div class="border-bottom mb-1"><b><% findScope(s).name %></b></div>
                                        <div class="border-checkbox-section mb-1" ng-repeat="c in scopeChapters(s) track by $index">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="chapter<% $parent.$index %><% $index %>"
                                                       name="chapters[]" ng-value="c.id" ng-click="toggleChapter($event)" ng-checked="arrayInclude(product.chapters, c.id)">
                                                <label class="border-checkbox-label m-0" for="chapter<% $parent.$index %><% $index %>"><% c.name %></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <span class="invalid-feedback d-block" role="alert" ng-if="chapterError()">
                                <strong><% chapterError()[0] %></strong>
                            </span>
                            </div>
                            <div class="col-md-3">
                                Nhóm công việc:
                                <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.job_group_id %></strong>
                            </span>
                                <div class="classify-section">
                                    <div ng-repeat="s in product.chapters track by $index">
                                        <div class="border-bottom mb-1"><b><% findChapter(s).name %></b></div>
                                        <div class="border-checkbox-section mb-1" ng-repeat="c in chapterGroups(s) track by $index">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="group<% $parent.$index %><% $index %>"
                                                       name="groups[]" ng-value="c.id" ng-click="toggleGroup($event)" ng-checked="arrayInclude(product.job_groups, c.id)">
                                                <label class="border-checkbox-label m-0" for="group<% $parent.$index %><% $index %>"><% c.name %></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                Cụm công việc:
                                <div class="classify-section">
                                    <div ng-repeat="s in product.job_groups track by $index">
                                        <div class="border-bottom mb-1"><b><% findGroup(s).name %></b></div>
                                        <div class="border-checkbox-section mb-1" ng-repeat="c in groupClusters(s) track by $index">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="cluster<% $parent.$index %><% $index %>"
                                                       name="clusters[]" ng-value="c.id" ng-click="toggleCluster($event)" ng-checked="arrayInclude(product.job_clusters, c.id)">
                                                <label class="border-checkbox-label m-0" for="cluster<% $parent.$index %><% $index %>"><% c.name %></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <div class="text-right">
                            <button class="btn btn-primary" ng-click="sync()">
                                <div ng-if="loading.sync">
                                    <i class="fa fa-spin fa-spinner"></i> Đang đồng bộ
                                </div>

                                <div ng-if="!loading.sync">
                                    Đồng bộ
                                </div>

                            </button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h4>Chi tiết</h4>
                    </div>
                    <div class="card-block collapse show" id="filter">
                        <div class="table-responsive">
                            <table class="table table-condensed table-bordered table-head-border">
                                <thead class="sticky-thead">
                                <tr>
                                    <th style="width: 30px; text-align: left">
                                        <input class="border-checkbox" type="checkbox" ng-model="form.checkAllProductInfo">
                                    </th>
                                    <th>STT</th>
                                    <th>Tên hàng</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Loại hàng hóa</th>
                                    <th>SL tồn tối thiểu</th>
                                    <th>SL tồn tối đa</th>
                                    <th>Thương hiệu</th>
                                    <th>Hãng sản xuất</th>
                                    <th>Xuất xứ</th>
                                    <th>Nhóm hàng hóa</th>
                                    <th>Đồng bộ</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="row in productInfos track by $index" ng-class="{'is-exists': row.is_sync}" ng-disabled="row.is_sync">
                                    <td>
                                        <input class="border-checkbox" type="checkbox" id="row<% $index %>" ng-model="row.checked" ng-disabled="row.is_sync">
                                    </td>
                                    <td><% (current.page - 1) * per_page + $index + 1 %></td>
                                    <td class="v-align-middle"><% row.name %></td>
                                    <td class="v-align-middle"><% row.model.name %></td>
                                    <td class="v-align-middle"><% row.code  %></td>
{{--                                    <td class="v-align-middle"><% getProductCate(row.product_cate)  %></td>--}}
                                    <td class="v-align-middle"> <select class="form-control select2" ng-model="row.product_cate">
                                            <option value="">Chọn loại hàng hóa</option>
                                            <option ng-repeat="cate in cates" ng-value="cate.id" ng-selected="row.product_cate == cate.id"><% cate.name %></option>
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

                                    <td class="v-align-middle"><% row.brand.name  %></td>
                                    <td class="v-align-middle"><% row.manufacture.name  %></td>
                                    <td class="v-align-middle"><% row.origin.name  %></td>
                                    <td class="v-align-middle"><% row.group.name  %></td>

                                    <td class="v-align-middle" ng-if="row.is_sync"><span class="bg-success status-span">Đã đồng bộ</span></td>
                                    <td class="v-align-middle" ng-if="! row.is_sync"><span class="bg-warning status-span">Chưa đồng bộ</span></td>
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

            <div class="modal fade" id="list-product-info" role="dialog" aria-hidden="true">
                <form method="POST" role="form" id="form">
                    @csrf
                    <div class="modal-dialog modal-lg modal-dialog-large">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="semi-bold">Danh sách hàng có sẵn</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <table id="table-list-product-info">

                                </table>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary" ng-click="chooseProductInfo()">
                                     Chọn
                                </button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal"><i
                                        class="fa fa-remove"></i> Đóng
                                </button>
                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                </form>
                <!-- /.modal-dialog -->
            </div>

            <div class="modal fade" id="invalidRows" role="dialog" aria-hidden="true" style="z-index: 999999999">
                <form method="POST" role="form" id="form">
                    @csrf
                    <div class="modal-dialog modal-lg modal-dialog-large">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="semi-bold">Dữ liệu danh mục cần đồng bộ</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">

                                <table class="table table-bordered table-hover">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Tên</th>
                                        <th>Giá trị</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="row in data_exists track by $index">
                                        <td><% $index + 1 %></td>
                                        <td><% row.name %></td>
                                        <td><% row.values %></td>
                                    </tr>
                                    </tbody>
                                </table>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-dismiss="modal"><i
                                        class="fa fa-remove"></i> Đóng
                                </button>

                                <button type="button" class="btn btn-info" ng-click="syncCategoryInfo(rows);"><i
                                        class="fa fa-info"></i> Đồng bộ
                                </button>
                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                </form>
                <!-- /.modal-dialog -->
            </div>
        </div>

        @include('product_infos.searchProductInfo')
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
        app.controller('SyncCategory', function ($scope) {
            $scope.product_cates = cates;
            $scope.product = new Product({
                galleries: [],
                promotion: false
            });
            $scope.form = {};
            // $scope.classify = {
            //     'scope_id': null, 'chapter_id': null, 'job_group_id': null, 'cluster_id': null
            // };
            $scope.classify = {};
            $scope.scopes = @json(\App\Model\Product\Scope::getForSelect());
            $scope.chaptersAvailable = @json(\App\Model\Product\Chapter::getForSelect());
            $scope.job_groupsAvailable = @json(\App\Model\Product\JobGroup::getForSelect());
            $scope.clustersAvailable = @json(\App\Model\Product\JobCluster::getForSelect());

            // lĩnh vực, chương, ....
            $scope.getChapters = function (scope_id) {
                $scope.chapters = $scope.chaptersAvailable.filter(val => val.scope_id == scope_id);
                $scope.$applyAsync();
            };

            $scope.getJobGroups = function (chapter_id) {
                $scope.jobGroups = $scope.job_groupsAvailable.filter(val => val.chapter_id == chapter_id);
                $scope.$applyAsync();
            };

            $scope.getClusters = function (group_id) {
                $scope.clusters= $scope.clustersAvailable.filter(val => val.group_id == group_id);
                $scope.$applyAsync();
            };

            $scope.scopes = @json(\App\Model\Product\Scope::getForSelect());
            $scope.chapters = @json(\App\Model\Product\Chapter::getForSelect());
            $scope.job_groups = @json(\App\Model\Product\JobGroup::getForSelect());
            $scope.clusters = @json(\App\Model\Product\JobCluster::getForSelect());

            $scope.toggleScope = function(e) {
                if (!$scope.product.scopes) $scope.product.scopes = [];
                if (e.target.checked) $scope.product.scopes.push(e.target.value);
                else $scope.product.scopes = $scope.product.scopes.filter(val => val != e.target.value);
            }

            $scope.findScope = function(id) {
                return $scope.scopes.find(val => val.id == id) || {};
            }

            $scope.scopeChapters = function(scope) {
                return $scope.chapters.filter(val => val.scope_id == scope);
            }

            $scope.findChapter = function(id) {
                return $scope.chapters.find(val => val.id == id) || {};
            }

            $scope.toggleChapter = function(e) {
                if (!$scope.product.chapters) $scope.product.chapters = [];
                if (e.target.checked) $scope.product.chapters.push(e.target.value);
                else $scope.product.chapters = $scope.product.chapters.filter(val => val != e.target.value);
            }

            $scope.findGroup = function(id) {
                return $scope.job_groups.find(val => val.id == id) || {};
            }

            $scope.toggleGroup = function(e) {
                if (!$scope.product.job_groups) $scope.product.job_groups = [];
                if (e.target.checked) $scope.product.job_groups.push(e.target.value);
                else $scope.product.job_groups = $scope.product.job_groups.filter(val => val != e.target.value);
            }

            $scope.chapterGroups = function(chapter) {
                return $scope.job_groups.filter(val => val.chapter_id == chapter);
            }

            $scope.findCluster = function(id) {
                return $scope.job_clusters.find(val => val.id == id) || {};
            }

            $scope.toggleCluster = function(e) {
                if (!$scope.product.job_clusters) $scope.product.job_clusters = [];
                if (e.target.checked) $scope.product.job_clusters.push(e.target.value);
                else $scope.product.job_clusters = $scope.product.job_clusters.filter(val => val != e.target.value);
            }

            $scope.groupClusters = function(group) {
                return $scope.clusters.filter(val => val.group_id == group);
            }

            $scope.arrayInclude = arrayInclude;

            // end

            // lấy danh sách hồ sơ hàng hóa
            $scope.cates = cates_for_sync_product;
            $scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));
            $scope.brands = @json(\App\Model\ProductInfo\PIBrand::getForSelect());
            $scope.manufactures = @json(\App\Model\ProductInfo\PIManufacture::getForSelect());
            $scope.origins = @json(\App\Model\ProductInfo\PIOrigin::getForSelect());
            $scope.groups = @json(\App\Model\ProductInfo\PIGroup::getForSelect());
            $scope.models = @json(\App\Model\ProductInfo\PIModel::getForSelect());
            $scope.vehicleManufacts = @json(\App\Model\Common\VehicleManufact::getForSelect());
            $scope.vehicleBrands = @json(\App\Model\Common\VehicleBrand::getForSelect());
            $scope.vehicleModels = @json(\App\Model\Common\VehicleModel::getForSelect());
            $scope.vehicleLifes = @json(\App\Model\Common\VehicleLife::getForSelect());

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
            };

            let table;
            $scope.searchProductInfo = function(options = {}) {
                $("#searchProduct").modal('show');
                $scope.resetSearchProduct();
            };

            $scope.getListProductInfo = function () {
                if(! table) {
                    //// clll
                    table = $('#search-product-table').DataTable({
                        processing: true,
                        serverSide: true,
                        order: [],
                        ajax: {
                            url: '{!! route('product-info.searchData') !!}',
                            data: function (d) {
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
                            }
                        },
                        columnDefs: [
                            {
                                'targets': 0,
                                'checkboxes': {
                                    'selectRow': true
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
                            {
                                data: 'note',
                                title: "Lưu ý",
                                orderable: false,
                                render: function(data) {
                                    return `<span class="text-danger">${data || ''}</span>`;
                                }
                            },
                            {data: 'is_sync', orderable: false, title: "Đồng bộ"},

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
                $scope.getListProductInfo();
            }

            // end

            // click button chọn danh sách hồ sơ hàng hóa
            $scope.product_info_ids = [];
            $scope.chooseProductInfo = function () {
                $scope.product_info_ids  = [];

                var rows_selected = table.column(0).checkboxes.selected();

                $.each(rows_selected, function (index, rowId) {
                    $scope.product_info_ids.push(rowId);
                });

                if(! $scope.product_info_ids.length) {
                    toastr.warning('Chưa chọn bản ghi đồng bộ');

                    return;
                }

                $("#searchProduct").modal('hide');
                $scope.filter(1);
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
                    url: "{{ route('product-info.searchData2') }}",
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        product_info_ids : $scope.product_info_ids,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                    },
                    success: function (response) {
                        if (response.success) {
                            $scope.productInfos = response.data.data;

                            $scope.productInfos.forEach((obj, i) => {
                                obj.min_stock_qty = null;
                                obj.max_stock_qty = null;
                                obj.product_cate = null;
                            });

                            $scope.total_items = response.data.total;
                            $scope.current.page = response.data.current_page;
                            $scope.loading.search = false;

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
            $scope.$watch('form.checkAllProductInfo', function () {
                if($scope.productInfos) {
                    if($scope.form.checkAllProductInfo) {
                        $scope.productInfos = $scope.productInfos.map(val => {
                            if(! val.is_sync) {
                                return {...val, checked: true}
                            } else {
                                return {...val, checked: false}
                            }
                        });
                    } else {
                        $scope.productInfos = $scope.productInfos.map(val => {
                            return {...val, checked: false}
                        });
                    }
                }
            })
            // end



            // click đồng bộ danh mục
            // khi đồng bộ xong show message đồng bộ thành công
            $scope.syncCategoryInfo = function (rows) {
                let data = {
                    productInfos : $scope.productInfos,
                }

                $.ajax({
                    type: 'POST',
                    url: "{{ route('sync-product-info.syncProductCategoryInfo') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: JSON.stringify(data),
                    contentType: "application/json; charset=utf-8",
                    dataType: "json",
                    success: function(response) {
                        if(response.success) {
                            $("#invalidRows").modal('hide');
                            toastr.success('Đồng bộ danh mục thành công');
                        } else {

                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.sync = false;
                        $scope.$applyAsync();
                    }
                });
            }
            // end

            $scope.data_exists = null;

            // click đồng bộ hàng hóa
            $scope.sync = function () {
                let productChecked = {};

                if(! $scope.productInfos) {
                    toastr.warning('Chưa chọn bản ghi đồng bộ');
                    return;
                }

                if($scope.productInfos) {
                    productChecked = $scope.productInfos.filter(val => val.checked);
                }

                if($scope.productInfos && ! productChecked.length) {
                    toastr.warning('Chưa chọn bản ghi đồng bộ');
                    return;
                }

                $scope.errors = {};


                if(! Object.keys($scope.product.classify).length) {
                    $scope.errors.scope_id = 'Bắt buộc phải nhập';
                    $scope.errors.chapter_id = 'Bắt buộc phải nhập';
                    return;
                };

                Object.keys($scope.product.classify).forEach((obj, i) => {

                });

                $scope.product.classify.forEach((obj, i) => {
                    if(! obj.chapter_id) {
                        $scope.errors.chapter_id = 'Bắt buộc phải nhập';
                        return;
                    }
                });

                $scope.product.classify.forEach((obj, i) => {
                    let jobGroups = $scope.job_groupsAvailable.filter(val => val.chapter_id == obj.chapter_id);
                    if(! arrayInclude(jobGroups, obj.chapter_id)) {
                        $scope.errors.job_group_id = 'Bắt buộc phải nhập';
                        return;
                    }
                });

                // if(!$scope.classify.scope_id) {
                //     $scope.errors.scope_id = 'Bắt buộc phải nhập';
                //     return;
                // }
                //
                // if(!$scope.classify.chapter_id) {
                //     $scope.errors.chapter_id = 'Bắt buộc phải nhập';
                //     return;
                // }

                $scope.errors.products = [];
                // validate nếu hàng hóa là loại "hang_nhap_thuong_xuyen" thi bat buoc nhập số lượng tồn
                productChecked.forEach((obj, i) => {
                    let error_arr = [];
                    if(! obj.product_cate) {
                        error_arr['product_cate'] = 'Bắt buộc nhập';
                    }

                    if(obj.product_cate == 'hang_nhap_thuong_xuyen') {
                        if(! obj.min_stock_qty || obj.min_stock_qty == 0) {
                            error_arr['min_stock_qty'] = 'Bắt buộc nhập';
                        }
                        // if(! obj.max_stock_qty || obj.max_stock_qty == 0) {
                        //     error_arr['max_stock_qty'] = 'Bắt buộc nhập';
                        // }
                    }

                       if(Object.keys(error_arr).length) {
                           $scope.errors.products[obj.id] = error_arr;
                       }
                });

                console.log($scope.errors.products)
                if(Object.keys($scope.errors.products).length) return;


                $scope.loading.sync = true;

                let data = {
                    productChecked: productChecked,
                    classify: $scope.product.classify,
                }

                $.ajax({
                    type: 'POST',
                    url: "{{ route('sync-product-info.syncProductInfo') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: JSON.stringify(data),
                    contentType: "application/json; charset=utf-8",
                    dataType: "json",

                    success: function(response) {
                        if (!response.check) {
                            // nếu có danh mục cần đồng bộ
                            // hiển thị alert cần đồng bộ danh mục
                            //
                            swal({
                                title: "Có danh mục hàng hóa chưa được đồng bộ. Đồng ý đồng bộ?",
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
                                    $scope.data_exists = response.data;
                                    $scope.$applyAsync();

                                    $("#invalidRows").modal('show');
                                }
                            })


                        } else {
                            // đồng bộ hàng hóa
                            $scope.filter($scope.current.page)
                            ///////
                            toastr.success(response.message);
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.sync = false;
                        $scope.$applyAsync();
                    }
                });

            }

            // lấy tên kiểu hàng hóa
            $scope.getProductCate = function (type){
                return $scope.product_cates.find(val => val.id == type).name;
            }

            $scope.closeModalSearchProductInfo = function (){
                $("#searchProduct").modal('hide');
            }

        });
    </script>
    @include('partials.confirm')
@endsection
