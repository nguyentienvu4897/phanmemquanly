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
    Báo cáo doanh số nhập mua hàng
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
                                    <label class="required-label">Báo cáo theo</label>
                                    <select class="form-control select2" ng-model="form.type_report" ng-change="changeForm()">
                                        <option value="">Chọn loại</option>
                                        <option ng-repeat="b in type_reports" ng-value="b.id" ng-selected="form.type_report == b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.type_report %>
                                    </span>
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
                                    <input class="form-control date" ng-model="form.date_to">
                                    <span class="text-danger">
                                        <% errors.date_to %>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Nhà cung cấp</label>
                                    <select class="form-control select2" ng-model="form.supplier_id">
                                        <option value="">Chọn nhà cung cấp</option>
                                        <option ng-repeat="b in suppliers" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hợp đồng</label>
                                    <input class="form-control" ng-model="form.contract_code" />
                                </div>
                            </div>

                            <div class="col-md-3" ng-if="form.type_report == 1">
                                <div class="form-group custom-group">
                                    <label>Thương hiệu</label>
                                    <select class="form-control select2" ng-model="form.brand_id">
                                        <option value="">Chọn thương hiệu</option>
                                        <option ng-repeat="b in brands" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3" ng-if="form.type_report == 1">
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

                            <div class="col-md-3" ng-if="form.type_report == 1">
                                <div class="form-group custom-group">
                                    <label>Nhóm hàng</label>
                                    <select class="form-control select2" ng-model="form.group_id">
                                        <option value="">Chọn nhóm hàng</option>
                                        <option ng-repeat="b in groups" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hàng hóa</label>
                                    <input class="form-control" ng-model="form.product_search" placeholder="Mã/Tên hàng hóa ...">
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
                                    <label>Công ty</label>
                                    <select class="form-control" ng-model="form.company_id">
                                        <option value="">Chọn công ty</option>
                                        <option ng-repeat="b in companies" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filter(1, true)" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                            <button class="btn btn-success refresh-button" ng-click="clear()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>
                            <button class="btn btn-primary print-button" data-href="{{route('orderReport.printImportProductSale')}}" ng-disabled="loading.search">
                                <i class ="fa fa-print" ng-if="!loading.search"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                In
                            </button>
                            <button class="btn btn-primary export-button mr-1"
                                    data-href="{{route('orderReport.exportImportProductSale')}}" ng-disabled="loading.search">
                                <i class="fa fa-file-excel-o" ng-if="!loading.search"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Xuất excel
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card" ng-if="form.type_report == 1">
                    <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead class="sticky-thead">
                                <tr>
                                    <th class="space-normal">STT</th>
                                    <th class="space-normal">Tên hàng</th>
                                    <th class="space-normal">Model</th>
                                    <th class="space-normal">Mã hàng</th>
                                    <th class="space-normal">SL</th>
                                    <th class="space-normal">Thành tiền nguyên tệ</th>
                                    <th class="space-normal">Đơn vị tiền</th>
                                    <th class="space-normal">Thành tiền VNĐ</th>
                                </tr>
                                <tr>
                                    <th class="space-normal" colspan="4">Tổng cộng</th>
                                    <th class="space-normal text-right"><% summary.qty | numberOrHyphen %></th>
                                    <th class="space-normal"></th>
                                    <th class="space-normal"></th>
                                    <th class="space-normal text-right"><% summary.amount_exchange | number:0 %></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && data && data.length" class="text-bold" ng-repeat-start="(oIndex, order) in data track by $index">
                                    <td class="text-center v-align-middle"><% (current.page - 1) * per_page + oIndex + 1 %></td>
                                    <td class="v-align-middle"><% order.supplier_code %> - <% order.supplier_name %></td>
                                    <td></td>
                                    <td></td>
                                    <td class="v-align-middle text-right"><% order.qty | number %></td>
                                    <td class="v-align-middle text-right"><% order.amount | numberOrHyphen %></td>
                                    <td></td>
                                    <td class="v-align-middle text-right"><% order.amount_exchange | numberOrHyphen %></td>
                                </tr>
                                <tr ng-repeat="(pIndex, pro) in order.products track by $index">
                                    <td class="text-center v-align-middle"><% (current.page - 1) * per_page + oIndex + 1 %>.<% pIndex + 1 %></td>
                                    <td class="v-align-middle"><% pro.product_name %></td>
                                    <td class="v-align-middle"><% pro.model_name %></td>
                                    <td class="v-align-middle"><% pro.product_code %></td>
                                    <td class="v-align-middle text-right"><% pro.qty | number %></td>
                                    <td class="v-align-middle text-right"><% pro.amount | numberOrHyphen %></td>
                                    <td class="v-align-middle text-right"><% pro.currency %></td>
                                    <td class="v-align-middle text-right"><% pro.amount_exchange | number:0 %></td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-if="loading.search">
                                    <td colspan="20"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data || !data.length)">
                                    <td colspan="20">Chưa có dữ liệu</td>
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

                <div class="card" ng-if="form.type_report == 2">
                    <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead class="sticky-thead">
                                <tr>
                                    <th class="space-normal">STT</th>
                                    <th class="space-normal">Số hợp đồng</th>
                                    <th class="space-normal">Thành tiền nguyên tệ</th>
                                    <th class="space-normal">Đơn vị tiền</th>
                                    <th class="space-normal">Thành tiền VNĐ</th>
                                </tr>
                                <tr>
                                    <th class="space-normal" colspan="4">Tổng cộng</th>
                                    <th class="space-normal text-right"><% summary.amount_exchange | number:0 %></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && data && data.length" class="text-bold" ng-repeat-start="(oIndex, order) in data track by $index">
                                    <td class="text-center v-align-middle"><% (current.page - 1) * per_page + oIndex + 1 %></td>
                                    <td class="v-align-middle"><% order.supplier_code %> - <% order.supplier_name %></td>
                                    <td></td>
                                    <td></td>
                                    <td class="v-align-middle text-right"><% order.amount_exchange | numberOrHyphen %></td>
                                </tr>
                                <tr ng-repeat="(pIndex, pro) in order.contracts track by $index">
                                    <td class="text-center v-align-middle"><% (current.page - 1) * per_page + oIndex + 1 %>.<% pIndex + 1 %></td>
                                    <td class="v-align-middle">
                                        <span ng-bind-html="trustAsHtml(getContractLink(pro))"></span>
                                    </td>
                                    <td class="v-align-middle text-right"><% pro.amount | numberOrHyphen %></td>
                                    <td class="v-align-middle text-right"><% pro.currency %></td>
                                    <td class="v-align-middle text-right"><% pro.amount_exchange | number:0 %></td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-if="loading.search">
                                    <td colspan="20"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data || !data.length)">
                                    <td colspan="20">Chưa có dữ liệu</td>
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
        app.controller('Contract', function($scope) {
            $scope.brands = @json(App\Model\Product\Brand::getForSelect());
            $scope.manufactures = @json(App\Model\Product\Manufacture::getForSelect());
            $scope.companies = @json(App\Model\Common\Company::getForSelect());
            $scope.suppliers = @json(App\Model\Sale\Supplier::getForSelect());
            $scope.groups = @json(App\Model\Product\Group::getForSelect());
            $scope.shipping_methods = SHIPPING_METHODS;
            $scope.group_end_ports = @json(App\Model\Order\Port::GROUP_END_PORTS);
            $scope.type_reports = [
                {id: 1, name: 'Theo hàng hóa'},
                {id: 2, name: 'Theo hợp đồng'},
            ];
            $scope.loading = {};
            $scope.current = {page: 1,  detail: {page: 1}};
            $scope.total_items = 0;
            $scope.per_page = 30;
            $scope.data = [];
            $scope.form = {
                type_report: 1,
                date_from: '',
                date_to: '',
                supplier_id: '',
                contract_code: '',
                brand_id: '',
                manufacture_id: '',
                group_id: '',
                product_search: '',
                model_name: '',
                company_id: '',
            };
            $scope.errors = {};

            $scope.checkConditionSearch = () => {
                $scope.errors = {};
                let status = true;
                let search_requires = ['date_from', 'date_to', 'type_report'];
                search_requires.forEach(function (item) {
                    if (!$scope.form[item]) {
                        $scope.errors[item] = 'Bắt buộc chọn';
                        status = false;
                    }
                })
                return status;
            }

            $scope.clear = function () {
                $scope.form = {
                    type_report: 1,
                    date_from: '',
                    date_to: '',
                    supplier_id: '',
                    contract_code: '',
                    brand_id: '',
                    manufacture_id: '',
                    group_id: '',
                    product_search: '',
                    model_name: '',
                    company_id: '',
                };
                setTimeout(function() {
                    $('.select2').trigger('change');
                }, 0);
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
                    url: "{{ route('orderReport.importProductSaleSearch') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                        reload: reload,
                    },
                    success: function(response) {
                        if (response.success ) {
                            $scope.data = response.data.data;
                            $scope.summary = response.summary;
                            console.log($scope.data);
                            $scope.total_items = response.data.total;
                            $scope.total = response.total;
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

            // $scope.filter(1);

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $scope.changeForm = function () {
                $scope.data = [];
                $scope.summary = {};
                $scope.form.brand_id = '';
                $scope.form.manufacture_id = '';
                $scope.form.group_id = '';
            }

            $scope.getContractLink = function (contract) {
                if (contract.type_import == 2) {
                    return `<a target="_blank" href="/admin/orders/inland_buy_contracts/${contract.contract_id}/show">${contract.contract_code}</a>`;
                } else if (contract.type_import == 15) {
                    return `<a target="_blank" href="/admin/orders/inland_buy_contract_new/${contract.contract_id}/show">${contract.contract_code}</a>`;
                } else {
                    return `<a target="_blank" href="/admin/orders/buy_contract2/${contract.contract_id}/show">${contract.contract_code}</a>`;
                }
                return '';
            }

            $(document).on('click', '.print-button', function(event) {
                let params = $scope.form;
                window.open($(this).data('href') + "?" + $.param(params) + "&per_page=999999999999999999", '_blank');
            })

            $(document).on('click', '.export-button', function (event) {
                let params = $scope.form;
                window.location.href = $(this).data('href') + "?" + $.param(params) + "&per_page=999999999999999999";
            })

        })
    </script>
@endsection
