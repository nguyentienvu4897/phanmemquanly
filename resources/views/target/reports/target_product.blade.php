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
    Báo cáo kế hoạch giao chỉ tiêu phát triển sản phẩm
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
                                    <label class="form-label required-label">Năm</label>
                                    <select class="form-control select2-dynamic year_id" ng-model="form.year">
                                        <option value="">Chọn năm</option>
                                        <option ng-repeat="y in years" ng-value="y.id" ng-selected="form.year == y.id">
                                            <% y.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['year'] %></strong>
                                    </span>
                                </div>
                            </div>

                            @include('partials.common.company-department-filter-singer', ['disable_part' => true, 'disable_employee' => true])

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hãng sản xuất</label>
                                    <select class="form-control select2" ng-model="form.manufacture_id">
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

                            {{-- <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hàng hóa</label>
                                    <input class="form-control" ng-model="form.product_search" placeholder="Mã/Tên hàng hóa ...">
                                </div>
                            </div> --}}
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label" style="left: 40px;">Hàng hóa</label>
                                    <div class="input-group mb-0">
                                        <span class="input-group-btn">
                                            <button class="btn btn-info" type="button" ng-click="searchProduct();" ng-disabled="show">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>

                                        <div class="form-control">
                                            <span class="badge badge-primary mr-1" ng-repeat="(nIndex, n) in form.product_search track by $index">
                                                <% n.code %>
                                                <span class="text-danger" ng-click="removeProduct(nIndex)"><i class="fa fa-remove"></i></span>
                                            </span>
                                        </div>

                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button" ng-click="clearProduct()" ng-disabled="show">
                                                <i class="fa fa-remove"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filter(1, true)" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                            <button class="btn btn-primary print-button"
                                    data-href="{{route('targer.printTargetProduct')}}">
                                <i class="fa fa-print"></i>
                                In
                            </button>

                            <button class="btn btn-primary export-button"
                                    data-href="{{route('targer.exportTargetProduct')}}">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
                            </button>
                            <button class="btn btn-success refresh-button mr-1" ng-click="clear()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead class="sticky-thead">
                                <tr>
                                    <th>STT</th>
                                    <th class="td-width-300">Tên hàng hóa</th>
                                    <th class="space-normal">Mã hàng</th>
                                    <th class="space-normal">ĐVT</th>
                                    <th class="space-normal">SL</th>
                                    <th class="space-normal">DSTC tối thiểu</th>
                                    <th class="space-normal">Hệ số thưởng</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr class="text-bold-small" style="background-color: #bdc3c7;" ng-if="!loading.search && data && data.length"  ng-repeat-start="(dIndex, department) in data track by $index">
                                    <td class="text-center v-align-middle"><% dIndex + 1 %></td>
                                    <td colspan="6">
                                        <% department.department_name %>
                                    </td>
                                </tr>
                                <tr class="text-bold-small" style="background-color: #f1c40f;" ng-repeat-start="(mIndex, manufacture) in department.manufactures">
                                    <td class="text-center v-align-middle"><% dIndex + 1 %>.<% mIndex + 1 %></td>
                                    <td colspan="6"><% manufacture.manufacture_name %> - Năm <% manufacture.year %> - <% getQuarter(manufacture) %></td>
                                </tr>
                                <tr ng-repeat="(pIndex, pro) in manufacture.products">
                                    <td class="text-center v-align-middle"><% dIndex + 1 %>.<% mIndex + 1 %>.<% pIndex + 1 %></td>
                                    <td><% pro.product_name %></td>
                                    <td><% pro.product_code %></td>
                                    <td><% pro.unit_name %></td>
                                    <td class="text-right"><% pro.qty | number %></td>
                                    <td class="text-right"><% pro.min_revenue | number %></td>
                                    <td class="text-right"><% pro.coefficient | number %></td>
                                </tr>
                                <tr ng-repeat-end></tr>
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
        @include('partials.modals.searchProduct')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>

    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Contract', function($scope) {
            $scope.years = @json(App\Model\Common\Company::getNowYears());
            $scope.brands = @json(App\Model\Product\Brand::getForSelect());
            $scope.manufactures = @json(App\Model\Product\Manufacture::getForSelect());
            $scope.loading = {};
            $scope.current = {page: 1,  detail: {page: 1}};
            $scope.total_items = 0;
            $scope.per_page = 10;
            $scope.data = [];
            $scope.form = {
                company_id: '',
                department_id: '',
                employee_id: '',
                product_search: [],
                manufacture_id: '',
                year: ''
            };
            $scope.data_logs = [];
            $scope.errors = {};

            @include('partials.common-js.company-department-filter-singer-js')
            @include('partials.modals.js.searchProductJs')

            $scope.checkConditionSearch = () => {
                $scope.errors = {};
                let status = true;
                let search_requires = ['year'];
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
                    url: "{{ route('targer.reports.target_product.searchData') }}",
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

            $scope.getQuarter = function (manufacture) {
                let str = '';
                if (manufacture.quarter_1) {
                    str += ' Quý 1,';
                }
                if (manufacture.quarter_2) {
                    str += ' Quý 2,';
                }
                if (manufacture.quarter_3) {
                    str += ' Quý 3,';
                }
                if (manufacture.quarter_4) {
                    str += ' Quý 4';
                }
                return str.replace(/,(\s+)?$/, '');
            }

            $scope.addProduct = function (product) {
                if (!$scope.form.product_search) $scope.form.product_search = [];
                $scope.form.product_search.push({
                    id: product.id,
                    code: product.code_raw
                });
                toastr.success('Thêm thành công');
            }

            $scope.removeProduct = function (index) {
                $scope.form.product_search.splice(index, 1);
            }

            $scope.clearProduct = function () {
                $scope.form.product_search = [];
            }

            $(document).on('click', '.export-button', function (event) {
                window.location.href = $(this).data('href') + "?" + $.param($scope.form);
            })

            $(document).on('click', '.print-button', function (event) {
                window.open($(this).data('href') + "?" + $.param($scope.form) , '_blank');
            })

            $scope.clear = function () {
                $scope.form.year = null;
                $scope.form.product_search = [];
                $scope.form.company_id = null;
                $scope.form.department_id = null;
                $scope.form.manufacture_id = null;
                setTimeout(function() {
                    $('.select2').val("").trigger('change');
                }, 0);
            }

        })


    </script>
@endsection
