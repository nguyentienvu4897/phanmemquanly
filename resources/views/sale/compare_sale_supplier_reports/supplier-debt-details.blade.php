
@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Bảng đối chiếu công nợ 1 nhà cung cấp trong nước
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
                                <label class="required-label">Nhà cung cấp</label>
                                <select class="form-control select2-supplier" ng-model="form.customers" multiple>
                                    <option value="">Chọn nhà cung cấp</option>
                                </select>
                                <span class="text-danger" ng-if="errors.customers">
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

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Phiếu xác nhận BH</label>
                                <input class="form-control" ng-model="form.firm_warranty_code">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Phiếu xử lý hàng thiếu NK</label>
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
                            <a href="<% (!loading.search && rows && rows.length) ? printURL() : 'javascript:void(0);' %>" target="_blank" class="btn btn-primary text-light" ng-disabled="loading.search || !(rows && rows.length)">
                                <i ng-if="!loading.search" class="fa fa-print"></i>
                                <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                                In
                            </a>

                            <button class="btn btn-primary export-button" data-href="{{route('saleReports.compareSupplierDebtDetailsData.export')}}">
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
                                    <th rowspan="2">Ngày chứng từ</th>
                                    <th rowspan="2">Số chứng từ</th>
                                    <th rowspan="2">Diễn giải</th>
                                    <th rowspan="2" style="white-space: normal;">Số phải trả đầu kỳ</th>
                                    <th colspan="3" style="white-space: normal;">Giá trị hàng mua trong kỳ (PS Tăng)</th>
                                    <th colspan="4" style="white-space: normal;">Số tiền đã thanh toán trong kỳ (PS giảm)</th>
                                    <th rowspan="2" style="white-space: normal;">Số phải trả cuối kỳ</th>
                                </tr>
                                <tr>
                                    <th style="white-space: normal;">Hàng hóa/Chi phí</th>
                                    <th style="white-space: normal;">Điều chỉnh công nợ</th>
                                    <th style="white-space: normal;">Cộng</th>
                                    <th style="white-space: normal;">Xuất trả lại</th>
                                    <th style="white-space: normal;">Đã thanh toán</th>
                                    <th style="white-space: normal;">Điều chỉnh công nợ</th>
                                    <th style="white-space: normal;">Cộng</th>
                                </tr>
                            </thead>
                            <tbody ng-cloak>
                                <tr  ng-if="!loading.search && rows && rows.length" ng-repeat-start="(sk, row) in rows" class="text-bold">
                                    <td><% ((current.page - 1) * per_page) + sk + 1 %></td>
                                    <td colspan="3">
                                        <% row.supplier.fullname %>
                                    </td>
                                    <td class="text-right"><% row.total_debt_1311_begin | numberOrHyphen %></td>
                                    <td class="text-right"><% row.total_payable | numberOrHyphen %></td>
                                    <td class="text-right"><% row.adjust_debt_has | numberOrHyphen %></td>
                                    <td class="text-right"><% row.total_adjust_debt_has | numberOrHyphen %></td>
                                    <td class="text-right"><% row.total_returned_debt | numberOrHyphen %></td>
                                    <td class="text-right"><% row.total_paid | numberOrHyphen %></td>
                                    <td class="text-right"><% row.adjust_debt | numberOrHyphen %></td>
                                    <td class="text-right"><% row.total_return | numberOrHyphen %></td>
                                    <td class="text-right"><% row.amount_left_to_pay | numberOrHyphen %></td>
                                </tr>
                                    <tr  ng-if="!loading.search && rows && rows.length" ng-repeat-start="(ck, c) in row.contracts">
                                        <td><% ((current.page - 1) * per_page) + sk + 1 %>.<% ck + 1 %></td>
                                        <td colspan="3">
                                            <span ng-bind-html="trustAsHtml(c.contractable.link)"></span>
                                        </td>
                                        <td class="text-right"><% c.total_debt_1311_begin | numberOrHyphen %></td>
                                        <td class="text-right"><% c.total_payable | numberOrHyphen %></td>
                                        <td class="text-right"><% c.adjust_debt_has | numberOrHyphen %></td>
                                        <td class="text-right"><% c.total_adjust_debt_has | numberOrHyphen %></td>
                                        <td class="text-right"><% c.total_returned_debt | numberOrHyphen %></td>
                                        <td class="text-right"><% c.total_paid | numberOrHyphen %></td>
                                        <td class="text-right"><% c.adjust_debt | numberOrHyphen %></td>
                                        <td class="text-right"><% c.total_return | numberOrHyphen %></td>
                                        <td class="text-right"><% c.amount_left_to_pay | numberOrHyphen %></td>
                                    </tr>
                                        <tr ng-if="!loading.search && rows && rows.length" ng-repeat="(ik, i) in c.invoiceable">
                                            <td><% ((current.page - 1) * per_page) + sk + 1 %>.<% ck + 1 %>.<% ik + 1 %></td>
                                            <td><% i.date %></td>
                                            <td compile="getLink(i)"></td>
                                            <td><% i.note ? i.note : '-' %></td>
                                            <td class="text-right">-</td>
                                            <td class="text-right"><% i.total_payable | numberOrHyphen %></td>
                                            <td class="text-right"><% i.adjust_debt_has | numberOrHyphen %></td>
                                            <td class="text-right"><% i.total_adjust_debt_has | numberOrHyphen %></td>
                                            <td class="text-right"><% i.total_returned_debt | numberOrHyphen %></td>
                                            <td class="text-right"><% i.total_paid | numberOrHyphen %></td>
                                            <td class="text-right"><% i.adjust_debt | numberOrHyphen %></td>
                                            <td class="text-right"><% i.total_return | numberOrHyphen %></td>
                                            <td class="text-right"><% i.amount_left_to_pay | numberOrHyphen %></td>
                                        </tr>
                                    <tr ng-repeat-end></tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-if="loading.search">
                                    <td colspan="13"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr  ng-if="!loading.search && (!rows || !rows.length)">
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
                                <th>Mã hàng hóa</th>
                                <th>Tên hàng hóa</th>
                                <th>Đơn vị tính</th>
                                <th>Số lượng</th>
                                <th>Đơn giá</th>
                                <th>Thành tiền</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="product in products" class="ng-scope">
                                <td class="ng-binding"><% $index + 1 %></td>
                                <td class="ng-binding"><% product.lot.code %></td>
                                <td class="ng-binding"><% product.lot.product_name %></td>
                                <td class="ng-binding"><% product.lot.unit_name %></td>
                                <td class="ng-binding"><% product.lot.qty %></td>
                                <td class="text-right"><% product.allocated_price | number:0 %></td>
                                <td class="text-right"><% (product.lot.qty * product.allocated_price) | number:0 %></td>
                            </tr>
                            </tbody>
                        </table>

                        <table class="table table-bordered no-more-tables table-head-border table-hover" ng-if="modalType == 'export'">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Mã hàng hóa</th>
                                <th style="min-width: 250px">Tên hàng hóa</th>
                                <th>Đơn vị tính</th>
                                <th>Số lượng</th>
                                <th>Đơn giá</th>
                                <th>Thành tiền</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="product in products" class="ng-scope">
                                <td class="ng-binding"><% $index + 1 %></td>
                                <td class="ng-binding"><% product.lot.code %></td>
                                <td class="ng-binding"><% product.lot.product_name %></td>
                                <td class="ng-binding"><% product.lot.unit_name %></td>
                                <td class="text-center"><% product.lot.qty | number %></td>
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
            $scope.summary = {};
            $scope.loading = {};
            $scope.total_debt = 0;
            $scope.total_debt_have = 0;
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 15;
            $scope.modalTitle = "";
            $scope.modalType = '';
            $scope.products = [];
            $scope.detail_link = '#';
            $scope.form.amount_left_to_pay = 1;
            setTimeout(() => {
                $('.amount_left_to_pay').trigger('change');
            }, 100);
            $scope.pageChanged = function () {
                $scope.filter($scope.current.page);
            };

            $scope.isNumber = function (val) {
                return Number(val) ? true : false;
            }
            $scope.getSupplierDebtDetailsData = function(page) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                draw++;
                $scope.current.page = page;
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('saleReports.compareSupplierDebtDetailsData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                        draw: draw
                    },
                    success: function(response) {
                        if (response.success && response.draw == draw) {
                            $scope.rows = response.data.data;
                            $scope.current.page = response.data.current_page;
                            $scope.total_items = response.data.total;
                        } else {
                            toastr.warning(response.message);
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


            $scope.isNumber = function (val) {
                return Number(val) !== 0;
            }

            $scope.Number = function (val) {
                return Number(val);
            }

            $scope.getLink = function (obj) {
                let html = '';
                if (obj.invoiceable_type === "App\\Model\\Warehouse\\ProductExport") {
                    return `<a href="javascript:void(0)" ng-click="showDetail(row)">${obj.invoiceable.code } (${obj.product_export_request_code })</a>`
                }  else if (obj.invoiceable_type === "App\\Model\\Warehouse\\ProductImport")  {
                    return `<a href="${ obj.detail_link }" target="_blank">${ obj.invoiceable.code }</a> (<a href="${ obj.product_import_request_link }" target="_blank">${ obj.product_import_request_code }</a>)`
                    //return `<a href="javascript:void(0)" ng-click="showDetail(row)">${ obj.invoiceable.code } (${ obj.product_import_request_code })</a>`
                } else if (obj.invoiceable_type === "App\\Model\\Warehouse\\BorrowSell")  {
                    return `<a href="javascript:void(0)" ng-click="showDetail(row)">${ obj.invoiceable.code } (${ obj.borrow_sell_request_code })</a>`
                } else if (obj.invoiceable_type === "App\\Model\\Accounting\\DeclareDebtSupplierBeginning" ) {
                    return `<a href="${ obj.detail_link }" target="_blank">${ obj.invoiceable.code }</a>`
                } else if (obj.invoiceable_type === "App\\\Model\\\IncomeExpenditure\\\BillAdjustDept" ) {
                    html = `<a href="${ obj.detail_link }" target="_blank">${ obj.invoiceable.code }</a>`;
                    if (obj.bill_adjust_dept_request_code) {
                        html += ` (${ obj.bill_adjust_dept_request_code })`;
                    }
                    return html;
                } else if (obj.invoiceable_type === "App\\Model\\IncomeExpenditure\\BillPayment" ) {
                    html = `<a href="${ obj.detail_link }" target="_blank">${ obj.invoiceable.code }</a>`;
                    if (obj.bill_payment_request_code) {
                        html += ` (${ obj.bill_payment_request_code })`;
                    }
                    return html;
                } else if (obj.invoiceable_type === "App\\Model\\IncomeExpenditure\\BillPaymentAuthorization" ) {
                    html = `<a href="${ obj.detail_link }" target="_blank">${ obj.invoiceable.code }</a>`;
                    if (obj.bill_payment_authorization_request_code) {
                        html += ` (${ obj.bill_payment_authorization_request_code })`;
                    }
                    return html;
                } else if(obj.detail_link) {
                    return `<a href="${ obj.detail_link }" target="_blank">${ obj.invoiceable.code }</a>`
                }
                else {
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
                event.preventDefault();
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.location.href = $(this).data('href') + "?" + $.param($scope.form) + '&per_page=99999999999999999999';
            })

            $scope.printURL = function() {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                let params = $scope.form;
                params.draw = draw;
                params.expand = $scope.form.expand;
                Object.keys(params).forEach(function (index) {
                    if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
                })
                return `/admin/sale/reports/compare-supplier-debt-details/print?${$.param(params)}&per_page=99999999999999999`;
            }
        })
    </script>
@endsection
