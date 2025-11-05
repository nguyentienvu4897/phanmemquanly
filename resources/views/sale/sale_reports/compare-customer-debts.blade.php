@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Bảng đối chiếu công nợ 1 khách hàng
@endsection

@section('content')
    <div class="row" ng-controller="saleReport">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="row mb-2">
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Từ ngày</label>
                                <input class="form-control" date-form ng-model="form.startDate">
                                <span class="text-danger">
                                    <% errors.startDate %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Đến ngày</label>
                                <input class="form-control" date-form ng-model="form.endDate">
                                <span class="text-danger">
                                    <% errors.endDate %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Khách hàng</label>
                                <select class="form-control select2-customers" ng-model="form.customers" multiple>
                                    <option value="">Chọn khách hàng</option>
                                </select>
                                <span class="text-danger">
                                    <% errors.customers %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Số hợp đồng</label>
                                <input class="form-control" ng-model="form.contract_code">
                            </div>
                        </div>
                        @include('partials.common.company-department-filter')
                        <div class="col-md-4">
                            <button class="btn btn-info" ng-click="filter()">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                            <button class="btn btn-success refresh-button" ng-click="onClear()"><i
                                class="fa fa-refresh"></i></button>
                            <button class="btn btn-primary export-button" data-href="{{route('saleReports.compareCustomerDebts.export')}}">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
                            </button>
                            <button class="btn btn-primary print-button mr-1" data-href="{{route('saleReports.compareCustomerDebts.print')}}">
                                <i class ="fa fa-print"></i>
                                In
                            </button>
                        </div>
                    </div>

                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Ngày chứng từ</th>
                            <th rowspan="2">Số chứng từ</th>
                            <th rowspan="2">Diễn giải</th>
                            <th rowspan="2">Số dư đầu kỳ</th>
                            <th colspan="2">Phát sinh tăng trong kì</th>
                            <th colspan="3">Phát sinh giảm trong kì</th>
                            <th rowspan="2">Trả lại tiền thừa</th>
                            <th rowspan="2">Số dư cuối kì</th>
                        </tr>
                        <tr>
                            <th>Hàng hóa/Dịch vụ</th>
                            <th>Điều chỉnh công nợ</th>
                            <th>Nhập trả lại</th>
                            <th>Đã thanh toán</th>
                            <th>Điều chỉnh công nợ</th>
                        </tr>
                        <tr class="text-bold">
                            <th colspan="4" class="text-right">Tổng cộng</th>
                            <th class="text-right"><% dept_begin | numberOrHyphen %></th>
                            {{-- Tổng phải thanh toán --}}
                            <th class="text-right"><% summary.total_payable | numberOrHyphen %></th>
                            <th class="text-right"><% summary.adjust_debt | numberOrHyphen %></th>
                            <th class="text-right"><% summary.total_returned | numberOrHyphen %></th>
                            <th class="text-right"><% summary.total_paid | numberOrHyphen %></th>
                            <th class="text-right"><% summary.adjust_has | numberOrHyphen %></th>
                            <th class="text-right"><% summary.total_debt_1311 | numberOrHyphen %></th>
                            <th class="text-right"><% (summary.amount_left_to_pay + dept_begin) | numberOrHyphen %></th>
                        </tr>
                        </thead>
                        <tbody ng-cloak>
                        <tr ng-repeat="row in rows" ng-class="{'text-bold': row.link, 'text-product-export': row.customClass}">
                            <td><% row.number_order %></td>
                            <td><% row.date %></td>
                            <td ng-if="row.link">
                                <span ng-bind-html="trustAsHtml(row.link)" ng-if="row.link"></span>
                            </td>
                            <td compile="getLink(row)" ng-if="!row.link"></td>
                            <td><% row.note %></td>
                            <td class="text-right"><% row.total_debt_1311_begin | numberOrHyphen %></td>
                            <td class="text-right"><% row.total_payable | numberOrHyphen %></td>
                            <td class="text-right"><% row.adjust_debt | numberOrHyphen %></td>
                            <td class="text-right"><% row.total_returned | numberOrHyphen %></td>
                            <td class="text-right"><% row.total_paid | numberOrHyphen %></td>
                            <td class="text-right"><% row.adjust_has | numberOrHyphen %></td>
                            <td class="text-right"><% row.total_debt_1311 | numberOrHyphen %></td>
                            <td class="text-right"><% row.amount_left_to_pay | numberOrHyphen %></td>
                        </tr>
                        <tr ng-if="!rows || !rows.length">
                            <td colspan="8">Chưa có dữ liệu</td>
                        </tr>
                        </tbody>
                    </table>
                    <div class="text-right" ng-if="rows.length">
                        <ul uib-pagination ng-change="pageChanged()" total-items="total_items" ng-model="current.page"
                            max-size="10"
                            class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹"
                            next-text="›" first-text="«" last-text="»">
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="productsModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-large">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold"><% modalTitle %></h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered no-more-tables table-head-border" ng-if="modalType == 'import'">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên hàng hóa</th>
                                <th>Model</th>
                                <th>Mã hàng hóa</th>
                                <th>Thương hiệu</th>
                                <th>Đơn vị tính</th>
                                <th>Số lượng</th>
                                <th>Giá niêm yết</th>
                                <th>Giảm giá bán</th>
                                <th>Đơn giá bán</th>
                                <th>Thành tiền bán</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="product in products" class="ng-scope">
                                <td class="ng-binding"><% $index + 1 %></td>
                                <td class="ng-binding"><% product.lot.product_name %></td>
                                <td class="ng-binding"><% product.lot.model_name %></td>
                                <td class="ng-binding"><% product.lot.code %></td>
                                <td class="ng-binding"><% product.lot.brand_name %></td>
                                <td class="ng-binding"><% product.lot.unit_name %></td>
                                <td class="ng-binding"><% product.lot.qty %></td>
                                <td class="text-right"><% product.price | number:0 %></td>
                                <td class="text-right"><% (product.price - product.allocated_price) | number:0 %></td>
                                <td class="text-right"><% product.allocated_price | number:0 %></td>
                                <td class="text-right"><% (product.lot.qty * product.allocated_price) | number:0 %></td>
                            </tr>
                            </tbody>
                        </table>

                        <table class="table table-bordered no-more-tables table-head-border table-hover" ng-if="modalType == 'export'">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th style="min-width: 250px">Tên hàng hóa</th>
                                <th>Model</th>
                                <th>Mã hàng hóa</th>
                                <th>Đơn vị tính</th>
                                <th>SL đề nghị</th>
                                <th>SL thực xuất</th>
                                <th>Giá niêm yết</th>
                                <th>Giảm giá bán</th>
                                <th>Đơn giá bán</th>
                                <th>Thành tiền bán</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="product in products" class="ng-scope">
                                <td class="ng-binding"><% $index + 1 %></td>
                                <td class="ng-binding"><% product.lot.product_name %></td>
                                <td class="ng-binding"><% product.lot.model_name %></td>
                                <td class="ng-binding"><% product.lot.code %></td>
                                <td class="ng-binding"><% product.lot.unit_name %></td>
                                <td class="text-center"><% product.lot.request_qty | number %></td>
                                <td class="text-center"><% product.lot.qty | number %></td>
                                <td class="text-right"><% product.price | number %></td>
                                <td class="text-right"><% (product.price - product.allocated_price) | number %></td>
                                <td class="text-right"><% product.allocated_price | number %></td>
                                <td class="text-right"><% (product.lot.qty * product.allocated_price) | number %></td>
                            </tr>
                            </tbody>
                        </table>

                        <table class="table table-bordered no-more-tables table-head-border" ng-if="modalType == 'borrow_sell'">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên hàng hóa</th>
                                <th>Model</th>
                                <th>Mã hàng hóa</th>
                                <th>Đơn vị tính</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-right">Giá niêm yết</th>
                                <th class="text-right">Giảm giá</th>
                                <th class="text-right">Đơn giá bán</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="product in products">
                                <td class="text-center"><% $index + 1 %></td>
                                <td><% product.product_name %></td>
                                <td><% product.model_name %></td>
                                <td><% product.code %></td>
                                <td><% product.unit_name %></td>
                                <td><% product.qty %></td>
                                <td class="text-right"><% product.price | number %></td>
                                <td class="text-right"><% (product.price - product.allocated_price) | number %></td>
                                <td class="text-right"><% product.allocated_price | number %></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <a class="btn btn-success" href="<% detail_link %>" target="_blank">Chi tiết</a>
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i> Hủy</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('saleReport', function ($scope, $http, $sce, $rootScope) {
            $scope.searchRequired = ['customers', 'startDate', 'endDate'];
            @include('partials.common-js.company-department-filter-js')
            $scope.rows = [];
            $scope.total_debt = 0;
            $scope.total_debt_have = 0;
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 15;
            $scope.modalTitle = "";
            $scope.modalType = '';
            $scope.products = [];
            $scope.detail_link = '#';

            $scope.pageChanged = function () {
                $scope.filter($scope.current.page);
            };

            $scope.isNumber = function (val) {
                return Number(val) ? true : false;
            }

            $scope.filter = function (page = 1) {
                $scope.current.page = page;
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                $scope.loading = true;
                sendRequest({
                    type: 'GET',
                    url: "{{ route('saleReports.compareCustomerDebtsData') }}",
                    data: {
                        ...$scope.form,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page
                    },
                    success: function (response) {
                        if (response.success) {
                            $scope.rows = response.data;
                            $scope.total_items = response.total;
                            $scope.current.page = response.current_page;
                            $scope.summary = response.summary;
                            $scope.dept_begin = response.dept_begin
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            };

            $scope.getLink = function (obj) {
                console.log(obj);
                if (obj.invoiceable_type === "App\\Model\\Warehouse\\ProductExport") {
                    return `<a href="javascript:void(0)" ng-click="showDetail(row)">${obj.invoiceable.code } (${obj.product_export_request_code })</a>`
                }  else if (obj.invoiceable_type === "App\\Model\\Warehouse\\ProductImport")  {
                    return `<a href="${ obj.detail_link }" target="_blank">${ obj.invoiceable.code } (${ obj.product_import_request_code })</a>`
                } else if (obj.invoiceable_type === "App\\Model\\Warehouse\\BorrowSell")  {
                    return `<a href="javascript:void(0)" ng-click="showDetail(row)">${ obj.invoiceable.code } (${ obj.borrow_sell_request_code })</a>`
                } else if(obj.detail_link) {
                    return `<a href="${ obj.detail_link }" target="_blank">${ obj.invoiceable.code }</a>`
                } else {
                    return `<a href="${ obj.invoiceable.detail_link }" target="_blank">${ obj.invoiceable.code }</a>`
                }
            }

            $scope.showDetail = function (obj) {
                let type;
                $scope.modalTitle = 'Danh sách hàng hóa: '
                if (obj.invoiceable_type.includes('ProductExport')) {
                    type = 'export'
                    $scope.modalTitle += `Phiếu xuất hàng - ${obj.invoiceable.code}`
                } else if (obj.invoiceable_type.includes('ProductImport')) {
                    type = 'import'
                    $scope.modalTitle += `Phiếu nhập hàng - ${obj.invoiceable.code}`
                } else if (obj.invoiceable_type.includes('BorrowSell')) {
                    type = 'borrow_sell'
                    $scope.modalTitle += `Phiếu xuất bán hàng mượn - ${obj.invoiceable.code}`
                }
                $scope.modalType = type;
                $scope.loading = true;
                const filters = {type, id: obj.invoiceable_id}
                $.get("{{ route('searchProductImportExport') }}", filters, function(response) {
                    if (response.success) {
                        $scope.products = response.data.products;
                        $scope.detail_link = response.data.detail_link;
                        $('#productsModal').modal('show')
                        $scope.$apply();
                        $scope.loading = false;
                    }
                });
            }

            $(document).on('click', '.export-button', function(event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.location.href = $(this).data('href') + "?" + $.param($scope.form) + '&per_page=999999999999999999999999999';
            })

            $(document).on('click', '.print-button', function(event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.open( $(this).data('href') + "?" + $.param($scope.form) + '&per_page=999999999999999999999999999', "_blank");
            })
        })
    </script>
@endsection
