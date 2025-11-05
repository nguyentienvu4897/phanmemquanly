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
    Báo cáo đặt hàng theo hàng hóa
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
                                    <label>Invoice</label>
                                    <input class="form-control" ng-model="form.invoice_number" />
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Số tờ khai</label>
                                    <input class="form-control" ng-model="form.declaration_number" />
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Chỉ tiêu thời gian</label>
                                    <select class="form-control" ng-model="form.type_filter_date">
                                        <option value="">Chọn chỉ tiêu thời gian</option>
                                        <option ng-repeat="b in type_filter_dates" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.type_filter_date %>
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
                        </div>
                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filter(1, true)" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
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
                                    <th class="space-normal" >STT</th>
                                    <th class="space-normal" >Nhà cung cấp</th>
                                    <th class="space-normal" >Hợp đồng</th>
                                    <th class="space-normal" >Loại tiền</th>
                                    <th class="space-normal" >Giá trị</th>
                                    <th class="space-normal" >Phương thức thanh toán</th>
                                    <th class="space-normal" >Phương thức giao hàng</th>
                                    <th class="space-normal" >Giao hàng dự kiến theo HĐ</th>
                                    <th class="space-normal" >Hàng về dự kiến theo HĐ</th>
                                    <th class="space-normal" >Số Invoice</th>
                                    <th class="space-normal" >Ngày Invoice</th>
                                    <th class="space-normal" >Giá trị Invoice</th>
                                    <th class="space-normal" >Tiền bảo hiểm</th>
                                    <th class="space-normal" >Nước xuất khẩu</th>
                                    <th class="space-normal" >Cảng nhập</th>
                                    <th class="space-normal" >Số tờ khai</th>
                                    <th class="space-normal" >Tổng tiền thuế</th>
                                    <th class="space-normal" >Trạng thái</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat-start="order in data track by $index" ng-init="i = order.invoice2[0]">
                                    <td rowspan="<% order.invoice2.length + 1 %>" class="text-center v-align-middle"><% (current.page - 1) * per_page + $index + 1 %></td>
                                    <td rowspan="<% order.invoice2.length + 1 %>" class="v-align-middle"><% order.supplier.code %> - <% order.supplier_name %></td>
                                    <td rowspan="<% order.invoice2.length + 1 %>" class="v-align-middle">
                                        <a target="_blank" href="/admin/orders/buy_contract2/<% order.id %>/show">
                                            <% order.code %>
                                        </a>
                                    </td>
                                    <td rowspan="<% order.invoice2.length + 1 %>" class="v-align-middle"><% order.currency %></td>
                                    <td rowspan="<% order.invoice2.length + 1 %>" class="v-align-middle"><% order.payed_cost | number:0 %></td>
                                    <td rowspan="<% order.invoice2.length + 1 %>" class="v-align-middle">
                                        <div ng-repeat="payment in order.payments">
                                            <span>Lần <% $index + 1 %>: <% payment.payment_method %> - <% payment.percent %>% - <% payment.amount | number:0 %></span>
                                        </div>
                                    </td>
                                    <td rowspan="<% order.invoice2.length + 1 %>" class="v-align-middle">
                                        <div ng-repeat="d in order.shippings">
                                            <span>Lần <% $index + 1 %>: <% d.condition.name %> - <% getMethod(d.method) %></span>
                                        </div>
                                    </td>
                                    <td rowspan="<% order.invoice2.length + 1 %>" class="v-align-middle">
                                        <div ng-repeat="d in order.delivery_expected_times">
                                            <span><% d.date | toDate | date:'dd/MM/yyyy' %></span>
                                        </div>
                                    </td>
                                    <td rowspan="<% order.invoice2.length + 1 %>" class="v-align-middle">
                                        <div ng-repeat="d in order.expected_times">
                                            <span><% d.date | toDate | date:'dd/MM/yyyy' %></span>
                                        </div>
                                    </td>


                                    <td class="v-align-middle">
                                        <a target="_blank" href="/admin/orders/invoice2/<% i.id %>/show">
                                            <% i.code %>
                                        </a>
                                    </td>
                                    <td class="v-align-middle"><% i.invoice_date | toDate | date:'dd/MM/yyyy' %></td>
                                    <td class="v-align-middle text-right"><% i.amount_invoice | number:0 %></td>

                                    <td class="text-right" rowspan="<% order.invoice2.length + 1 %>"><% i.cost_guarantee | number:0 %></td>

                                    <td class="v-align-middle"><% i.nation.name %></td>
                                    <td class="v-align-middle"><% i.end_port.name %></td>
                                    <td class="v-align-middle">
                                        <div ng-repeat="d in i.declarations">
                                            <% d.declaration_number %>
                                        </div>
                                    </td>
                                    <td class="v-align-middle text-right"><% i.total_amount_import_tax | number:0 %></td>
                                    <td class="v-align-middle"><span ng-bind-html="trustAsHtml(getStatus(order.status))"></span></td>
                                </tr>
                                <tr ng-repeat="i in order.invoice2" ng-if="$index > 0">
                                    <td class="v-align-middle">
                                        <a target="_blank" href="/admin/orders/invoice2/<% i.id %>/show">
                                            <% i.code %>
                                        </a>
                                    </td>
                                    <td class="v-align-middle"><% i.invoice_date | toDate | date:'dd/MM/yyyy' %></td>
                                    <td class="v-align-middle text-right"><% i.amount_invoice | number:0 %></td>
                                    <td class="text-right"><% i.cost_guarantee | number:0 %></td>
                                    <td class="v-align-middle"><% i.nation.name %></td>
                                    <td class="v-align-middle"><% i.end_port.name %></td>
                                    <td class="v-align-middle">
                                        <div ng-repeat="d in i.declarations">
                                            <span><% d.declaration_number %></span>
                                        </div>
                                    </td>
                                    <td class="v-align-middle text-right"><% i.total_amount_import_tax | number:0 %></td>
                                    <td class="v-align-middle"><span ng-bind-html="trustAsHtml(getStatus(order.status))"></span></td>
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
            $scope.suppliers = @json(App\Model\Sale\Supplier::getForSelect());
            $scope.type_filter_dates = [
                {id: 1, name: 'Giao hàng dự kiến'},
                {id: 2, name: 'Hàng về dự kiến'},
            ];
            $scope.loading = {};
            $scope.current = {page: 1,  detail: {page: 1}};
            $scope.total_items = 0;
            $scope.per_page = 10;
            $scope.data = [];
            $scope.form = {
                supplier_id: '',
                contract_code: '',
                invoice_number: '',
                declaration_number: '',
                date_from: '',
                date_to: '',
                type_filter_date: ''
            };
            $scope.errors = {};

            $scope.checkConditionSearch = () => {
                $scope.errors = {};
                let status = true;
                let search_requires = ['date_from', 'date_to', 'type_filter_date'];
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
                    url: "{{ route('orderReport.order_supplier.searchData') }}",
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

            // $scope.filter(1);

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $scope.getMethod = (method) => {
                let exist = SHIPPING_METHODS.find(val => val.id == method);
                return exist?.name || '';
            }

            $scope.statuses = @json(App\Model\Order\BuyContract2::STATUSES);
            $scope.getStatus = function (status) {
                let obj = $scope.statuses.find(val => val.id == status);
                return `<label class="badge badge-${obj.type}">${obj.name}</label>`;
            }
            $scope.module_names = @json(App\Model\Order\OrderRequestDetailHistory::MODULE_NAME);
            $scope.getModuleName = function (module) {
                let column_name = $scope.module_names[module];
                return `<label class="badge badge-info">${column_name}</label>`;
            }

            $scope.showLog = function (customer, column_key) {
                $('#log-modal').modal('show');
                sendRequest({
                    type: 'GET',
                    url: `/admin/orders/reports/getLogExpectedTime`,
                    data: {
                        root_order_request_detail_id: customer.id,
                        column_key: column_key
                    },
                    success: function(response) {
                        if (response.success) {
                            $scope.data_logs = response.data;
                        } else {
                            toastr.success('Có lỗi xảy ra!');
                        }
                    }
                }, $scope);
            }
        })
    </script>
@endsection
