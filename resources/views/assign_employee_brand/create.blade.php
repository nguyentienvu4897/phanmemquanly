@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Tạo phiếu phân công nhân viên phụ trách thương hiệu - hãng sản xuất
@endsection

@section('content')
<div ng-controller="AssignBrand">
    @include('assign_employee_brand.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt
        </button>
        <a href="{{ route('assign.employee.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
    @include('assign_employee_brand.modal.brand_import')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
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
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('AssignBrand', function($scope, $http, $location, $sce) {
        $scope.departments = @json($departments);
        $scope.department_id ={{ $department_id }};
        $scope.employees = @json($employees);
        $scope.brands = @json(App\Model\Product\Brand::getForSelect());
        $scope.manufactures = @json(App\Model\Product\Manufacture::getForSelect());
        $scope.loading = {};
        $scope.current = {page: 1};
        $scope.total_items = 0;
        $scope.per_page = 10;


            $scope.form = new AssignDepartment(@json($objects), {mode: 'create', scope: $scope});
            $scope.form_detail = {
                'manufacture_id': null,
                'brand_id': null,
                'brands' : @json($objects_detail['brands'])
            };

            $scope.submit = function(status = 1) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.status = status;
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    contentType: 'application/json',
                    url: "{{ route('assign.employee.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: JSON.stringify(data),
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
                        $scope.form.brands = [];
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

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $scope.filter = function(page = 1) {
                $scope.loading.search = true;
                $scope.form_detail.brands = [];
                $.ajax({
                    type: 'GET',
                    url: "{{ route('assign.employee.getDataDepartment') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        manufacture_id: $scope.form_detail.manufacture_id || '',
                        brand_id: $scope.form_detail.brand_id || '',
                        status: $scope.form_detail.status || 0,
                        department_id: $scope.form.department_id,
                        per_page: $scope.per_page,
                        current_page: page,
                    },
                    success: function(response) {
                        if (response.success) {
                            if (response.data.data.length) {
                                $scope.form_detail.brands = response.data.data;
                                $scope.total = response.total;
                                $scope.total_items = response.data.total;
                                $scope.current.page = response.data.current_page;
                                $scope.getEmployees();
                            } else {
                                $scope.form_detail.brands = [];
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
        $scope.addListBrand = function() {
            $scope.clearDetail();
            $scope.filter();
            $("#searchExtendBrand").modal('show');
        };

        $scope.getEmployees = function() {
            if ($scope.form.department_id) {
                return $scope.employees.filter(e => e.department_id == $scope.form.department_id);
            }
            return $scope.employees;
        }
        setTimeout(() => {
            $('.employee_id').trigger('change');
        }, 100);
        // chọn tất cả bản ghi trên danh sách hồ sơ hàng hóa muốn đồng bộ
        $scope.$watch('form_detail.checkAllBrand', function () {
            if($scope.form_detail.brands) {
                if($scope.form_detail.checkAllBrand) {
                    $scope.form_detail.brands = $scope.form_detail.brands.map(val => {
                        return {...val, checked: true}
                    });
                } else {
                    $scope.form_detail.brands = $scope.form_detail.brands.map(val => {
                        return {...val, checked: false}
                    });
                }
            }
        })

        $scope.chooseExtendBrand = function() {
            let brandChecked = {};

            if(! $scope.form_detail.brands) {
                toastr.warning('Chưa chọn thương hiệu hãng sản xuất');
                return;
            }

            if($scope.form_detail.brands) {
                brandChecked = $scope.form_detail.brands.filter(val => val.checked);
            }

            if($scope.form_detail.brands && ! brandChecked.length) {
                toastr.warning('Chưa chọn thương hiệu hãng sản xuất');
                return;
            }

            if ($scope.form.brands && $scope.form.brands.length > 0) {
                brandChecked.forEach(val => {
                    // Kiểm tra xem val.brand_id đã tồn tại trong $scope.form.brands chưa
                    const brandExists = $scope.form.brands.some(brand => brand.brand_id === val.brand_id);

                    if (!brandExists) {
                        // Nếu val.brand_id không tồn tại trong $scope.form.brands, thì mới push vào
                        $scope.form.brands.push(new AssignDepartmentBrand(val));
                    }
                });
            } else {
                $scope.form.brands = brandChecked.map(val => new AssignDepartmentBrand(val));
            }

            // $scope.form_detail.brands = $scope.form_detail.brands.map(val => {
            //     return {...val, checked: false}
            // });
            setTimeout(() => {
                toastr.success('Chọn thương hiệu hãng sản xuất thành công');
                $('.employee_id').trigger('change');
            }, 100);
            // $("#searchExtendBrand").modal('hide');
        }

        $scope.clearDetail = function () {
            $scope.form_detail.manufacture_id = null;
            $scope.form_detail.brand_id = null;
            $scope.form_detail.status = null;
            setTimeout(function() {
                $('.employee-search').val(null).trigger('change');
            }, 0);
        }

        $scope.filterDetail = function (page = 1) {
            $scope.loading.search = true;
            $scope.form_detail.brands = [];
            $.ajax({
                type: 'GET',
                url: "{{ route('assign.employee.getDataDepartment') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
                    manufacture_id: $scope.form_detail.manufacture_id || '',
                    brand_id: $scope.form_detail.brand_id || '',
                    status: $scope.form_detail.status || 0,
                    department_id: $scope.form.department_id,
                    per_page: $scope.per_page,
                    current_page: page,
                },
                success: function(response) {
                    if (response.success) {
                        if (response.data.length) {
                            $scope.form_detail.brands = response.data;
                        } else {
                            $scope.form_detail.brands = [];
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
