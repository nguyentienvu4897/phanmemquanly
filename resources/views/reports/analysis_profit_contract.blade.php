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
        .basic-table .head-col-1 {
            min-width: 60px;
            position: sticky;
            left: 0;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
        .basic-table .head-col-2 {
            position: sticky;
            left: 60px;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
    </style>
@endsection

@section('title')
    Báo cáo phân tích lãi lỗ theo hỗ trợ hạch toán hợp đồng
@endsection

@section('content')
    <div ng-controller="commissionQuarter">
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
                                    <label>Hợp đồng</label>
                                    <input class="form-control" ng-model="form.contract_code">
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
                                    <label>Chỉ tiêu</label>
                                    <select class="form-control" ng-model="form.target">
                                        <option value="">Chọn chỉ tiêu</option>
                                        <option value="1">Lãi</option>
                                        <option value="2">Lỗ</option>
                                    </select>
                                </div>
                            </div>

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
                                    <input class="form-control date" ng-model="form.date_to" >
                                    <span class="text-danger">
                                        <% errors.date_to %>
                                    </span>
                                </div>
                            </div>

                        </div>
                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filter(1, true)" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                            {{-- <button class="btn btn-primary print-button" data-href="{{route('report.commission_settlement_quarter.print')}}">
                                <i class ="fa fa-print"></i>
                                In
                            </button>
                            <button class="btn btn-primary export-button"
                                    data-href="{{route('report.commission_settlement_quarter.export')}}">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
                            </button> --}}
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                <tr>
                                    <th class="space-normal v-align-middle head-col-1">STT</th>
                                    <th class="space-normal v-align-middle td-width-350 head-col-2">Mã hàng hóa/Dịch vụ</th>
                                    <th class="space-normal v-align-middle td-width-300">Tên hàng hóa/Dịch vụ</th>
                                    <th class="space-normal v-align-middle">ĐVT</th>
                                    <th class="space-normal v-align-middle">SL</th>
                                    <th class="space-normal v-align-middle">Đơn giá HĐ</th>
                                    <th class="space-normal v-align-middle">Đơn giá bán sau giảm</th>
                                    <th class="space-normal v-align-middle">Đơn giá net</th>
                                    <th class="space-normal v-align-middle">Đơn giá vốn</th>
                                    <th class="space-normal v-align-middle">Thành tiền HĐ</th>
                                    <th class="space-normal v-align-middle">Thành tiền bán</th>
                                    <th class="space-normal v-align-middle">Thành tiền net</th>
                                    <th class="space-normal v-align-middle">Thành tiền vốn</th>
                                    <th class="space-normal v-align-middle">Chênh lệch (Bán - Net)</th>
                                    <th class="space-normal v-align-middle">Lãi lỗ (Bán - Vốn)</th>
                                </tr>
                                <tr class="text-bold-small">
                                    <th colspan="9">Tổng cộng</th>
                                    <th class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(summary.amount_price_contract))"></span></th>
                                    <th class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(summary.amount_sell_price))"></span></th>
                                    <th class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(summary.amount_net_price))"></span></th>
                                    <th class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(summary.amount_import_price))"></span></th>
                                    <th class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(summary.diff))"></span></th>
                                    <th class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(summary.profit_loss))"></span></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr class="text-bold-small" style="font-size: 13px" ng-if="!loading.search && data && data.length" ng-repeat-start="department in data track by $index">
                                    <td class="text-left v-align-middle head-col-1"><b><% convertToRoman(department.index) %></b></td>
                                    <td class="text-left v-align-middle head-col-2"><% department.department_name %></td>
                                    <td colspan="7" class="space-normal v-align-middle"></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(department.amount_price_contract))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(department.amount_sell_price))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(department.amount_net_price))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(department.amount_import_price))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(department.diff))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(department.profit_loss))"></span></td>
                                </tr>
                                <tr class="text-bold-small" style="font-size: 13px" ng-repeat-start="employee in department.employees track by $index">
                                    <td class="text-left v-align-middle head-col-1"><b><% employee.index %></b></td>
                                    <td class="text-left v-align-middle head-col-2"><% employee.employee_code %> - <% employee.employee_name %></td>
                                    <td colspan="7" class="space-normal v-align-middle"></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(employee.amount_price_contract))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(employee.amount_sell_price))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(employee.amount_net_price))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(employee.amount_import_price))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(employee.diff))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(employee.profit_loss))"></span></td>
                                </tr>
                                <tr class="text-bold-small text-primary"  ng-repeat-start="contract in employee.contracts track by $index">
                                    <td class="text-left v-align-middle head-col-1">
                                        <b><% employee.index %>.<% contract.index %></b>

                                    </td>
                                    <td class="text-left v-align-middle head-col-2 td-width-350">
                                        <a href="/admin/sale/firm-contracts/<% contract.contract_id %>" target="_blank">
                                            <% contract.contract_code %>
                                        </a>
                                        <span class="text-default cursor-pointer" title="xem chi tiết" ng-click="toggleExpand()"><i class="fa fa-info-circle"></i></span>
                                        <div><% contract.customer_code %> - <% contract.customer_name %></div>
                                    </td>
                                    <td colspan="7" class="space-normal v-align-middle"></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(contract.amount_price_contract))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(contract.amount_sell_price))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(contract.amount_net_price))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(contract.amount_import_price))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(contract.diff))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(contract.profit_loss))"></span></td>
                                </tr>

                                <tr ng-if="form.expand" ng-repeat="product in contract.products track by $index">
                                    <td class="text-left v-align-middle head-col-1"><b><% employee.index %>.<% contract.index %>.<% product.index %></b></td>
                                    <td class="text-left v-align-middle head-col-2 td-width-350"><% product.code %></td>
                                    <td class="td-width-300"><% product.name %></td>
                                    <td class="space-normal v-align-middle text-right"><% product.unit_name %></td>
                                    <th class="space-normal v-align-middle text-right"><% product.qty | number %></th>
                                    <td class="space-normal v-align-middle text-right"><% product.price_contract | number:0 %></td>
                                    <td class="space-normal v-align-middle text-right"><% product.sell_price | number:0 %></td>
                                    <td class="space-normal v-align-middle text-right"><% product.net_price | number:0 %></td>
                                    <td class="space-normal v-align-middle text-right"><% product.import_price | number:0 %></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(product.amount_price_contract))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(product.amount_sell_price))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(product.amount_net_price))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(product.amount_import_price))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(product.diff))"></span></td>
                                    <td class="space-normal v-align-middle text-right"><span ng-bind-html="trustAsHtml(getAmount(product.profit_loss))"></span></td>
                                </tr>

                                <tr ng-repeat-end></tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-repeat-end></tr>

                                <tr ng-if="loading.search">
                                    <td colspan="15"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data || !data.length)">
                                    <td colspan="15">Chưa có dữ liệu</td>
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

    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script>
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('commissionQuarter', function($scope) {
            @include('partials.common-js.company-department-filter-singer-js')
            $scope.years = @json(\App\Model\Common\Company::getYears());
            $scope.loading = {};
            $scope.contracts = [];
            $scope.current = {page: 1, detail: {page: 1}};
            $scope.total_items = 0;
            $scope.total_item_details = 0;
            $scope.per_page = 30;
            $scope.form = {
                company_id: '',
                department_id: '',
                part_id: '',
                employee_id: '',
                customer_id: '',
                contract_code: '',
                date_from: '',
                date_to: '',
            };

            // Định nghĩa getter và setter cho `expand`
            Object.defineProperty($scope.form, 'expand', {
                get: function() {
                    return this._expand || false; // Giá trị mặc định là `false`
                },
                set: function(value) {
                    this._expand = !!value; // Ép giá trị về kiểu boolean
                }
            });

            // Cách sử dụng
            $scope.form.expand = false; // Gọi setter

            // Hàm toggle expand
            $scope.toggleExpand = function() {
                $scope.form.expand = !$scope.form.expand; // Đảo giá trị
                console.log('Current expand value:', $scope.form.expand); // Kiểm tra giá trị mới
            };

            $scope.convertToRoman = convertToRoman;
            let onload = false;
            const urlParams = new URLSearchParams(window.location.search);
            let arr = {...$scope.form};
            for (const item in arr) {
                if (urlParams.get(item)) {
                    onload = true;
                    $scope.form = {...$scope.form, [item]: urlParams.get(item)}
                }
            }
            if (urlParams.get('created_at')) {
                onload = true;
                let created_at = urlParams.get('created_at');
                $scope.form.date_from = created_at;
                $scope.form.date_to = created_at;
            }



            $scope.checkConditionSearch = () => {
                $scope.errors = {};
                let status = true;
                let search_requires = ['date_from', 'date_to'];
                search_requires.forEach(function (item) {
                    if (!$scope.form[item] && !$scope.form.contract_code) {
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
                    type: 'GET',
                    url: "{{ route('report.analysisProfitContract.searchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        reload: reload,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                    },
                    success: function(response) {
                        if (response.success ) {
                            $scope.data = response.data.data;
                            $scope.summary = response.summary;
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

            if (onload) {
                $scope.filter(1);
            }

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $scope.getAmount = function (amount) {
                if (typeof amount == "undefined") return;
                if (amount < 0) {
                    return `<span class="text-danger">(${roundNumber(Math.abs(amount)).toLocaleString('en')})</span>`;
                }
                return `<span>${roundNumber(Math.abs(amount), 0).toLocaleString('en')}</span>`;
            }


            $scope.clear = function () {
                for (const item in $scope.form_detail) {
                    $scope.form_detail[item] = '';
                }
                $scope.errors = {};
                $scope.$applyAsync();
                $('.select2-customers-in-modal').trigger('change');
            }


            $(document).on('click', '.print-button', function(event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.open($(this).data('href') + "?" + $.param($scope.form), '_blank');
            })

            $(document).on('click', '.export-button', function (event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.location.href = $(this).data('href') + "?" + $.param($scope.form);
            })
        })
    </script>
@endsection
