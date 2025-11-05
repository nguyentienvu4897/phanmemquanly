@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
   Chi tiết phiếu phân công nhân viên phụ trách thương hiệu - hãng sản xuất {{ $objects->code }}
@endsection

@section('content')
    <div ng-controller="AssignBrand">
        @include('assign_employee_brand.form_show')
        <hr>
        <div class="text-right">
            <a href="{{ route('assign.employee.index') }}?type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    @include('assign_employee_brand.partials.AssignDepartment')
    @include('assign_employee_brand.partials.AssignDepartmentBrand')
    @include('assign_employee_brand.partials.AssignDepartmentBrandDetail')
    <script>
        app.controller('AssignBrand', function($scope, $http, $location, $sce) {
            $scope.departments = @json($departments);
            $scope.department_id ={{ $department_id }};
            $scope.loading = {};

            $scope.form = new AssignDepartment(@json($objects), {mode: 'show', scope: $scope});
            $scope.submit = function(status = 1) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.status = status;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('assign.employee.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('assign.employee.index') }}?type=all";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.submit = false;
                        $scope.$applyAsync();
                    }
                });
            }
            setTimeout(() => {
                $('.select2-employee-department').select2({
                    placeholder: "Chọn nhân viên",
                    allowClear: true,
                    ajax: {
                        delay: 350,
                        url: '{{ route('employee.searchEmployeeByKeyword') }}',
                        data: function (params) {
                            return {
                                keywords: params.term,
                                department_id: $scope.form.department_id,
                            };
                        },
                        dataType: 'json',
                        processResults: function (data) {
                            let customers = data.data.map(c => { return  {id: c.id, text: (c.info.code + ' - ' + c.info.fullname + ' - ' + c.info.department.code)}})
                            return {
                                results: customers
                            };
                        }
                    }
                });
                    $('.select2-employee-department').trigger('change');
                }, 100);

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
                        $scope.department_id = $scope.form.department_id;
                    } else {
                        $scope.form.department_id = $scope.department_id;
                        setTimeout(function() {
                            $('.department_id').val($scope.department_id).trigger('change');
                        }, 0);
                        swal.close();
                        $scope.$applyAsync();
                    }
                })
            }

            $scope.filter = function() {
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('assign.employee.getDataDepartment') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        department_id: $scope.form.department_id,
                    },
                    success: function(response) {
                        if (response.success) {
                            if (response.data.length) {
                                $scope.form.brands = response.data.map(val => new AssignDepartmentBrand(val));
                                setTimeout(() => {
                                    $('.select2-employee-department').select2({
                                        placeholder: "Chọn nhân viên",
                                        allowClear: true,
                                        ajax: {
                                            delay: 350,
                                            url: '{{ route('employee.searchEmployeeByKeyword') }}',
                                            data: function (params) {
                                                return {
                                                    keywords: params.term,
                                                    department_id: $scope.form.department_id,
                                                };
                                            },
                                            dataType: 'json',
                                            processResults: function (data) {
                                                let customers = data.data.map(c => { return  {id: c.id, text: (c.info.code + ' - ' + c.info.fullname + ' - ' + c.info.department.code)}})
                                                return {
                                                    results: customers
                                                };
                                            }
                                        }
                                    });
                                        $('.select2-employee-department').trigger('change');
                                    }, 100);
                            } else {
                                $scope.form.brands = [];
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
