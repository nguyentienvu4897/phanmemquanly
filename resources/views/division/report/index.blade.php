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
            position: relative;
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
            min-width: 50px;
            position: sticky;
            left: 0;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
        .basic-table .head-col-2 {
            position: sticky;
            left: 0;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
        .basic-table .head-col-3 {
            min-width: 200px;
            position: sticky;
            left: 0;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
        .basic-table .head-col-4 {
            min-width: 200px;
            position: sticky;
            left: 200px;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
    </style>
@endsection

@section('title')
    Báo cáo phân chia thị trường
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
                                        <label>Quốc gia</label>
                                        <select class="select2-dynamic form-control"
                                            ng-change="chooseNation(form.nation_id)" name="nation_id"
                                            ng-model="form.nation_id">
                                            <option value="">Chọn quốc gia</option>
                                            <option ng-repeat="nation in nations" ng-value="nation.id"
                                                ng-selected="form.nation_id == nation.id">
                                                <% nation.name %>
                                            </option>
                                        </select>
                                    </div>
                            </div>
                            <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Khu vực</label>
                                        <select class="form-control select2" ng-model="form.area_id" multiple ng-change="changeArea()">
                                            <option ng-repeat="area in areas" ng-value="area.id"><% area.name %></option>
                                        </select>
                                    </div>
                            </div>
                            <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Tỉnh/TP</label>
                                        <select class="form-control select2 province_id" ng-model="form.province_ids" multiple>
                                            <option ng-repeat="province in s_provinces" ng-value="province.id"><% province.name %></option>
                                        </select>
                                    </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Phụ trách hãng</label>
                                    <select class="form-control select2" ng-model="form.in_charge">
                                        <option ng-value="" ng-selected="!form.in_charge">Tất cả</option>
                                        <option ng-value="1" ng-selected="form.in_charge == 1">Có</option>
                                        <option ng-value="2" ng-selected="form.in_charge == 2">Không</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Phòng phụ trách</label>
                                    <select class="form-control select2"  id="select-department" ng-model="form.department_id" ng-change="onChangeDepartment()" multiple>
                                        <option value="">Chọn phòng ban</option>
                                        <option ng-repeat="d in departments track by $index" value="<% d.id %>" ng-selected="d.id == form.department_id">
                                            <% d.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Nhân viên phụ trách</label>
                                    <select class="form-control select2" id="select-employee" ng-model="form.employee_id" multiple>
                                        <option ng-repeat="e in employees track by $index" value="<% e.id %>">
                                            <% e.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hãng xe</label>
                                    <select class="form-control select2" ng-model="form.vehicle_manufact_id" multiple>
                                        <option ng-repeat="e in vehicleManufacts" ng-value="e.id" ng-selected="e.id == form.vehicle_manufact_id"><% e.name %></option>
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

                            <button class="btn btn-primary print-button"
                                    data-href="{{route('division_market_report.print')}}">
                                <i class="fa fa-print"></i>
                                In
                            </button>

                            <button class="btn btn-primary export-button"
                                    data-href="{{route('division_market_report.export')}}">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
                            </button>
                            <button class="btn btn-success refresh-button mr-1" ng-click="onClear()"><i
                                    class="fa fa-refresh"></i></button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-hover" ng-if=" form.type == 1 ">
                                <thead class="sticky-thead">
                                    <tr>
                                        <th class="space-normal td-width-30">STT</th>
                                        <th class="space-normal">Tỉnh/TP</th>
                                        <th class="space-normal" >Phòng phụ trách</th>
                                        <th class="space-normal" >Nhân viên phụ trách</th>
                                        <th class="space-normal" >Số điện thoại</th>
                                        <th class="space-normal" >Phụ trách tất cả các hãng</th>
                                        <th class="space-normal" >Hãng xe phụ trách</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-if="!loading.search && data && data.length" class="text-bold" ng-repeat-start="(index, province) in data track by $index">
                                        <td rowspan="<% province.rowspan %>" class="text-left v-align-middle"><% (current.page - 1) * per_page + $index + 1 %></td>
                                        <td rowspan="<% province.rowspan %>" class="text-left v-align-middle"><% province.province_name %></td>
                                        <td colspan="5" class="p-0"></td>
                                    </tr>
                                        <tr ng-repeat-start="(dIndex, d) in province.departments track by $index">
                                                <td rowspan="<% d.rowspan %>" class="v-align-middle text-left"><% d.department_name %></td>
                                                <td colspan="4" class="p-0"></td>
                                        </tr>
                                            <tr ng-repeat="(eIndex, e) in d.employees track by $index">
                                                    <td class="v-align-middle text-left"><% e.employee_name %></td>
                                                    <td class="v-align-middle text-left"><% e.employee_phone %></td>
                                                    <td class="v-align-middle text-center"><% (e.in_charge) ? 'X' : '' %></td>
                                                    <td class="v-align-middle text-left"><%  e.vehicle_name %></td>
                                            </tr>
                                        <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="loading.search">
                                        <td colspan="7"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                    </tr>
                                    <tr ng-if="!loading.search && (!data || !data.length)">
                                        <td colspan="7">Chưa có dữ liệu</td>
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
    @include('division.report.partials.DivisionMarketReport')
    @include('division.report.partials.DivisionMarketDeparmentsReport')
    @include('division.report.partials.DivisionMarketEmployeeReport')
    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Contract', function($scope) {
            $scope.form = {
                nation_id: '',
                area_id: '',
                province_ids: '',
                in_charge: '',
                department_id: '',
                employee_id: '',
                vehicle_manufact_id: ''
            }
            $scope.form = new DivisionMarketReport({});
            $scope.nations = @json(App\Model\Common\Nation::getForSelect());
            $scope.areas = @json(App\Model\Common\Area::getForSelect());
            $scope.provinces = @json($provinces);
            $scope.departments = @json(\App\Model\Common\Department::getForSelect());
			$scope.employees = @json($employees);
            $scope.vehicleManufacts = @json(\App\Model\Common\VehicleManufact::select(['id', 'name'])->where('status', 1)->get());
            $scope.s_provinces = $scope.provinces;
            $scope.loading = {};
            $scope.form.nation_id = 1;
            $scope.current = {page: 1,  detail: {page: 1}};
            $scope.total_items = 0;
            $scope.per_page = 15;
            $scope.form.type = 1;


            $scope.chooseNation = function(val) {
                $scope.form.nation_id = val;
                $scope.areas = $scope.areas.filter(val => val.nation_id == $scope.form.nation_id);
            }

            $scope.changeArea = function () {
                $scope.s_provinces = $scope.provinces.filter(val => arrayInclude( $scope.form.area_id, val.area_id))
                $scope.form.province_ids = [];
                if (!$scope.s_provinces.length) {
                    $scope.s_provinces = $scope.provinces;
                }
                setTimeout(function() {
                    $('.province_id').val(null).trigger('change');
                }, 0);
            }

            $scope.onChangeDepartment = function () {
                $scope.employees = $scope.employees.filter(val => arrayInclude( $scope.form.department_id, val.department_id))
            }
    
            $scope.onClear = () => {
                for (const item in $scope.form) {
                    $scope.form[item] = '';
                }
                $scope.errors = {};
                setTimeout(function() {
                    $('.select2').trigger('change');
                    $('.select2-customers').trigger('change');
                }, 0);
                $scope.$applyAsync();
            }

            $scope.filter = function(page = 1, reload = false) {
                $scope.current.page = page;
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('division_market_report.searchData') }}",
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
                            $scope.data = response.data.data.map(val => new DivisionMarketReport(val));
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

            $(document).on('click', '.export-button', function (event) {
                window.location.href = $(this).data('href') + "?" + $.param($scope.form) + '&per_page=9999999999999999';
            })

            $(document).on('click', '.print-button', function (event) {
                window.open($(this).data('href') + "?" + $.param($scope.form) + '&per_page=9999999999999999' , '_blank');
            })
        })
    </script>
@endsection
