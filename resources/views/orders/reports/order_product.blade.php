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

                            @include('partials.common.company-department-filter-singer')

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Thương hiệu</label>
                                    <select class="form-control" ng-model="form.brand_id">
                                        <option value="">Chọn thương hiệu</option>
                                        <option ng-repeat="b in brands" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.brand_id %>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Hãng sản xuất</label>
                                    <select class="form-control" ng-model="form.manufacture_id">
                                        <option value="">Chọn hãng sản xuất</option>
                                        <option ng-repeat="b in manufactures" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                    <span class="text-danger">
                                        <% errors.manufacture_id %>
                                    </span>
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
                                   <label>Người theo dõi</label>
                                    <select class="form-control select2" id="select-employee" ng-model="form.follower_name">
                                        <option value="">Chọn người theo dõi</option>
                                        <option ng-repeat="e in employees track by $index" value="<% e.id %>" ng-selected="e.id == form.follower_name">
                                            <% e.name %>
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
                                    <input class="form-control" ng-model="form.model_name" placeholder="Tên model ...">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Phiếu đặt hàng</label>
                                    <input class="form-control" ng-model="form.order_request_code" placeholder="Mã phiếu đặt hàng ... ">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Từ ngày</label>
                                    <input class="form-control date" ng-model="form.date_from" ng-change="removeYearTime()" placeholder="Ngày bắt đầu ...">
                                    <span class="text-danger">
                                        <% errors.date_from %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Đến ngày</label>
                                    <input class="form-control date" ng-model="form.date_to" ng-change="removeYearTime()" placeholder="Ngày kết thúc ...">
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
                                    <th rowspan="2">STT</th>
                                    <th class="td-width-300" rowspan="2">Tên hàng hóa</th>
                                    <th rowspan="2" class="td-width-200">Phiếu đặt hàng</th>
                                    <th class="space-normal" rowspan="2">Số lượng</th>
                                    <th class="space-normal" rowspan="2">Ngày gửi yêu cầu</th>
                                    <th class="space-normal" rowspan="2">Ngày duyệt yêu cầu</th>
                                    <th class="space-normal" rowspan="2">Ngày tổng hợp đơn</th>
                                    <th class="space-normal" rowspan="2">Ngày gửi hợp đồng</th>
                                    <th class="space-normal" colspan="2">Ngày giao hàng</th>
                                    <th class="space-normal" colspan="2">Ngày về cảng</th>
                                    <th class="space-normal" colspan="2">Ngày về kho</th>
                                    <th class="space-normal" rowspan="2">Lý do chậm</th>
                                    <th class="space-normal" rowspan="2">Trạng thái</th>
                                    <th class="space-normal" rowspan="2">Người theo dõi</th>
                                </tr>
                                <tr>
                                    <th class="space-normal">Dự kiến</th>
                                    <th class="space-normal">Thực tế</th>
                                    <th class="space-normal">Dự kiến</th>
                                    <th class="space-normal">Thực tế</th>
                                    <th class="space-normal">Dự kiến</th>
                                    <th class="space-normal">Thực tế</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat-start="order in data track by $index">
                                    <td rowspan="<% order.customers.length + 1 %>" class="text-center v-align-middle"><% (current.page - 1) * per_page + $index + 1 %></td>
                                    <td class="td-width-300" rowspan="<% order.customers.length + 1 %>">
                                        <% order.product_name %>
                                        <div><b>Thương hiệu: </b><% order.brand_name %></div>
                                        <div><b>Hãng sản xuất: </b><% order.manufacture_name %></div>
                                        <div><b>Model: </b><% order.model_name %></div>
                                        <div><b>Mã hàng hóa: </b><% order.product_code %></div>
                                    </td>
                                    <td class="td-width-200" rowspan="<% order.customers.length + 1 %>">
                                        <a target="_blank" href="/admin/orders/root_order_request/<% order.order_request_id %>/show">
                                            <% order.order_request_code %>
                                        </a>
                                        <div><b>Người đặt hàng: </b> <% order.employee_name %></div>

                                        <div><b>Phòng ban:</b> <% order.department_name %></div>
                                    </td>
                                </tr>
                                <tr ng-repeat="customer in order.customers">
                                    <td class="v-align-middle text-center"><% customer.qty %></td>
                                    <td class="v-align-middle text-center"><% customer.received_time | toDate | date:'dd/MM/yyyy' %></td>
                                    <td class="v-align-middle text-center"><% customer.approved_time | toDate | date:'dd/MM/yyyy' %></td>
                                    <td class="v-align-middle text-center"><% customer.summary_date | toDate | date:'dd/MM/yyyy' %></td>
                                    <td class="v-align-middle text-center"><% customer.send_contract_date | toDate | date:'dd/MM/yyyy' %></td>
                                    <td class="v-align-middle text-center">
                                        <% customer.delivery_expected_time | toDate | date:'dd/MM/yyyy' %>
                                        <span class="text-info cursor-pointer" ng-if="customer.delivery_expected_time" ng-click="showLog(customer, 'delivery_expected_time')"><i class="fa fa-history"></i></span>
                                    </td>
                                    <td class="v-align-middle text-center"><% customer.delivery_expected_time_real | toDate | date:'dd/MM/yyyy' %></td>
                                    <td class="v-align-middle text-center">
                                        <% customer.expected_time | toDate | date:'dd/MM/yyyy' %>
                                        <span class="text-info cursor-pointer" ng-if="customer.expected_time" ng-click="showLog(customer, 'expected_time')"><i class="fa fa-history"></i></span>
                                    </td>
                                    <td class="v-align-middle text-center"><% customer.expected_time_real | toDate | date:'dd/MM/yyyy' %></td>
                                    <td class="v-align-middle text-center">
                                        <% customer.expected_port | toDate | date:'dd/MM/yyyy' %>
                                        <span class="text-info cursor-pointer" ng-if="customer.expected_port" ng-click="showLog(customer, 'expected_port')"><i class="fa fa-history"></i></span>
                                    </td>
                                    <td class="v-align-middle text-center"><% customer.expected_port_real | toDate | date:'dd/MM/yyyy' %></td>
                                    <td class="td-width-150"><% customer.slow_reason %></td>
                                    <td class="v-align-middle text-center">
                                        <span ng-bind-html="trustAsHtml(getStatus(customer.status))"></span>
                                    </td>
                                    <td class="v-align-middle text-center"><% customer.follower_name %></td>
                                </tr>
                                <tr ng-repeat-end></tr>

                                <tr ng-if="loading.search">
                                    <td colspan="23"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data || !data.length)">
                                    <td colspan="23">Chưa có dữ liệu</td>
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
        <div class="modal fade" id="log-modal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="min-width: 1024px; min-height: 400px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">
                            Lịch sử thay đổi
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-striped">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Giá trị cũ</th>
                                    <th>Giá trị mới</th>
                                    <th>Nơi chỉnh sửa</th>
                                </tr>
                                </thead>
                                <tbody>

                                <tr ng-if="!loading.search && data_logs && data_logs.length" ng-repeat="log in data_logs track by $index">
                                    <td class="text-left v-align-middle head-col-1"><% (current.page - 1) * per_page + $index + 1 %></td>
                                    <td class="text-left v-align-middle head-col-2 d-flex flex-column">
                                        <% log.date_old | toDate | date:'dd/MM/yyyy' %>
                                    </td>

                                    <td class="text-center v-align-middle">
                                        <% log.date_new | toDate | date:'dd/MM/yyyy' %>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <span ng-bind-html="trustAsHtml(getModuleName(log.module_change))"></span>
                                    </td>
                                </tr>
                                <tr ng-if="loading.search">
                                    <td colspan="4"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!data_logs || !data_logs.length)">
                                    <td colspan="4">Chưa có dữ liệu</td>
                                </tr>
                                </tbody>
                            </table>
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
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Contract', function($scope) {
            $scope.brands = @json(App\Model\Product\Brand::getForSelect());
            $scope.manufactures = @json(App\Model\Product\Manufacture::getForSelect());
            $scope.type_filter_dates = [
                {id: 1, name: 'Ngày gửi yêu cầu'},
                {id: 2, name: 'Ngày duyệt yêu cầu'},
                {id: 3, name: 'Ngày tổng hợp đơn'},
                {id: 4, name: 'Ngày gửi hợp đồng'},
                {id: 5, name: 'Ngày giao hàng dự kiến'},
                {id: 6, name: 'Ngày giao hàng thực tế'},
                {id: 7, name: 'Ngày về cảng dự kiến'},
                {id: 8, name: 'Ngày về cảng thực tế'},
                {id: 9, name: 'Ngày về kho dự kiến'},
                {id: 10, name: 'Ngày về kho thực tế'},
            ];
            $scope.loading = {};
            $scope.current = {page: 1,  detail: {page: 1}};
            $scope.total_items = 0;
            $scope.per_page = 10;
            $scope.data = [];
            $scope.form = {
                company_id: '',
                department_id: '',
                part_id: '',
                employee_id: '',
                product_search: '',
                model_name: '',
                order_request_code: '',
                brand_id: '',
                manufacture_id: '',
                date_from: '',
                date_to: '',
                type_filter_date: '',
                follower_name: '',
            };
            $scope.data_logs = [];
            $scope.errors = {};

            @include('partials.common-js.company-department-filter-singer-js')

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
                    url: "{{ route('orderReport.order_product.searchData') }}",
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

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };
            $scope.statuses = @json(App\Model\Order\RootOrderRequestProductDetail::STATUSES);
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
