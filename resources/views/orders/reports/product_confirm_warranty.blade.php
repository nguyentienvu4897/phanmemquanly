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
    Báo cáo hàng hóa đã xác nhận bảo hành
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
                                    <label>Khách hàng</label>
                                    <select class="form-control select2-customers" ng-model="form.customer_id" >
                                        <option value="">Chọn khách hàng</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Trạng thái</label>
                                    <select class="form-control" ng-model="form.status">
                                        <option value="">Chọn trạng thái</option>
                                        <option ng-repeat="b in statuses" ng-value="b.id">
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
                                        <option ng-repeat="b in brands" ng-value="b.id">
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
                                        <option ng-repeat="b in manufactures" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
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
                                    <label>Công ty</label>
                                    <select class="form-control" ng-model="form.company_id">
                                        <option value="">Chọn công ty</option>
                                        <option ng-repeat="b in companies" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>


                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Phiếu xác nhận BH</label>
                                    <input class="form-control" ng-model="form.firm_warranty_confirm_code" placeholder="Phiếu ...">
                                </div>
                            </div>


                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Model</label>
                                    <input class="form-control" ng-model="form.model_name" placeholder="Model ...">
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
                            <button class="btn btn-primary print-button" data-href="{{route('orderReport.printProductConfirmWarranty')}}" ng-disabled="loading.search">
                                <i class ="fa fa-print" ng-if="!loading.search"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                In
                            </button>
                            <button class="btn btn-primary export-button mr-1"
                                    data-href="{{route('orderReport.exportProductConfirmWarranty')}}" ng-disabled="loading.search">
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
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead class="sticky-thead">
                                <tr>
                                    <th class="space-normal" rowspan="2">STT</th>
                                    <th class="space-normal" rowspan="2">Xác nhận BH</th>
                                    <th class="space-normal" rowspan="2">Ngày xác nhận BH</th>
                                    <th class="space-normal" rowspan="2">Ngày yêu cầu BH</th>
                                    <th class="space-normal" rowspan="2">Tên hàng hóa được BH</th>
                                    <th class="space-normal" rowspan="2">Model</th>
                                    <th class="space-normal" rowspan="2">Serial</th>
                                    <th class="space-normal" rowspan="2">Khách hàng</th>
                                    <th class="space-normal" colspan="5">Bảo hành bằng hàng/Tiền</th>
                                </tr>
                                <tr>
                                    <th class="space-normal">Tên hàng/Dịch vụ</th>
                                    <th class="space-normal">Model</th>
                                    <th class="space-normal">SL</th>
                                    <th class="space-normal">Giá trị</th>
                                    <th class="space-normal">Trạng thái</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat-start="(oIndex, order) in data track by $index">
                                    <td class="text-center v-align-middle" rowspan="<% order.products.length + 1 %>"><% (current.page - 1) * per_page + oIndex + 1 %></td>
                                    <td class="v-align-middle" rowspan="<% order.products.length + 1 %>">
                                        <a href="/admin/orders/firm_warranty_confirms/<% order.confirm_id %>/show" target="_blank"><% order.confirm_code %></a>
                                    </td>
                                    <td class="v-align-middle" rowspan="<% order.products.length + 1 %>"><% order.confirm_date | toDate | date:'dd/MM/yyyy' %></td>
                                    <td class="v-align-middle" rowspan="<% order.products.length + 1 %>"><% order.confirm_date_request | toDate | date:'dd/MM/yyyy' %></td>
                                    <td class="v-align-middle text-left td-width-200" rowspan="<% order.products.length + 1 %>">
                                        <% order.product_name %>
                                        <div><b>Mã hàng:</b> <% order.product_code %></div>
                                    </td>
                                    <td class="v-align-middle" rowspan="<% order.products.length + 1 %>"><% order.model_name %></td>
                                    <td class="v-align-middle" rowspan="<% order.products.length + 1 %>"><% order.serial %></td>
                                    <td class="v-align-middle td-width-200" rowspan="<% order.products.length + 1 %>"><% order.customer_code %> - <% order.customer_name %></td>
                                </tr>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat="(pIndex, pro) in order.products track by $index">
                                    <td class="v-align-middle text-left td-width-200">
                                        <div><% pro.object_name %></div>
                                        <div ng-if="pro.object_code"><b>Mã hàng:</b> <% pro.object_code %></div>
                                    </td>
                                    <td class="v-align-middle"><% pro.model_name %></td>
                                    <td class="v-align-middle"><% pro.qty %></td>
                                    <td class="v-align-middle text-right"><% pro.amount | numberOrHyphen %> <% pro.currency %></td>
                                    <td class="v-align-middle text-right"><span ng-bind-html="trustAsHtml(getStatus(pro.status))"></span></td>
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
            $scope.statuses = @json(App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirmProductCost::STATUSES);
            $scope.loading = {};
            $scope.current = {page: 1,  detail: {page: 1}};
            $scope.total_items = 0;
            $scope.per_page = 10;
            $scope.data = [];
            $scope.form = {
                status: '',
                date_from: '',
                date_to: '',
                supplier_id: '',
                firm_warranty_confirm_code: '',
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
                    type: 'GET',
                    url: "{{ route('orderReport.productConfirmWarrantySearch') }}",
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
            $scope.clear = function () {
                $scope.form = {
                    status: '',
                    date_from: '',
                    date_to: '',
                    supplier_id: '',
                    firm_warranty_confirm_code: '',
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

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $scope.getStatus = function (status) {
                console.log(status);
                console.log($scope.statuses);
                let obj = $scope.statuses.find(val => val.id == status);
                console.log(obj);
                return `<label class="badge badge-${obj.type}">${obj.name}</label>`;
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
