@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
   Duyệt phiếu phân công phòng phụ trách thương hiệu - hãng sản xuất {{ $object->code }}
@endsection

@section('content')
    <div ng-controller="AssignBrand">
        @include('assign_department_brand.form')

        <div class="form-group custom-group">
            <label class="form-label">Ghi chú duyệt</label>
            <textarea rows="3" class="form-control" ng-model="form.valid_comment"></textarea>
            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['approver_comment'][0] %></strong>
            </span>

        </div>

        <hr>
        <div class="text-right">
            @if($object->canApprove())
                <button ng-click="approve(3)" class="btn btn-success btn-cons" ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-check"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Duyệt
                </button>
                <button ng-click="approve(4)" class="btn btn-danger btn-cons" ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-times"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Không duyệt
                </button>
            @endif

            <a href="{{ route('assign-department-brand.index') }}" class="btn btn-danger btn-cons">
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
    @include('assign_department_brand.partials.AssignDepartment')
    @include('assign_department_brand.partials.AssignDepartmentBrand')
    @include('assign_department_brand.partials.AssignDepartmentBrandDetail')
    <script>
        app.controller('AssignBrand', function($scope, $http, $location, $sce) {
            $scope.brands = @json(\App\Model\Product\Brand::getForSelect());
            $scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
            $scope.departments = @json(\App\Model\Common\Department::getForSelect(true));

            $scope.loading = {};
            $scope.is_approve = true;
            $scope.form = new AssignDepartment(@json($object), {scope: $scope, mode: 'edit'});
            $scope.submit = function(status = 1) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.status = status;

            }

            $scope.approve = function(status) {
                let data = $scope.form.submit_data;
                data.status = status;
                data.approver_comment = $scope.form.valid_comment;
                $scope.loading.submit = true;

                $.ajax({
                    type: 'POST',
                    url: "{{ route('assign-department-brand.submitApprove', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('assign-department-brand.index') }}";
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

        })
    </script>
@endsection
