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
    </style>
@endsection

@section('title')
    @if ($type == 'all')
        Báo cáo tổng hợp bán hàng
    @else
        Báo cáo bán hàng theo mặt hàng
    @endif
@endsection

@section('content')
    <div ng-controller="detail">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin chung</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">

                            @include('partials.common.company-department-filter-singer')

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Khách hàng</label>
                                    <select class="form-control select2-customers" ng-model="form.customer_id">
                                        <option value="">Chọn khách hàng</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hình thức bán</label>
                                    <select class="form-control select2" ng-model="form.buy_type">
                                        <option value="">Tất cả</option>
                                        <option ng-repeat="b in buyType" ng-value="b.id" ng-selected="from.buy_type == b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Thương hiệu</label>
                                    <select class="form-control select2" ng-model="form.brand_id">
                                        <option value="">Chọn thương hiệu</option>
                                        <option ng-repeat="b in brands" ng-value="b.id" ng-selected="from.brand_id == b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hãng sản xuất</label>
                                    <select class="form-control select2" ng-model="form.manufacture_id">
                                        <option value="">Chọn hãng sản xuất</option>
                                        <option ng-repeat="m in manufactures" ng-value="m.id" ng-selected="from.manufacture_id == m.id">
                                            <% m.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Nhóm hàng hóa</label>
                                    <select class="form-control select2" ng-model="form.group_id">
                                        <option value="">Chọn nhóm hàng hóa</option>
                                        <option ng-repeat="g in groups" ng-value="g.id" ng-selected="from.group_id == g.id">
                                            <% g.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Mã sản phẩm</label>
                                    <input class="form-control" ng-model="form.product_code">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Tên sản phẩm</label>
                                    <input class="form-control" ng-model="form.product_name">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Từ ngày</label>
                                    <input class="form-control date" ng-model="form.date_from">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Đến ngày</label>
                                    <input class="form-control date" ng-model="form.date_to">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group custom-group">
                                    <label>Kho:</label>
                                    <select class="select2 form-control" multiple ng-model="form.warehouses">
                                        <option ng-repeat="e in warehouses" ng-value="e.id"><% e.full_name %></option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filter()" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                            <button class="btn btn-success refresh-button" ng-click="onClear()"><i
                                class="fa fa-refresh"></i></button>
                            <button class="btn btn-primary print-button" data-href="{{route('report.summarySalePrint')}}" ng-disabled="loading.search">
                                <i class ="fa fa-print" ng-if="!loading.search"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                In
                            </button>
                            <button class="btn btn-primary export-button mr-1"
                                    data-href="{{route('report.summarySaleExport')}}" ng-disabled="loading.search">
                                <i class="fa fa-file-excel-o" ng-if="!loading.search"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Xuất excel
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border">
                                <thead class="sticky-thead">
                                <tr>
                                    <th class="space-normal">STT</th>
                                    <th class="space-normal">Mã hàng</th>
                                    <th class="space-normal td-width-300">Tên hàng</th>
                                    <th class="space-normal">ĐVT</th>
                                    <th class="space-normal">SL bán</th>
                                    <th class="space-normal">SL trả lại</th>
                                    <th class="space-normal">SL bán thực tế</th>
                                    <th class="space-normal">Đơn giá bán</th>
                                    <th class="space-normal">Thành tiền bán</th>
                                    <th class="space-normal">Đơn giá net</th>
                                    <th class="space-normal">Thành tiền net</th>
                                    <th class="space-normal" ng-if="type == 'all'">Đơn giá vốn</th>
                                    <th class="space-normal" ng-if="type == 'all'">Thành tiền vốn</th>
                                    <th class="space-normal">Chênh lệch</th>
                                    <th class="space-normal" ng-if="type == 'all'">Lãi lỗ</th>
                                </tr>
                                <tr class="text-bold-small" >
                                    <th class="text-right v-align-middle" colspan="4">Tổng cộng</th>
                                    <th class="text-right v-align-middle"><% total.exported_qty | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.returned_qty | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.real_qty | number:0 %></th>
                                    <th class="text-right v-align-middle"></th>
                                    <th class="text-right v-align-middle"><% total.allocated_price_amount | number:0 %></th>
                                    <th class="text-right v-align-middle"></th>
                                    <th class="text-right v-align-middle"><% total.net_price_amount | number:0 %></th>
                                    <th class="text-right v-align-middle" ng-if="type == 'all'"></th>
                                    <th class="text-right v-align-middle" ng-if="type == 'all'"><% total.export_price_amount | number:0 %></th>
                                    <th class="text-right v-align-middle"><% total.diff | number:0 %></th>
                                    <th class="text-right v-align-middle" ng-if="type == 'all'"><% total.profit_loss | number:0 %></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && exportables && exportables.length" ng-repeat="export in exportables">
                                    <td class="text-center v-align-middle"><% (current.page - 1) * per_page + $index + 1 %></td>
                                    <td class="text-left v-align-middle">
                                        <a href="#" ng-click="showDetail(export)"><% export.product_code %></a>
                                    </td>
                                    <td class="text-left v-align-middle td-width-300"><% export.product_name %></td>
                                    <td class="text-left v-align-middle"><% export.unit_name %></td>
                                    <td class="text-right v-align-middle"><% export.exported_qty| numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% export.returned_qty | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% export.real_qty | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% export.allocated_price | number:0 %></td>
                                    <td class="text-right v-align-middle"><% export.allocated_price_amount | number:0 %></td>
                                    <td class="text-right v-align-middle"><% export.net_price | number:0 %></td>
                                    <td class="text-right v-align-middle"><% export.net_price_amount | number:0 %></td>
                                    <td class="text-right v-align-middle" ng-if="type == 'all'"><% export.export_price | number:0 %></td>
                                    <td class="text-right v-align-middle" ng-if="type == 'all'"><% export.export_price_amount | number:0 %></td>
                                    <td class="text-right v-align-middle"><% export.diff | number:0 %></td>
                                    <td class="text-right v-align-middle" ng-if="type == 'all'"><% export.profit_loss | number:0 %></td>
                                </tr>
                                <tr ng-if="loading.search">
                                    <td colspan="13"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!exportables || !exportables.length)">
                                    <td colspan="13">Chưa có dữ liệu</td>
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
        <div class="modal fade" id="modal-detail" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="min-width: 90%; min-height: 400px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">
                            Chi tiết phát sinh của <span class="text-primary"><% product_code +' - '+ product_name  %></span>
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="card-block">
                            <div class="basic-table">
                                <table class="table table-condensed table-bordered table-head-border">
                                    <thead class="sticky-thead">
                                    <tr>
                                        <th>STT</th>
                                        <th>Số đơn hàng/HD</th>
                                        <th>Khách hàng</th>
                                        <th>Đơn vị</th>
                                        <th>SL bán</th>
                                        <th>SL trả lại</th>
                                        <th>SL bán thực tế</th>
                                        <th>Đơn giá bán</th>
                                        <th>Thành tiền bán</th>
                                        <th>Đơn giá net</th>
                                        <th>Thành tiền net</th>
                                        <th ng-if="type == 'all'">Đơn giá vốn</th>
                                        <th ng-if="type == 'all'">Thành tiền vốn</th>
                                        <th>Chênh lệch</th>
                                        <th ng-if="type == 'all'">Lãi lỗ</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="detail in details track by $index">
                                        <td class="text-left v-align-middle"><% (current.detail.page - 1) * per_page + $index + 1 %></td>
                                        <td class="text-left v-align-middle">
                                            <span ng-bind-html="trustAsHtml(getContractLink(detail))"></span>
                                        </td>
                                        <td class="text-left v-align-middle"><% detail.customer_code %></td>
                                        <td class="text-left v-align-middle"><% detail.unit_name %></td>
                                        <td class="text-right v-align-middle"><% detail.exported_qty | numberOrHyphen %></td>
                                        <td class="text-right v-align-middle"><% detail.returned_qty | numberOrHyphen %></td>
                                        <td class="text-right v-align-middle"><% detail.real_qty | numberOrHyphen %></td>
                                        <td class="text-right v-align-middle"><% detail.allocated_price | number:0 %></td>
                                        <td class="text-right v-align-middle"><% detail.allocated_price_amount | number:0 %></td>
                                        <td class="text-right v-align-middle"><% detail.net_price | number:0 %></td>
                                        <td class="text-right v-align-middle"><% detail.net_price_amount | number:0 %></td>
                                        <td class="text-right v-align-middle" ng-if="type == 'all'"><% detail.export_price | number:0 %></td>
                                        <td class="text-right v-align-middle" ng-if="type == 'all'"><% detail.export_price_amount | number:0 %></td>
                                        <td class="text-right v-align-middle"><% (detail.allocated_price_amount - detail.net_price_amount) | number:0 %></td>
                                        <td class="text-right v-align-middle" ng-if="type == 'all'"><% detail.profit_loss | number:0 %></td>
                                    </tr>
                                    <tr ng-if="loading.detail">
                                        <td colspan="13"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ
                                            liệu
                                        </td>
                                    </tr>
                                    <tr ng-if="!loading.detail && (!details || !details.length)">
                                        <td colspan="13">Chưa có dữ liệu</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-right">
                                <ul uib-pagination ng-change="pageChangedDetail()" total-items="total_items_detail"
                                    ng-model="current.detail.page" max-size="10"
                                    class="pagination-sm" boundary-links="true" items-per-page="per_page"
                                    previous-text="‹" next-text="›" first-text="«" last-text="»">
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
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script>
        let type = @json($type);
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('detail', function($scope) {
            @include('partials.common-js.company-department-filter-singer-js')

            $scope.loading = {};
            $scope.brands = @json(\App\Model\Product\Brand::getForSelect());
            $scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
            $scope.groups = @json(\App\Model\Product\Group::getForSelect());
            $scope.current = {page: 1, detail: {page: 1}};
            $scope.buyType = @json($buyType);
            $scope.total_items = 0;
            $scope.total_items_detail = 0;
            $scope.per_page = 20;
            $scope.type = type;
            $scope.form = {
                company_id: '',
                department_id: '',
                part_id: '',
                employee_id: '',
                customer_id: '',
                date_from: '',
                date_to: '',
                brand_id: '',
                manufacture_id: '',
                group_id: '',
                buy_type: '',
                warehouses: [],
            };
            if (permissions['is_all_company']) {
                $scope.warehouses = @json(App\Model\Warehouse\Warehouse::getForSelect());
            } else {
                $scope.warehouses = @json(App\Model\Warehouse\Warehouse::getByCompany());
            }
            $scope.$watch('form.company_id', function () {
                if ($scope.form.company_id) {
                    $scope.warehouses = @json(App\Model\Warehouse\Warehouse::getForSelect()).filter(w => w.company_id == $scope.form.company_id);
                }
            })

            $scope.filter = function(page = 1) {
                $scope.current.page = page;
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('report.summary_sale.searchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                        type: type
                    },
                    success: function(response) {
                        if (response.success ) {
                            $scope.exportables = response.data.data;
                            $scope.total = response.total;
                            $scope.total_items = response.data.total;
                            $scope.current.page = response.data.current_page;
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

            $scope.filter(1);

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };
            $scope.product_id = '';
            $scope.showDetail = function(data) {
                $('#modal-detail').modal('show');
                $scope.product_id = data.product_id;
                $scope.product_code = data.product_code;
                $scope.product_name = data.product_name;
                $scope.current.detail.page = 1;
                $scope.filterDetail();
            }

            $scope.filterDetail = function () {
                // $scope.current.detail.page = 1;
                $scope.loading.detail = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('report.summary_sale.getReportSaleDetail') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        per_page: $scope.per_page,
                        current_page: $scope.current.detail.page,
                        product_id: $scope.product_id,
                        type: type,
                        ...$scope.form
                    },
                    success: function(response) {
                        if (response.success ) {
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

            $scope.pageChangedDetail = function() {
                $scope.filterDetail($scope.current.detail.page);
            };

            $scope.onClear = () => {
                for (const item in $scope.form) {
                    $scope.form[item] = '';
                }
                $scope.errors = {};
                $('.select2').trigger('change');
                $('.select2-customers').trigger('change');
                $scope.$applyAsync();
            }

            $scope.getContractLink = function (contract) {
                if (contract.type == 14 || contract.type == 15 || contract.type == 'App\\Model\\Sale\\Firm\\Contract\\FirmContract') {
                    return `<a target="_blank" href="/admin/sale/firm-contracts/${contract.contract_id}">${contract.contract_code}</a>`;
                } else {
                    return `<a target="_blank" href="/admin/customer-care/warranty_repair_contracts/${contract.contract_id}/show">${contract.contract_code}</a>`;
                }
                return '';
            }

            $(document).on('click', '.print-button', function(event) {
                let params = $scope.form;
                params.type = $scope.type;
                window.open($(this).data('href') + "?" + $.param(params) + "&per_page=999999999999999999", '_blank');
            })

            $(document).on('click', '.export-button', function (event) {
                let params = $scope.form;
                params.type = $scope.type;
                window.location.href = $(this).data('href') + "?" + $.param(params) + "&per_page=999999999999999999";
            })
        })
    </script>
@endsection
