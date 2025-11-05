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
    Cảnh báo hàng cần giao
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

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Số PI</label>
                                    <input class="form-control" ng-model="form.pi_number" />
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
                            <button class="btn btn-primary print-button" data-href="{{route('orderReport.printWarningProductDelivery')}}" ng-disabled="loading.search">
                                <i class ="fa fa-print" ng-if="!loading.search"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                In
                            </button>
                            <button class="btn btn-primary export-button mr-1"
                                    data-href="{{route('orderReport.exportWarningProductDelivery')}}" ng-disabled="loading.search">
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
                                    <th class="space-normal" rowspan="2" >STT</th>
                                    <th class="space-normal" rowspan="2" >Số HĐ</th>
                                    <th class="space-normal" rowspan="2" >PI</th>
                                    <th class="space-normal" rowspan="2" >Hàng hóa</th>
                                    <th class="space-normal" rowspan="2" >ĐVT</th>
                                    <th class="space-normal" colspan="5" >Chi tiết</th>
                                </tr>
                                <tr>
                                    <th class="space-normal" >Dự kiến giao hàng</th>
                                    <th class="space-normal" >Phương thức giao</th>
                                    <th class="space-normal" >Nhóm cảng đến</th>
                                    <th class="space-normal" >Khách hàng</th>
                                    <th class="space-normal" >SL</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && data && data.length" class="text-bold" ng-repeat-start="(oIndex, order) in data track by $index">
                                    <td class="text-center v-align-middle"><% (current.page - 1) * per_page + oIndex + 1 %></td>
                                    <td class="v-align-middle" colspan="9"><% order.supplier_code %> - <% order.supplier_name %></td>
                                </tr>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat-start="(iIndex, i) in order.buy_contract2">
                                    <td rowspan="<% getRowSpan(i.products) %>" class="text-center v-align-middle"><% (current.page - 1) * per_page + oIndex + 1 %>.<% iIndex + 1 %></td>
                                    <td rowspan="<% getRowSpan(i.products) %>" class="v-align-middle">
                                        <a href="/admin/orders/buy_contract2/<% i.buy_contract2_id %>/show"
                                    target="_blank">
                                        <% i.code %>
                                        </a>
                                    </td>
                                </tr>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat-start="(pIndex, product) in i.products track by $index" ng-init="c = product.details[0]">
                                    <td rowspan="<% product.details.length + 1 %>" class="v-align-middle td-width-250">
                                        <div ng-if="product.pi_number"><b>Số PI:</b> <a href="/admin/orders/purchase_invoice/<% product.pi_id %>/show" target="_blank"><% product.pi_number %></a></div>
                                        <div ng-if="product.pi_date"><b>Ngày PI:</b> <% product.pi_date | toDate | date:'dd/MM/yyyy' %></div>
                                    </td>
                                    <td rowspan="<% product.details.length + 1 %>" class="td-width-300 v-align-middle">
                                        <div><b><% product.english_name %></b></div>
                                        <div><b>Tên TV:</b> <% product.product_name %></div>
                                        <div><b>Mã hàng:</b> <% product.product_code %></div>
                                    </td>
                                    <td rowspan="<% product.details.length + 1 %>" class="v-align-middle"><% product.unit_name %></td>

                                    <td class="v-align-middle"><% c.delivery_expected_time | toDate | date:'dd/MM/yyyy' %></td>
                                    <td class="v-align-middle td-width-150">
                                        <select class="form-control" ng-model="c.method" disabled>
                                            <option value="">Chọn phương thức giao</option>
                                            <option ng-repeat="m in shipping_methods" ng-value="m.id" ng-selected="c.method == m.id">
                                                <% m.name %>
                                            </option>
                                        </select>
                                    </td>
                                    <td class="v-align-middle td-width-150">
                                        <select class="form-control" ng-model="c.group_end_port_id" disabled>
                                            <option value="">Chọn</option>
                                            <option ng-repeat="m in group_end_ports" ng-value="m.id" ng-selected="c.group_end_port_id == m.id">
                                                <% m.name %>
                                            </option>
                                        </select>
                                    </td>
                                    <td class="v-align-middle td-width-300">
                                        <div ng-if="c.type == 1">
                                            <% c.customer_code %> - <% c.customer_name %>
                                            <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request2_id %>/show"> <% c.order_request2_code %> </a>
                                                - <% c.employee_name %> - <% c.department_code %>
                                            </div>

                                            <div ng-if="form.expand">
                                                <div><b>Tên khách:</b> <% c.customer_name %></div>
                                                <div><b>Ngày cần:</b> <% c.date_needed %></div>
                                                <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                            </div>
                                        </div>

                                        <div ng-if="c.type == 2">
                                            {{-- <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request2_id %>/show"> <% c.order_request2_code %> </a>
                                                - <% c.employee_name %> - <% c.department_code %>
                                            </div> --}}
                                            <b>Tồn kho</b>
                                        </div>
                                    </td>
                                    <td class="v-align-middle text-center">
                                        <% c.qty | number %>
                                    </td>

                                </tr>
                                <tr ng-repeat="(cIndex, c) in product.details" ng-if="cIndex > 0 && !loading.search && data && data.length">
                                    <td class="v-align-middle"><% c.delivery_expected_time | toDate | date:'dd/MM/yyyy' %></td>
                                    <td class="v-align-middle td-width-150">
                                        <select class="form-control" ng-model="c.method" disabled>
                                            <option value="">Chọn phương thức giao</option>
                                            <option ng-repeat="m in shipping_methods" ng-value="m.id" ng-selected="c.method == m.id">
                                                <% m.name %>
                                            </option>
                                        </select>
                                    </td>
                                    <td class="v-align-middle td-width-150">
                                        <select class="form-control" ng-model="c.group_end_port_id" disabled>
                                            <option value="">Chọn</option>
                                            <option ng-repeat="m in group_end_ports" ng-value="m.id" ng-selected="c.group_end_port_id == m.id">
                                                <% m.name %>
                                            </option>
                                        </select>
                                    </td>
                                    <td class="v-align-middle td-width-300">
                                        <div ng-if="c.type == 1">
                                            <% c.customer_code %>
                                            <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request2_id %>/show"> <% c.order_request2_code %> </a>
                                                - <% c.employee_name %> - <% c.department_code %>
                                            </div>

                                            <div ng-if="form.expand">
                                                <div><b>Tên khách:</b> <% c.customer_name %></div>
                                                <div><b>Ngày cần:</b> <% c.date_needed %></div>
                                                <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                            </div>
                                        </div>

                                        <div ng-if="c.type == 2">
                                            {{-- <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request2_id %>/show"> <% c.order_request2_code %> </a>
                                                - <% c.employee_name %> - <% c.department_code %>
                                            </div> --}}
                                            <b>Tồn kho</b>
                                        </div>
                                    </td>
                                    <td class="v-align-middle text-center">
                                        <% c.qty | number %>
                                    </td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-repeat-end></tr>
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
            $scope.shipping_methods = SHIPPING_METHODS;
            $scope.group_end_ports = @json(App\Model\Order\Port::GROUP_END_PORTS);
            $scope.loading = {};
            $scope.current = {page: 1,  detail: {page: 1}};
            $scope.total_items = 0;
            $scope.per_page = 10;
            $scope.data = [];
            $scope.form = {
                supplier_id: '',
                product_search: '',
                brand_id: '',
                manufacture_id: '',
                contract_code: '',
                company_id: ''
            };
            $scope.errors = {};


            $scope.filter = function(page = 1, reload = false) {

                $scope.current.page = page;
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('orderReport.warningProductDeliverySearch') }}",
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

            $scope.clear = function () {
                $scope.form = {
                    supplier_id: '',
                    product_search: '',
                    brand_id: '',
                    manufacture_id: '',
                    contract_code: '',
                    company_id: ''
                };
                setTimeout(function() {
                    $('.select2').trigger('change');
                }, 0);
            }

            // $scope.filter(1);

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };



            $scope.getRowSpan = (products) => {
                let rowspan_details = products.reduce((acc, cur) => {
                    return acc + cur.details.length
                }, 0);
                return products.length + 1 + rowspan_details;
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
