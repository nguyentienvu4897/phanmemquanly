
@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Báo cáo chi tiết công nợ nhà cung cấp trong nước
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
                                <input class="form-control" date-form ng-model="form.startDate" ng-change="filter(1)">
                                <span class="text-danger">
                                    <% errors.startDate %>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label  class="required-label">Đến ngày</label>
                                <input class="form-control" date-form ng-model="form.endDate" ng-change="filter(1)">
                                <span class="text-danger">
                                    <% errors.endDate %>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Nhà cung cấp</label>
                                <select class="form-control select2-supplier" ng-model="form.customers" multiple>
                                    <option value="">Chọn nhà cung cấp</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Số hợp đồng</label>
                                <input class="form-control" ng-model="form.contract_code">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Số phải trả cuối kỳ</label>
                                <select class="form-control select2 amount_left_to_pay" ng-model="form.amount_left_to_pay">
                                    <option ng-repeat="s in amountLeftToPayOption" ng-value="s.id">
                                        <% s.name %>
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Phiếu xác nhận BH</label>
                                <input class="form-control" ng-model="form.firm_warranty_code">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Phiếu xử lý hàng thiếu</label>
                                <input class="form-control" ng-model="form.inventory_discrepancy_handling_import_code">
                            </div>
                        </div>

                        @include('partials.common.company-department-filter')
                        <div class="col-md-3">
                            <button class="btn btn-info" ng-click="getSupplierDebtDetailsData()">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>

                            <button class="btn btn-primary export-button" data-href="{{ route('saleReports.supplierDebtDetails.export') }}">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
                            </button>
                            <button class="btn btn-success refresh-button mr-1" ng-click="onClear()"><i
                                    class="fa fa-refresh"></i></button>
                        </div>
                    </div>
                    <div class="basic-table">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th rowspan="2">STT</th>
                                <th rowspan="2">Hợp đồng</th>
                                <th rowspan="2" style="white-space: normal;">Nhân viên</th>
                                <th rowspan="2" style="white-space: normal;">Số phải trả đầu kỳ</th>
                                <th colspan="3" style="white-space: normal;">Phát sinh mua trong kỳ (PS tăng)</th>
                                <th colspan="4" style="white-space: normal;">Số tiền đã thanh toán trong kỳ (PS giảm)</th>
                                <th rowspan="2" style="white-space: normal;">Số phải trả cuối kỳ</th>
                            </tr>
                            <tr>
                                <th style="white-space: normal;">Hàng hóa/Dịch vụ</th>
                                <th style="white-space: normal;">Điều chỉnh công nợ</th>
                                <th style="white-space: normal;">Cộng</th>
                                <th style="white-space: normal;">Xuất trả lại</th>
                                <th style="white-space: normal;">Đã thanh toán</th>
                                <th style="white-space: normal;">Điều chỉnh công nợ</th>
                                <th style="white-space: normal;">Cộng</th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-right">Tổng cộng</th>
                                <th class="text-right"><% dept_begin | number %></th>
                                <th class="text-right"><% summary.total_payable | number %></th>
                                <th class="text-right"><% summary.adjust_debt_has | number %></th>
                                <th class="text-right"><% (Number(summary.total_payable) + Number(summary.adjust_debt_has)) | number %></th>
                                <th class="text-right"><% summary.total_returned_debt | number %></th>
                                <th class="text-right"><% summary.total_paid | number %></th>
                                <th class="text-right"><% summary.adjust_debt | number %></th>
                                <th class="text-right"><% (Number(summary.total_returned_debt) + Number(summary.total_paid) + Number(summary.adjust_debt)) | number %></th>
                                <th class="text-right"><% summary.amount_left_to_pay | number %></th>
                            </tr>
                            </thead>
                            <tbody ng-cloak>
                            <tr ng-repeat="row in rows" ng-class="{'text-bold': row.fullname}">
                                <td><% row.number_order %></td>
                                <td colspan="2" ng-if="!row.fullname && !row.contractable">
                                    <span data-toggle="tooltip" title=""
                                          data-original-title="Phiếu báo có hoặc kế toán chưa được ghi nhận">-</span>
                                </td>
                                <td colspan="2" ng-if="row.fullname"><% row.code %> - <% row.fullname %></td>
                                <td ng-if="row.contractable">
                                    <span ng-bind-html="trustAsHtml(row.contractable.link)"></span>
                                </td>
                                <td ng-if="!row.fullname && row.contractable"><% row.contractable ? row.contractable.employee_create.info.fullname : '' %></td>
                                <td class="text-right"><% row.total_debt_1311_begin ? (row.total_debt_1311_begin | number) : '-' %></td>
                                <td class="text-right"><% isNumber(row.total_payable) ? (row.total_payable | number) : '-' %></td>
                                <td class="text-right"><% isNumber(row.adjust_debt_has) ? (row.adjust_debt_has | number) : '-' %></td>
                                <td class="text-right"><% (Number(row.adjust_debt_has) + Number(row.total_payable)) ? ((Number(row.adjust_debt_has) + Number(row.total_payable)) | number) : '-' %></td>
                                <td class="text-right"><% row.total_returned_debt ? (row.total_returned_debt | number) : '-' %></td>
                                <td class="text-right">
                                    <a href="#" ng-click="showInvoiceableDetail(row)">
                                        <% isNumber(row.total_paid) ? (row.total_paid | number) : '-' %>
                                    </a>
                                </td>
                                <td class="text-right">
                                     <a href="#" ng-click="showInvoiceableDetail(row, true)">
                                        <% isNumber(row.adjust_debt) ? (row.adjust_debt | number) : '-' %>
                                    </a>
                                </td>

                                <td class="text-right"><% (Number(row.total_returned_debt) + Number(row.adjust_debt) + Number(row.total_paid)) ? ((Number(row.total_returned_debt) + Number(row.adjust_debt) + Number(row.total_paid)) | number) : '-' %></td>
                                <td class="text-right"><% (row.amount_left_to_pay) | number %></td>
                            </tr>
                            <tr ng-if="!rows || !rows.length">
                                <td colspan="13">Chưa có dữ liệu</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="text-right">
                        <ul uib-pagination ng-change="pageChanged()" total-items="total_items"
                            ng-model="current.page" max-size="10"
                            class="pagination-sm" boundary-links="true" items-per-page="per_page"
                            previous-text="‹" next-text="›" first-text="«" last-text="»">
                        </ul>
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
            $scope.searchRequired = ['startDate', 'endDate'];
            @include('partials.common-js.company-department-filter-js')
            $scope.rows = [];
            $scope.summary = {};
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 15;
            $scope.amountLeftToPayOption = [
                {id: 1, name: 'Tất cả'},
                {id: 2, name: 'Dư nợ'},
                {id: 3, name: 'Dư có'},
            ]
            $scope.form.amount_left_to_pay = 1;
            setTimeout(() => {
                $('.amount_left_to_pay').trigger('change');
            }, 100);
            $scope.getSupplierDebtDetailsData = function(page) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                $scope.current.page = page;
                sendRequest({
                    type: 'GET',
                    url: "{{ route('saleReports.supplierDebtDetailsData') }}",
                    data: {
                        ...$scope.form,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page
                    },
                    success: function(response) {
                        if (response.success) {
                            $scope.rows = response.data.data;
                            $scope.total_items = response.data.total;
                            $scope.current.page = response.data.current_page;
                            $scope.summary = response.summary;
                            $scope.dept_begin = response.dept_begin
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            };

            $scope.pageChanged = function () {
                $scope.getSupplierDebtDetailsData($scope.current.page);
            };

            $('.select2-supplier').select2({
            placeholder: "Nhập tên, số điện thoại hoặc mã NCC để tìm kiếm.",
            allowClear: true,
            ajax: {
                delay: 350,
                url: '{{ route('suppliers.searchSupplierByKeywords') }}',
                data: function (params) {
                    return {
                        keywords: params.term
                    };
                },
                dataType: 'json',
                processResults: function (data) {
                    let customers = data.data.map(c => { return  {id: c.id, text: (c.code + ' - ' + c.fullname)}})
                    return {
                        results: customers
                    };
                }
            }
        });

            $scope.trustAsHtml = function(html) {
                html = (""+html).replace(/<a\s+href=/gi, '<a target="_blank" href=')
                return $sce.trustAsHtml(html);
            };

            $scope.showInvoiceableDetail = function (row, debt_1311 = false) {
                $scope.currentFilter = {
                    supplier_id: row.supplier_id ? row.supplier_id : row.id,
                    contractable_id: row.contractable_id,
                    contractable_type: row.contractable_type,
                    contractable_is_null: !row.fullname && !row.contractable,
                    debt_1311
                }
                $scope.billIncomesModal.open();
            }

            $scope.isNumber = function (val) {
                return Number(val) !== 0;
            }

            $scope.Number = function (val) {
                return Number(val);
            }

            $scope.billIncomesModal = new BaseSearchModal({
                title: "Chi tiết số tiền đã thanh toán",
                ajax: {
                    url: "{!! route('account-detail.getInvoiceableDetail') !!}",
                    data: function (d, context) {
                        Object.keys($scope.currentFilter).forEach(key => {
                            d[key] = $scope.currentFilter[key];
                        })
                        d._type = 'all';
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT", class: "text-center"},
                    {data: 'code',orderable: false ,title: "Số phiếu", class: "text-center"},
                    {data: 'money_value_exchange',orderable: false ,title: "Số tiền", class: "text-right"},
                    {data: 'created_at',orderable: false ,title: "Ngày lập", class: "text-left"},
                    {data: 'created_by', orderable: false,title: "Người lập", class: "text-left"}
                ],
            });

            $(document).on('click', '.export-button', function(event) {
                event.preventDefault();
                window.location.href = $(this).data('href') + "?" + $.param($scope.form) + '&per_page=99999999999999999999';
            })
        })
    </script>
@endsection
