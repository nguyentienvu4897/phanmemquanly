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
    Danh sách cần hạch toán chi phí vận chuyển nhanh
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
                            @include('partials.common.company-department-filter-singer', ['object_name' => 'form'])
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Từ ngày</label>
                                    <input class="form-control date" ng-model="form.date_from">
                                    <span class="text-danger">
                                        <% errors.date_from %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Đến ngày</label>
                                    <input class="form-control date" ng-model="form.date_to">
                                    <span class="text-danger">
                                        <% errors.date_to %>
                                    </span>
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
                                    <label>Khách hàng</label>
                                    <select class="form-control select2-customers" ng-model="form.customer_id" >
                                        <option value="">Chọn khách hàng</option>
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
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead class="sticky-thead">
                                <tr>
                                    <th class="space-normal">STT</th>
                                    <th class="td-width-150">Nhân viên chịu phí</th>
                                    <th class="space-normal">Phiếu nhập</th>
                                    <th class="td-width-250">Khách hàng</th>
                                    <th class="td-width-300">Hàng hóa</th>
                                    <th class="space-normal">Chi phí KH</th>
                                    <th class="space-normal">Đã hạch toán</th>
                                    <th class="td-width-200">Diễn giải</th>
                                    <th class="space-normal">Hành động</th>
                                    <th class="space-normal">File đính kèm</th>
                                    <th class="space-normal">Người cập nhật</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && data && data.length" ng-repeat-start="(oIndex, order) in data track by $index" ng-init="pro = order.products[0]">
                                    <td rowspan="<% order.products.length %>" class="text-center v-align-middle"><% oIndex + 1 %></td>
                                    <td rowspan="<% order.products.length %>" class="v-align-middle td-width-150"><% order.employee_code %> - <% order.employee_name %></td>
                                    <td rowspan="<% order.products.length %>" class="v-align-middle">
                                        <a target="_blank" href="/admin/warehouse/product_imports/<% order.pi_id %>/show"><% order.pi_code %></a>
                                    </td>
                                    <td rowspan="<% order.products.length %>" class="v-align-middle td-width-250"><% order.customer_code %> - <% order.customer_name %></td>
                                    {{-- --- --}}

                                    <td class="v-align-middle td-width-300">
                                        <% pro.product_name %>
                                        <div ng-if="pro.product_code"><b>Mã hàng:</b> <% pro.product_code %></div>
                                    </td>

                                    {{-- --- --}}
                                    <td rowspan="<% order.products.length %>" class="v-align-middle"><% order.amount | number %> <% order.currency %></td>
                                    <td rowspan="<% order.products.length %>" class="v-align-middle text-center">
                                        <div class="border-checkbox-section" title="Cần xuất">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="hach_toan<% oIndex %>" ng-model="order.status">
                                                <label class="border-checkbox-label m-0" for="hach_toan<% oIndex %>"></label>
                                            </div>
                                        </div>
                                    </td>
                                    <td rowspan="<% order.products.length %>" class="v-align-middle td-width-200">
                                        <input class="form-control" ng-model="order.note" />
                                    </td>
                                    <td rowspan="<% order.products.length %>" class="v-align-middle">
                                        <button class="btn btn-primary" ng-click="update(order, oIndex)" >Cập nhật</button>
                                    </td>
                                    <td rowspan="<% order.products.length %>" class="v-align-middle">
                                        <div class="d-flex flex-column align-items-center">
                                            <div class="document-item m-0"
                                                title="<% file_name(order) ? file_name(order) : 'Chọn file' %>">
                                                <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% oIndex %>" ng-if="!file_name(order)" title="Chọn file"></label>
                                                <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% oIndex %>" ng-if="file_name(order)" title="Chọn file"></label>
                                                <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% oIndex %>"><% file_name(order) ? file_name(order) : 'Chọn file' %></label>
                                                <input class="d-none attachments" data-index="<% oIndex %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx" id="document<% oIndex %>">
                                            </div>
                                            <a href="<% order.acc_attachment %>" target="_blank" ng-if="order.acc_attachment && !order._file_name"><small>Xem file</small></a>
                                        </div>
                                    </td>
                                    <td class="v-align-middle"><% order.updated_name %></td>

                                </tr>
                                <tr ng-repeat="(pIndex, pro) in order.products track by $index" ng-if="$index > 0">
                                    <td class="v-align-middle td-width-300">
                                        <% pro.product_name %>
                                        <div ng-if="pro.product_code"><b>Mã hàng:</b> <% pro.product_code %></div>
                                    </td>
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
    <script>
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Contract', function($scope) {
            @include('partials.common-js.company-department-filter-singer-js', ['object_name' => 'form'])
            $scope.statuses = [
                {id: 0, name: 'Chưa hạch toán'},
                {id: 1, name: 'Đã hạch toán'}
            ];
            $scope.loading = {};
            $scope.current = {page: 1,  detail: {page: 1}};
            $scope.total_items = 0;
            $scope.per_page = 30;
            $scope.data = [];
            $scope.form = {
                status: '',
                date_from: '',
                date_to: '',
                supplier_id: '',
                company_id: '',
                department_id: '',
                part_id: '',
                employee_id: '',
                customer_id: ''
            };
            $scope.errors = {};

            $scope.checkConditionSearch = () => {
                $scope.errors = {};
                let status = true;
                let search_requires = [];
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
                    url: "{{ route('orderReport.fastDeliverySearch') }}",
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

            $scope.getStatus = function (status) {
                let obj = $scope.statuses.find(val => val.id == status);
                return `<label class="badge badge-${obj.type}">${obj.name}</label>`;
            }

            $scope.update = function (order, oIndex) {
                let data = jsonToFormData({...order, status: order.status ? 1 : 0});
                if ($('#document' + oIndex).get(0).files[0]) {
                    data.append('acc_attachment', $('#document' + oIndex).get(0).files[0]);
                }
                $.ajax({
                    type: 'POST',
                    url: "{{ route('orderReport.updateFastDeliveryCustomer') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success('Thao tác thành công!')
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
            }

            $scope.file_name = (order) => {
                if (order._file_name) return order._file_name;
                if (!order.acc_attachment) return '';
                return 'File';
            }

            $(document).on('change', '.attachments', function (e) {
                let index = $(this).data('index');
                let filename = e.target.files[0].name;
                $scope.data[index]._file_name = filename;
                $scope.$apply();
            })


        })
    </script>
@endsection
