@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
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
    </style>
@endsection

@section('title')
    Báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng
@endsection

@section('content')
    <div ng-controller="warrantyRepairService">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Bộ lọc</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Từ ngày</label>
                                    <input class="form-control date" ng-model="form.date_from" ng-disabled="form.period || form.year">
                                    <span class="text-danger">
                                        <% errors.date_from %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Đến ngày</label>
                                    <input class="form-control date" ng-model="form.date_to" ng-disabled="form.period || form.year">
                                    <span class="text-danger">
                                        <% errors.date_to %>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Báo cáo theo</label>
                                    <select class="form-control" ng-model="form.type" ng-change="changeType()">
                                        <option value="1">Hãng sản xuất</option>
                                        <option value="2">Thương hiệu</option>
                                        <option value="3">Nhóm hàng hóa</option>
                                        <option value="4">Tỉnh/TP</option>
                                        <option value="5">Nhóm khách hàng</option>
                                        <option value="6">Khách hàng</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Chọn Tỉnh/TP</label>
                                    <select multiple="multiple" class="form-control select2" ng-model="form.province_ids" >
                                        <option value="">Chọn Tỉnh/TP</option>
                                        <option ng-repeat="province in provinces" ng-value="province.id">
                                            <% province.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label>Nhóm khách hàng</label>
                                    <select multiple="multiple" class="select2 form-control" ng-model="form.customer_groups">
                                        <option value="">Nhóm khách hàng</option>
                                        <option ng-repeat="c in customer_groups" ng-value="c.id">
                                            <% c.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label>Khách hàng</label>
                                    <select class="form-control select2-customers" ng-model="form.customer_id">
                                        <option value="">Chọn khách hàng</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label>Hãng sản xuất:</label>
                                    <select class="form-control select2 manufacture_ids" ng-model="form.manufacture_ids" multiple>
                                        <option ng-repeat="m in manufactures" ng-value="m.id"><% m.name %></option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.manufacture_ids %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label>Thương hiệu:</label>
                                    <select class="form-control select2 brand_ids" ng-model="form.brand_ids" multiple>
                                        <option ng-repeat="e in brands" ng-value="e.id"><% e.name %></option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.brand_ids %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label>Nhóm hàng hóa:</label>
                                    <select class="form-control select2 group_ids" ng-model="form.group_ids" multiple>
                                        <option ng-repeat="e in groups" ng-value="e.id"><% e.name %></option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.group_ids %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label" style="left: 40px">Hàng hóa</label>
                                    <div class="input-group margin-bottom-10">
                                    <span class="input-group-btn">
                                        <button class="btn btn-info" type="button" ng-click="searchProduct({type: 'include_deleted', price_type: 1})">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                        <input type="text" class="form-control" placeholder="Hàng hóa..."
                                            value="<% form.product.name %>" disabled>
                                        <span class="input-group-btn">
                                            <button class="btn btn-default clear-input" type="button" ng-disabled="!form.product.name">
                                                <i class="fa fa-remove"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="text-danger">
                                        <% errors.product_name %>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            @include('partials.common.company-department-filter-singer')
                        </div>

                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filter(1)" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                            <button class="btn btn-success refresh-button" ng-click="onClear()"><i
                                class="fa fa-refresh"></i></button>
                            <button class="btn btn-primary print-button" data-href="{{route('report.warrantyRepairService.print')}}">
                                <i class ="fa fa-print"></i>
                                In
                            </button>
                            <button class="btn btn-primary export-button mr-1"
                                    data-href="{{route('report.warrantyRepairService.export')}}">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
                            </button>
                        </div>
                    </div>
                </div>
                @include('partials.modals.searchProductQuotation')
                <div class="card">
                    <div class="card-block">
                        <div class="basic-table">
                            <table ng-if="form.type != 6" class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                <tr>
                                    <th class="space-normal" rowspan="2">STT</th>
                                    <th class="space-normal" rowspan="2">Tên hàng</th>
                                    <th class="space-normal" rowspan="2">Mã hàng</th>
                                    <th class="space-normal" rowspan="2">Hãng sản xuất</th>
                                    <th class="space-normal" colspan="2">Bảo hành</th>
                                    <th class="space-normal" colspan="2">Sữa chữa</th>
                                    <th class="space-normal" colspan="2">Bảo dưỡng</th>
                                </tr>
                                <tr>
                                    <th class="space-normal">SL</th>
                                    <th class="space-normal">Giá trị</th>
                                    <th class="space-normal">SL</th>
                                    <th class="space-normal">Giá trị</th>
                                    <th class="space-normal">SL</th>
                                    <th class="space-normal">Giá trị</th>
                                </tr>
                                <tr class="text-bold" >
                                    <th class="text-center v-align-middle" colspan="4">Tổng cộng</th>
                                    <th class="text-right v-align-middle"><% total.warranty_qty | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total.warranty_amount_after_extra | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total.repair_qty | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total.repair_amount_after_discount | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total.extend_qty | numberOrHyphen %></th>
                                    <th class="text-right v-align-middle"><% total.extend_amount_after_discount | numberOrHyphen %></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr class="text-bold" ng-if="!loading.search && data && data.length" ng-repeat-start="(index, group) in data">
                                    <td class="text-left v-align-middle"><b><% group.index %></b></td>
                                    <td class="text-left v-align-middle" style="white-space: normal;"><% group.group_name %></td>
                                    <td class="text-left v-align-middle"></td>
                                    <td class="text-left v-align-middle"></td>
                                    <td class="text-right v-align-middle"><% group.warranty_qty | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% group.warranty_amount_after_extra | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% group.repair_qty | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% group.repair_amount_after_discount | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% group.extend_qty | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% group.extend_amount_after_discount | numberOrHyphen %></td>
                                </tr>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat="(key, product) in group.products">
                                    <td class="text-left v-align-middle"><% product.index %></td>
                                    <td class="text-left v-align-middle" style="white-space: normal;"><% product.product_name %></td>
                                    <td class="text-left v-align-middle" style="white-space: normal;"><% product.product_code %></td>
                                    <td class="text-left v-align-middle" style="white-space: normal;"><% product.manufacture_name %></td>
                                    <td class="text-right v-align-middle"><% product.warranty_qty | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% product.warranty_amount_after_extra | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% product.repair_qty | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% product.repair_amount_after_discount | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% product.extend_qty | numberOrHyphen %></td>
                                    <td class="text-right v-align-middle"><% product.extend_amount_after_discount | numberOrHyphen %></td>
                                </tr>
                                <tr ng-repeat-end></tr>

                                <tr ng-if="loading.search">
                                    <td colspan="10"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data || !data.length)">
                                    <td colspan="10">Chưa có dữ liệu</td>
                                </tr>
                                </tbody>
                            </table>
                            <table ng-if="form.type == 6" class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                    <tr>
                                        <th class="space-normal" rowspan="2">STT</th>
                                        <th class="space-normal" rowspan="2">Tên hàng</th>
                                        <th class="space-normal" rowspan="2">Mã hàng</th>
                                        <th class="space-normal" rowspan="2">Hãng sản xuất</th>
                                        <th class="space-normal" rowspan="2">SL hàng</th>
                                        <th class="space-normal" colspan="2">Bảo hành</th>
                                        <th class="space-normal" colspan="2">Sữa chữa</th>
                                        <th class="space-normal" colspan="2">Bảo dưỡng</th>
                                    </tr>
                                    <tr>
                                        <th class="space-normal">SL</th>
                                        <th class="space-normal">Giá trị</th>
                                        <th class="space-normal">SL</th>
                                        <th class="space-normal">Giá trị</th>
                                        <th class="space-normal">SL</th>
                                        <th class="space-normal">Giá trị</th>
                                    </tr>
                                    <tr class="text-bold-small" >
                                        <th class="text-center v-align-middle" colspan="5">Tổng cộng</th>
                                        <th class="text-right v-align-middle"><% total.warranty_qty | numberOrHyphen %></th>
                                        <th class="text-right v-align-middle"><% total.warranty_amount_after_extra | numberOrHyphen %></th>
                                        <th class="text-right v-align-middle"><% total.repair_qty | numberOrHyphen %></th>
                                        <th class="text-right v-align-middle"><% total.repair_amount_after_discount | numberOrHyphen %></th>
                                        <th class="text-right v-align-middle"><% total.extend_qty | numberOrHyphen %></th>
                                        <th class="text-right v-align-middle"><% total.extend_amount_after_discount | numberOrHyphen %></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr class="text-bold" ng-if="!loading.search && data && data.length" ng-repeat-start="group in data">
                                        <td class="text-left v-align-middle"><b><% group.index %></b></td>
                                        <td class="text-left v-align-middle" style="white-space: normal;"><% group.group_name %></td>
                                        <td class="text-left v-align-middle"></td>
                                        <td class="text-left v-align-middle"></td>
                                        <td class="text-left v-align-middle"></td>
                                        <td class="text-right v-align-middle"><% group.warranty_qty | numberOrHyphen %></td>
                                        <td class="text-right v-align-middle"><% group.warranty_amount_after_extra | numberOrHyphen %></td>
                                        <td class="text-right v-align-middle"><% group.repair_qty | numberOrHyphen %></td>
                                        <td class="text-right v-align-middle"><% group.repair_amount_after_discount | numberOrHyphen %></td>
                                        <td class="text-right v-align-middle"><% group.extend_qty | numberOrHyphen %></td>
                                        <td class="text-right v-align-middle"><% group.extend_amount_after_discount | numberOrHyphen %></td>
                                    </tr>
                                    <tr ng-if="!loading.search && data && data.length" ng-repeat="product in group.products">
                                        <td class="text-left v-align-middle"><% product.index %></td>
                                        <td class="text-left v-align-middle" style="white-space: normal;"><% product.product_name %></td>
                                        <td class="text-left v-align-middle" style="white-space: normal;"><% product.product_code %></td>
                                        <td class="text-left v-align-middle" style="white-space: normal;"><% product.manufacture_name %></td>
                                        <td class="text-right v-align-middle" style="white-space: normal;"><% product.qty %></td>
                                        <td class="text-right v-align-middle"><% product.warranty_qty | numberOrHyphen %></td>
                                        <td class="text-right v-align-middle"><% product.warranty_amount_after_extra | numberOrHyphen %></td>
                                        <td class="text-right v-align-middle"><% product.repair_qty | numberOrHyphen %></td>
                                        <td class="text-right v-align-middle"><% product.repair_amount_after_discount | numberOrHyphen %></td>
                                        <td class="text-right v-align-middle"><% product.extend_qty | numberOrHyphen %></td>
                                        <td class="text-right v-align-middle"><% product.extend_amount_after_discount | numberOrHyphen %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>

                                <tr ng-if="loading.search">
                                    <td colspan="11"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data || !data.length)">
                                    <td colspan="11">Chưa có dữ liệu</td>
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
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('warrantyRepairService', function($scope) {
            @include('reports.warranty_repair_service.js')
            @include('partials.common-js.company-department-filter-singer-js', ['object_name' => 'obj_co'])
            $scope.years = @json(\App\Model\Common\Company::getYears());
            $scope.loading = {};
            $scope.current = {page: 1, detail: {page: 1}};
            $scope.total_items = 0;
            $scope.total_item_details = 0;
            $scope.per_page = 10;

            $scope.number = function (x) {
                return Number(x);
            }

            $scope.form = {
                type: 1,
                company_id: '',
                department_id: '',
                part_id: '',
                employee_id: '',
                customer_id: '',
                date_from: '',
                date_to: '',
                province_ids: [],
                customer_groups: [],
                manufacture_ids: [],
                brand_ids: [],
                group_ids: [],
                product: ''
            };


            $scope.checkConditionSearch = () => {
                $scope.errors = {};
                let status = true;
                search_requires = ['date_from', 'date_to', 'type'];
                search_requires.forEach(function (item) {
                    if (!$scope.form[item]) {
                        $scope.errors[item] = 'Bắt buộc chọn';
                        status = false;
                    }
                })
                if ($scope.form['date_from'] && $scope.form['date_to'] && moment($scope.form.date_from, "DD/MM/YYYY").format("YYYY-MM-DD") > moment($scope.form.date_to, "DD/MM/YYYY").format("YYYY-MM-DD")) {
                    $scope.errors['date_from'] = 'Chọn ngày chưa phù hợp';
                    $scope.errors['date_to'] = 'Chọn ngày chưa phù hợp';
                    status = false;
                }
                return status;
            }

            $scope.onClear = () => {
                for (const item in $scope.form) {
                    $scope.form[item] = '';
                }
                $scope.form = {
                    type: 1,
                    province_ids: [],
                    customer_groups: [],
                    manufacture_ids: [],
                    brand_ids: [],
                    group_ids: []
                };
                $scope.errors = {};
                setTimeout(function() {
                    $('.select2').trigger('change');
                    $('.select2-customers').trigger('change');
                }, 0);
                $scope.$applyAsync();
            }

            $(document).on('click', '.clear-input', function (event) {
                event.preventDefault();
                $scope.$apply();
                $scope.form.product = null;
                $scope.$applyAsync();
            });

            $scope.filter = function(page = 1) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                $scope.current.page = page;
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('report.warrantyRepairService.searchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        date_from: moment($scope.form.date_from, "DD/MM/YYYY").format("YYYY-MM-DD"),
                        date_to: moment($scope.form.date_to, "DD/MM/YYYY").format("YYYY-MM-DD"),
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                    },
                    success: function(response) {
                        if (response.success ) {
                            $scope.data = response.data.data;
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

            $scope.getContractLink = function (contract) {
                if (contract.contractable_type == 'App\\Model\\Sale\\Firm\\Contract\\FirmContract') {
                    return `<a target="_blank" href="/admin/sale/firm-contracts/${contract.contractable_id}">${contract.contractable_code}</a>`;
                }
                if (contract.contractable_type == 'App\\Model\\Customers\\WrServiceContract') {
                    return `<a target="_blank" href="/admin/customer-care/warranty_repair_contracts/${contract.contractable_id}/show">${contract.contractable_code}</a>`;
                }
                return '';
            }

            $scope.changeType = function () {
                $scope.data = [];
                $scope.total = [];
            }

            // $scope.filter(1);

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $scope.addProduct = function(product) {
                $scope.form.product = { id: product.id, name: product.name };
                $('#searchProduct').modal('hide');
            }


            $(document).on('click', '.print-button', function(event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.open($(this).data('href') + "?" + $.param($scope.form) + "&per_page=999999999999999999", '_blank');
            })

            $(document).on('click', '.export-button', function (event) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                window.location.href = $(this).data('href') + "?" + $.param($scope.form) + "&per_page=999999999999999999";
            })

            @include('partials.modals.js.searchProductQuotationJs')
        })
    </script>
@endsection
