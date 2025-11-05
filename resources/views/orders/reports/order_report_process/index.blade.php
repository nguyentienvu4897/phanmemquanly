@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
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
            left: 0;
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

        .clear-input {
            position: absolute;
            top: 50%;
            right: 65px;
            z-index: 9999;
            transform: translateY(-50%);
            cursor: pointer;
            color: black;
            font-weight: bold;
        }
    </style>
@endsection

@section('title')
    Báo cáo tiến độ đặt hàng theo nhân viên
@endsection

@section('content')
    <div ng-controller="Contract">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin chung</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Từ ngày</label>
                                    <input class="form-control date" ng-model="form.date_from">
                                    <span class="text-danger">
                                        <% errors.date_from %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Đến ngày</label>
                                    <input class="form-control date" ng-model="form.date_to">
                                    <span class="text-danger">
                                        <% errors.date_to %>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Khách hàng</label>
                                    <select class="form-control select2-customers" ng-model="form.customer_id">
                                        <option></option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Phiếu đặt hàng</label>
                                    <input class="form-control" ng-model="form.code" placeholder="Phiếu đặt hàng...">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Trạng thái hàng</label>
                                    <select class="form-control select2" ng-model="form.status">
                                        <option value="">Chọn trạng thái</option>
                                        <option ng-repeat="s in statuses" ng-value="s.id"><% s.name %></option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Model</label>
                                    <input class="form-control" ng-model="form.model_name" placeholder="Model ...">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hàng hóa</label>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control" placeholder="Hàng hóa..."
                                            value="<% form.product.name %>" disabled>
                                        <span ng-if="form.product.name" class="clear-input">x</span>
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button" ng-click="searchProduct({type: 'include_deleted', price_type: 1})">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Thương hiệu</label>
                                    <select class="form-control select2" ng-model="form.brand_id">
                                        <option value="">Chọn thương hiệu</option>
                                        <option ng-repeat="b in brands" ng-value="b.id"><% b.name %></option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hãng sản xuất</label>
                                    <select class="form-control select2" ng-model="form.manufacture_id">
                                        <option value="">Chọn hãng sản xuất</option>
                                        <option ng-repeat="b in manufactures" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            @include('partials.common.company-department-filter-per-singer')


                        </div>
                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filter(1, true)" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>

                            <button class="btn btn-success refresh-button" ng-click="clear()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>

                            <button class="btn btn-primary print-button"
                                    data-href="{{route('orderReport.printReportOrderReportProcess')}}">
                                <i class="fa fa-print"></i>
                                In
                            </button>

                            <button class="btn btn-primary export-button"
                                    data-href="{{route('orderReport.exportReportOrderReportProcess')}}">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead class="sticky-thead">
                                <tr>
                                    <th class="space-normal">STT</th>
                                    <th class="space-normal" style="min-width: 300px">Tên hàng</th>
                                    <th class="space-normal">Model</th>
                                    <th class="space-normal">Mã hàng</th>
                                    <th class="space-normal" >Phiếu đặt hàng</th>
                                    <th class="space-normal" >Người đặt hàng</th>
                                    <th class="space-normal">SL yêu cầu</th>
                                    <th class="space-normal">SL Tổng hợp</th>
                                    <th class="space-normal">SL duyệt (PI)</th>
                                    <th class="space-normal" >SL đã lập HĐ</th>
                                    <th class="space-normal" >SL hủy mua</th>
                                    <th class="space-normal" >SL chờ lập HĐ</th>
                                    <th class="space-normal" >SL nhập kho</th>
                                    <th class="space-normal" style="min-width: 200px">Người theo dõi</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat-start="(index, manufacture) in data track by $index">
                                    <td class="text-center v-align-middle"><% (current.page - 1) * per_page + $index + 1 %></td>
                                    <td class="v-align-middle""><% manufacture.product_name %></td>
                                    <td class="v-align-middle"><% manufacture.model_name %></td>
                                    <td class="v-align-middle"><% manufacture.product_code %></td>
                                    <td class="v-align-middle"><a href="/admin/orders/root_order_request/<% manufacture.id %>/show" target="_blank"><% manufacture.code %></a></td>
                                    <td class="v-align-middle"><% manufacture.employee_name %></td>
                                    <td ng-if="manufacture.total_color_status == 1" class="v-align-middle text-right" style="color: #585ed7;"><% manufacture.sum_root_request_qty | numberOrHyphenNotCommas %></td>
                                    <td ng-if="manufacture.total_color_status == 0" class="v-align-middle text-right"><% manufacture.sum_root_request_qty | numberOrHyphenNotCommas %></td>
                                    <td ng-if="manufacture.total_po_color_status == 1" class="v-align-middle text-right" style="color: #585ed7;"><% manufacture.total_qty | numberOrHyphenNotCommas %></td>
                                    <td ng-if="manufacture.total_po_color_status == 0" class="v-align-middle text-right"><% manufacture.total_qty | numberOrHyphenNotCommas %></td>
                                    <td ng-if="manufacture.total_pi_color_status == 1" class="v-align-middle text-right" style="color: #585ed7;">
                                        <span class="text-info cursor-pointer" ng-click="openTotalPI(manufacture.product_id, manufacture.pink_ary, manufacture.pitn_ary, manufacture.product_name, manufacture.product_code)"><b><% manufacture.total_pi_qty | numberOrHyphenNotCommas %></b></span>
                                    </td>
                                    <td  ng-if="manufacture.total_pi_color_status == 0" class="v-align-middle text-right">
                                        <span class="text-info cursor-pointer" ng-click="openTotalPI(manufacture.product_id, manufacture.pink_ary, manufacture.pitn_ary, manufacture.product_name, manufacture.product_code)"><b><% manufacture.total_pi_qty | numberOrHyphenNotCommas %></b></span>
                                    </td>
                                    <td ng-if="manufacture.total_contract_color_status == 1" class="v-align-middle text-right" style="color: #585ed7;">
                                        <span class="text-info cursor-pointer" ng-click="openTotalContract(manufacture.product_id, manufacture.contractnk_ary, manufacture.contracttn_ary, manufacture.product_name, manufacture.product_code)"><b><% manufacture.total_contract_qty | numberOrHyphenNotCommas %></b></span>
                                    </td>
                                    <td ng-if="manufacture.total_contract_color_status == 0" class="v-align-middle text-right">
                                        <span class="text-info cursor-pointer" ng-click="openTotalContract(manufacture.product_id, manufacture.contractnk_ary, manufacture.contracttn_ary, manufacture.product_name, manufacture.product_code)"><b><% manufacture.total_contract_qty | numberOrHyphenNotCommas %></b></span>
                                    </td>
                                    <td class="v-align-middle text-right"><% manufacture.deny_contract_qty | numberOrHyphenNotCommas %></td>
                                    <td class="v-align-middle text-right"><% manufacture.waiting_contract_qty | numberOrHyphenNotCommas %></td>
                                    <td class="v-align-middle text-right"><% manufacture.total_wh_qty | numberOrHyphenNotCommas %></td>
                                    <td class="v-align-middle"><% manufacture.buy_employee %></td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-if="loading.search">
                                    <td colspan="14"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data || !data.length)">
                                    <td colspan="14">Chưa có dữ liệu</td>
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
        @include('partials.modals.searchProductQuotation')
        <div class="modal fade" id="modal-total-pi" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="min-width: 80%; min-height: 400px;">
                <div class="modal-content">
                    <div class="modal-header d-flex">
                        <h4 class="semi-bold">
                            SL Duyệt PI Mã hàng:  <% warning.product_code %> - <% warning.product_name %>
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="card-block">
                        </div>
                        <div class="card-block">
                        <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Số PI</th>
                                        <th>Ngày PI</th>
                                        <th>Khách hàng</th>
                                        <th>SL</th>
                                        <th>Dự kiến hàng về</th>
                                        <th>Dự kiến về cảng</th>
                                        <th>Dự kiến về kho</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr ng-if="!loading.detail && details && details.length"
                                        ng-repeat-start="detail in details track by $index">
                                        <td class="text-left v-align-middle">
                                            <% (current.detail.page - 1) * 20 + $index + 1 %>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <span ng-bind-html="trustAsHtml(detail.link)"></span>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <% detail.pi_date %>
                                        </td>
                                        <td class="text-left v-align-middle">
                                        <% detail.customer_code %> - <% detail.customer_name %>
                                        </td>
                                        <td class="text-right v-align-middle">
                                            <% detail.qty | numberOrHyphenNotCommas %>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <% detail.delivery_expected_time %>
                                        </td>
                                        <td class="text-left v-align-middle"><% detail.expected_port %></td>
                                        <td class="text-left v-align-middle"><% detail.expected_time %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="loading.detail">
                                        <td colspan="6"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                    </tr>
                                    <tr ng-if="!loading.detail && (!details || !details.length)">
                                        <td colspan="6">Chưa có dữ liệu</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="text-right">
                                <ul uib-pagination ng-change="pageChangeTotalPI()" total-items="total_items_detail"
                                    ng-model="current.detail.page" max-size="10" class="pagination-sm"
                                    boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›"
                                    first-text="«" last-text="»">
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div class="modal fade" id="modal-total-contract" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="min-width: 80%; min-height: 400px;">
                <div class="modal-content">
                    <div class="modal-header d-flex">
                        <h4 class="semi-bold">
                            SL Đã lập HĐ Mã hàng:  <% warning.product_code %> - <% warning.product_name %>
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="card-block">
                        </div>
                        <div class="card-block">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Số HĐ</th>
                                        <th>Ngày lập HĐ</th>
                                        <th>Khách hàng</th>
                                        <th>SL</th>
                                        <th>Dự kiến hàng về</th>
                                        <th>Dự kiến về cảng</th>
                                        <th>Dự kiến về kho</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr ng-if="!loading.detail && details && details.length"
                                        ng-repeat-start="detail in details track by $index">
                                        <td class="text-left v-align-middle">
                                            <% (current.detail.page - 1) * 20 + $index + 1 %>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <span ng-bind-html="trustAsHtml(detail.link)"></span>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <% detail.date %>
                                        </td>
                                        <td class="text-left v-align-middle">
                                        <% detail.customer_code %> - <% detail.customer_name %>
                                        </td>
                                        <td class="text-right v-align-middle">
                                            <% detail.qty | numberOrHyphenNotCommas %>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <% detail.delivery_expected_time %>
                                        </td>
                                        <td class="text-left v-align-middle"><% detail.expected_port %></td>
                                        <td class="text-left v-align-middle"><% detail.expected_time %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="loading.detail">
                                        <td colspan="6"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                    </tr>
                                    <tr ng-if="!loading.detail && (!details || !details.length)">
                                        <td colspan="6">Chưa có dữ liệu</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="text-right">
                                <ul uib-pagination ng-change="pageChangeTotalContract()" total-items="total_items_detail"
                                    ng-model="current.detail.page" max-size="10" class="pagination-sm"
                                    boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›"
                                    first-text="«" last-text="»">
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
            </div>
            <!-- /.modal-dialog -->
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    @include('orders.reports.order_report_process.partials.OrderReportProcess')

    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Contract', function($scope) {
            let permissions = @json($permissions);
            @include('partials.common-js.company-department-filter-per-singer-js')
            $scope.brands = @json(App\Model\Product\Brand::getForSelect());
            $scope.manufactures = @json(App\Model\Product\Manufacture::getForSelect());
            $scope.groups = @json(App\Model\Product\Group::getForSelect());
            $scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));
            $scope.cates = cates;
            $scope.statuses = @json(App\Model\Order\RootOrderRequest::STATUSES);
            $scope.loading = {};
            $scope.current = {page: 1,  detail: {page: 1}};
            $scope.total_items = 0;
            $scope.per_page = 15;
            $scope.data = [];
            $scope.form = {
                ...$scope.form,
                status: '',
                code: '',
                date_from: '',
                date_to: '',
                customer_id: '',
                model_name: '',
                brand_id: '',
                manufacture_id: '',
                model_name: '',
            };
            $scope.errors = {};

            $scope.checkConditionSearch = () => {
                $scope.errors = {};
                let status = true;
                let search_requires = ['date_from', 'date_to'];
                search_requires.forEach(function (item) {
                    if (!$scope.form[item]) {
                        $scope.errors[item] = 'Bắt buộc chọn';
                        status = false;
                    }
                })
                return status;
            }

            $scope.filter = function(page = 1, reload = false) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                $scope.current.page = page;
                $scope.loading.search = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('orderReport.orderReportProcessSearchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        product_id: $scope.form.product ? $scope.form.product.id : null,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                        reload: reload,
                    },
                    success: function(response) {
                        if (response.success ) {
                            $scope.data = response.data.data;
                            $scope.data = response.data.data.map(val => new OrderReportProcess(val));
                            $scope.current.page = response.data.current_page;
                            $scope.total_items = response.data.total;
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.search = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.openTotalPI = function(id,  pink_ary, pitn_ary, product_name, product_code) {
                $('#modal-total-pi').modal('show');
                $scope.warning = {};
                $scope.details = [];
                $scope.warning.product_id = id;
                $scope.warning.pink_ary = pink_ary;
                $scope.warning.pitn_ary = pitn_ary;
                $scope.warning.product_name = product_name;
                $scope.warning.product_code = product_code;
                $scope.warning.from_date = $scope.form._from_date;
                $scope.warning.to_date = $scope.form._to_date;
                $scope.filterTotalPI(1, true);
            }

            $scope.openTotalContract = function(id, contractnk_ary, contracttn_ary, product_name, product_code) {
                $('#modal-total-contract').modal('show');
                $scope.details = [];
                $scope.warning = {};
                $scope.warning.product_id = id;
                $scope.warning.contractnk_ary = contractnk_ary;
                $scope.warning.contracttn_ary = contracttn_ary;
                $scope.warning.product_name = product_name;
                $scope.warning.product_code = product_code;
                $scope.warning.from_date = $scope.form._from_date;
                $scope.warning.to_date = $scope.form._to_date;
                $scope.filterTotalContract(1, true);
            }

            $scope.pageChangeTotalPI = function() {
                $scope.filterTotalPI($scope.current.detail.page);
            };

            $scope.pageChangeTotalContract = function() {
                $scope.filterTotalContract($scope.current.detail.page);
            };

            $scope.filterTotalPI = function (page = 1) {
                $scope.loading.detail = true;
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    contentType: 'application/json',
                    url: "{{ route('orderReport.getTotalPI') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: JSON.stringify({
                        ... $scope.warning,
                        per_page: $scope.per_page,
                        current_page: page,
                    }),
                    success: function(response) {
                        if (response.success) {
                            $scope.details = response.data.data;
                            $scope.total_items_detail = response.data.total;
                            $scope.current.detail.page = response.data.current_page;
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.detail = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.filterTotalContract = function (page = 1) {
                $scope.loading.detail = true;
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    contentType: 'application/json',
                    url: "{{ route('orderReport.getTotalContract') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: JSON.stringify({
                        ... $scope.warning,
                        per_page: $scope.per_page,
                        current_page: page,
                    }),
                    success: function(response) {
                        if (response.success) {
                            $scope.details = response.data.data;
                            $scope.total_items_detail = response.data.total;
                            $scope.current.detail.page = response.data.current_page;
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.detail = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.clear = function () {
                for (const item in $scope.form) {
                    $scope.form[item] = '';
                }
                setTimeout(function() {
                    $('.select2-customers').val(null).trigger('change');
                    $('.select2').val(null).trigger('change');
                }, 0);
            }

            $scope.addProduct = function(product) {
                $scope.form.product = product;
                $('#searchProduct').modal('hide');
            }

            $(document).on('click', '.clear-input', function (event) {
                event.preventDefault();
                $scope.$apply();
                $scope.form.product = null;
                $scope.$applyAsync();
            })

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $scope.getStatus = function (status) {
                let obj = $scope.statuses.find(val => val.id == status);
                return `<label class="badge badge-${obj.type}">${obj.name}</label>`;
            }

            $(document).on('click', '.export-button', function (event) {
                let params = {
                        status: $scope.form.status,
                        code: $scope.form.code,
                        date_from: $scope.form.date_from,
                        date_to: $scope.form.date_to,
                        customer_id: $scope.form.customer_id,
                        model_name: $scope.form.model_name,
                        brand_id: $scope.form.brand_id,
                        manufacture_id: $scope.form.manufacture_id,
                        product_id: $scope.form.product ? $scope.form.product.id : null,
                    };
                window.location.href = $(this).data('href') + "?" + $.param(params);
            })

            $(document).on('click', '.print-button', function (event) {
                let params = {
                        status: $scope.form.status,
                        code: $scope.form.code,
                        date_from: $scope.form.date_from,
                        date_to: $scope.form.date_to,
                        customer_id: $scope.form.customer_id,
                        model_name: $scope.form.model_name,
                        brand_id: $scope.form.brand_id,
                        manufacture_id: $scope.form.manufacture_id,
                        product_id: $scope.form.product ? $scope.form.product.id : null,
                    };
                window.open($(this).data('href') + "?" + $.param(params) , '_blank');
            })
            @include('partials.modals.js.searchProductQuotationJs')
        })
    </script>
@endsection
