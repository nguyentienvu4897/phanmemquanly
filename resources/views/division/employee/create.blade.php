@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
<style>
    #search-product-table tr {
        cursor: pointer;
    }
    #search-product-table_wrapper .row:first-child {
        display: none;
    }

    .col-bold {
        border-bottom: 2px solid #d5a5a5 !important;
    }

    .modal-company {
        z-index: 9998 !important;
    }

    .basic-table thead{
        position: sticky;
        top: 0; /* Don't forget this, required for the stickiness */
        box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
        z-index: 6 !important;
    }

    .basic-table .head-col-1 {
            min-width: 50px;
            position: sticky;
            left: 0;
            z-index: 5;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
    }

    .basic-table .head-col-2 {
        position: sticky;
        left: 50px;
        z-index: 5;
        box-shadow: 1 0 0 0;
        background-color: #fafafa;
    }

    .basic-table .head-col-3 {
        position: sticky;
        left: 130px;
        z-index: 5;
        box-shadow: 0 0 0 0;
        background-color: #fafafa;
    }
    .custom-text-wrap {
        text-wrap: inherit !important;
    }
</style>
@endsection

@section('title')
    Tạo phiếu phân chia thị trường theo nhân viên
@endsection

@section('content')
<div ng-controller="Division">
    @include('division.employee.form')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('division.employee.partials.DivisionMarketDepartment')
@include('division.employee.partials.DivisionMarketEmployee')
@include('division.employee.partials.DivisionMarketDepartmentProvince')
<script>
app.controller('Division', function($scope, $http, $location, $sce) {
    $scope.form = new DivisionMarketDepartment(@json($objects), {mode: 'create', scope: $scope});
    $scope.vehicleManufacts = @json($vehicleManufacts);
    $scope.departments = @json($departments);
    $scope.s_provinces = @json($provinces);
    $scope.loading = {};
    $scope.textEmployees = '';

    $scope.checkConditionSearch = () => {
        let flag = true;
        $scope.textEmployees = '';
        $scope.arrProvince = [];
        let employeesProvince = $scope.form.employees;
        employeesProvince.forEach(function (item) {
            if (!item.provinces.length) {
                $scope.textEmployees += item.name + '<br>';
            }
        })
        if ($scope.textEmployees) {
            flag = false;
        }
        return flag;
    }

    $scope.checkConditionProvinceSearch = () => {
        let flag = true;
        $scope.arrProvince = [];
        $scope.textProvince = '';
        let employeesProvince = $scope.form.employees;
        employeesProvince.forEach(function (item) {
            if (item.provinces.length) {
                item.provinces.forEach(function (p) {
                    if (p.province) {
                        $scope.arrProvince.push(p.province);
                    }
                })
            }
        })
        if ($scope.arrProvince) {
            $scope.missingProvinces = $scope.s_provinces.filter(function(s_province) {
                return !$scope.arrProvince.some(function(arr_province) {
                    return s_province.id === arr_province.id;
                });
            });
            if ($scope.missingProvinces.length) {
                flag = false;
                $scope.missingProvinces.forEach(function (item) {
                    $scope.textProvince += item.name + '<br>';
                })
            } else {
                flag = true;
            }
        } else {
            flag = false;
        }
        return flag;
    }

    $scope.submitData = function (status) {
        let flag = $scope.checkConditionSearch();
        let flagProvince = $scope.checkConditionProvinceSearch();
        if (flag == false) {
            swal({
                title: "Xác nhận!",
                text:  $scope.textEmployees + `Chưa được phân công thị trường, bạn có đồng ý lưu không? <br>`,
                html: true,
                type: "warning",
                showCancelButton: true,
                closeOnConfirm: true,
                // showLoaderOnConfirm: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
            }, function(isConfirm) {
                if (isConfirm === false) return false;
                if (flagProvince == false) {
                    setTimeout(function() {
                        swal({
                            title: "Xác nhận!",
                            text: $scope.textProvince + `Chưa được phân công cho nhân viên, bạn có đồng ý lưu không? <br>`,
                            html: true,
                            type: "warning",
                            showCancelButton: true,
                            closeOnConfirm: false,
                            confirmButtonClass: "btn-danger",
                            confirmButtonText: "Xác nhận",
                            cancelButtonText: "Hủy",
                        }, function(isConfirm1) {
                            if (isConfirm1 === false) return false;
                            $scope.submit(status);
                        });
                    }, 300);
                } else {
                    $scope.submit(status);
                }
            })
        } else if(flagProvince == false) {
                    swal({
                       title: "Xác nhận!",
                       text: $scope.textProvince + `Chưa được phân công cho nhân viên, bạn có đồng ý lưu không? <br>`,
                       html: true,
                       type: "warning",
                       showCancelButton: true,
                       closeOnConfirm: false,
                       // showLoaderOnConfirm: true,
                       confirmButtonClass: "btn-danger",
                       confirmButtonText: "Xác nhận",
                       cancelButtonText: "Hủy",
                   }, function(isConfirm) {
                       if (isConfirm === false) return false;
                       $scope.submit(status);
                   })
        } else {
            $scope.submit(status);
        }
    }

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        $.ajax({
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            url: "{{ route('division_market_employee.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('division_market_employee.index') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                    setTimeout(() => {
                        // Should be scroll to the invalid field incase input invalid data into any field and click
                        const listErrors = $('.invalid-feedback');
                        if (listErrors.length) {
                                listErrors[0].scrollIntoView({
                                behavior: 'smooth',
                                block: 'center',
                            });
                        }
                    }, 100);
                    if ($scope.errors) {
                        $scope.errors.employees = ["bắt buộc nhập"];
                    }
                }
            },
            error: function(err) {
                $scope.loading.submit = false;
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.filterDepartment = function() {
        swal({
            title: "Nếu bạn thay đổi phòng ban, các thông tin sẽ thay đổi theo!",
            text: "Bạn có chắc chắn muốn thay đổi?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: false
        }, function(isConfirm) {
            if (isConfirm) {
                $scope.filter();
                swal.close();
                $scope.$applyAsync();
                // $scope.department_id = $scope.form.department_id;
            } else {
                // $scope.form.department_id = $scope.department_id;
                // setTimeout(function() {
                //     $('.department_id').val($scope.department_id).trigger('change');
                // }, 0);
                swal.close();
                $scope.$applyAsync();
            }
        })
    }

    $scope.filter = function() {
        $scope.loading.search = true;
        $.ajax({
            type: 'GET',
            url: "{{ route('division_market_employee.getDataDepartment') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                department_id: $scope.form.division_department_id,
            },
            success: function(response) {
                if (response.success) {
                    if (response.data.length) {
                        $scope.form.employees = response.data.map(val => new DivisionMarketEmployee(val, $scope.form));
                        $scope.s_provinces = response.provinces;
                        // $scope.vehicleManufacts = response.vehicleManufacts;
                    } else {
                        $scope.form.employees = [];
                    }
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

    $scope.filterProvince = function(p) {
        $.ajax({
            type: 'GET',
            url: "{{ route('division_market_employee.getDataProvince') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                department_id: $scope.form.division_department_id,
                province_id: p.province_id,
            },
            success: function(response) {
                if (response.success) {
                    if (response.vehicleManufacts.length) {
                        p.vehicleManufacts = response.vehicleManufacts;
                        p.is_all_vehicle = response.is_all_vehicle;
                    } else {
                        p.vehicleManufacts = [];
                    }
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
