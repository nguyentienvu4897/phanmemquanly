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
    Chạy lại hỗ trợ hạch toán
@endsection

@section('content')
    <div ng-controller="run_support_accounting">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin chung</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-7">
                                <div class="d-flex">
                                    <h5 class="mr-5">Nội dung cần chạy</h5>
                                    <div class="border-checkbox-section mr-5">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="quyet_toan" ng-model="form.settlement_contract">
                                            <label class="border-checkbox-label m-0" for="quyet_toan">Quyết toán HD hãng</label>
                                        </div>
                                    </div>
                                    <div class="border-checkbox-section mr-5">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="htht" ng-model="form.support_accounting">
                                            <label class="border-checkbox-label m-0" for="htht">Hỗ trợ hạch toán</label>
                                        </div>
                                    </div>
                                    <div class="border-checkbox-section mr-5">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="wr_htht" ng-model="form.wr_support_accounting">
                                            <label class="border-checkbox-label m-0" for="wr_htht">Hỗ trợ hạch toán hợp đồng dịch vụ</label>
                                        </div>
                                    </div>
                                    <div class="border-checkbox-section mr-5">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="xuat_hang" ng-model="form.export_product">
                                            <label class="border-checkbox-label m-0" for="xuat_hang">Xuất hàng dịch vụ</label>
                                        </div>
                                    </div>
                                    <div class="border-checkbox-section mr-5">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="nhap_hang" ng-model="form.import_product">
                                            <label class="border-checkbox-label m-0" for="nhap_hang">Nhập hàng</label>
                                        </div>
                                    </div>
                                    <div class="border-checkbox-section mr-5">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="service_accounting" ng-model="form.service_accounting">
                                            <label class="border-checkbox-label m-0" for="service_accounting">Xuất dịch vụ</label>
                                        </div>
                                    </div>

                                    <div class="border-checkbox-section mr-5">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="wr_service_accounting" ng-model="form.wr_service_accounting">
                                            <label class="border-checkbox-label m-0" for="wr_service_accounting">Xuất dịch vụ HDDV</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group custom-group">
                                            <label>Số hợp đồng</label>
                                            <input class="form-control" ng-model="form.contractable_code">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group custom-group">
                                            <label>Phiếu xuất hàng</label>
                                            <input class="form-control" ng-model="form.product_export_code">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group custom-group">
                                            <label>Phiếu hạch toán dịch vụ HDDV</label>
                                            <input class="form-control" ng-model="form.code">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="border-checkbox-section mr-5">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="re_cal_all" ng-model="form.re_cal_all">
                                                <label class="border-checkbox-label m-0" for="re_cal_all">Tính lại hết</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group custom-group">
                                            <label>Phòng ban</label>
                                            <select class="form-control select2" ng-model="form.department_id" ng-change="onChangeDepartment()">
                                                <option value="">Chọn phòng ban</option>
                                                <option ng-repeat="c in departments track by $index" ng-value="c.id" ng-selected="c.id == form.department_id">
                                                    <% c.name %>
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="card">
                    <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border">
                                <thead class="sticky-thead">
                                <tr>
                                    <th>STT</th>
                                    <th>Tên nhân viên</th>
                                    <th>
                                        <div class="border-checkbox-section">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.check_all" ng-click="checkAll()">
                                                <label class="border-checkbox-label m-0" for="checkAll"></label>
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="form.employees && form.employees.length" ng-repeat="employee in form.employees track by $index">
                                    <td class="text-center v-align-middle"><% ($index + 1) %></td>
                                    <td class="text-left v-align-middle"><% employee.name %></td>
                                    <td class="text-center v-align-middle">
                                        <div class="border-checkbox-section">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="employee.allow" ng-click="checkEmployee()">
                                                <label class="border-checkbox-label m-0" for="detail<% $index %>"></label>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-right mt-1">
                            <button class="btn btn-info" ng-click="run()" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-fast-forward"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                RUN
                            </button>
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
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('run_support_accounting', function($scope) {
            $scope.loading = {};
            $scope.form = {
                department_id: '',
                contractable_code: '',
                product_export_code: '',
                check_all: false,
                support_accounting: false,
                service_accounting: false,
                export_product: false,
                import_product: false,
                re_cal_all: false,
                employees: []
            };
            $scope.departments = @json(\App\Model\Common\Department::getForSelect(true));

            $scope.onChangeDepartment = () => {
                $scope.form.employees = $scope.form.department_id ? EMPLOYEES.filter(val => val.department_id == $scope.form.department_id) : [];
            }

            $scope.checkAll = () => {
                $scope.form.employees = $scope.form.employees.map(val => {
                    return {...val, allow: $scope.form.check_all}
                });
            }

            $scope.checkEmployee = () => {
                let status = true;
                $scope.form.employees.forEach(function (employee) {
                    if (!employee.allow) {
                        status = false;
                        return false;
                    }
                })
                $scope.form.check_all = status;
            }

            $scope.run = function() {
                $scope.loading.search = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('run_support_accounting.run') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        employees: $scope.form.employees.filter(val => val.allow)
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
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

        })
    </script>
@endsection
