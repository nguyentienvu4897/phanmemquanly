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
    Chi tiết lịch sử phiếu phân chia thị trường theo phòng ban {{ $objects->code }}
@endsection

@section('content')
<div ng-controller="Division">
    @include('division.department.form_show')
    @include('division.department.modal.division_histories')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('division.department.partials.DivisionMarketDepartment')
@include('division.department.partials.DivisionMarketDepartmentProvince')
<script>
app.controller('Division', function($scope, $http, $location, $sce) {
    $scope.form = new DivisionMarketDepartment(@json($objects), {mode: 'edit', scope: $scope});
    $scope.vehicleManufacts = @json(\App\Model\Common\VehicleManufact::getForSelect());
    $scope.departments = @json($departments);
    $scope.s_provinces = @json($provinces);
    $scope.loading = {};
    $scope.isShow = 'show';
    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        $.ajax({
            type: 'PUT',
            dataType: 'json',
            contentType: 'application/json',
            url: "{{ route('division_market_department.update', $objects->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('division_market_department.index') }}";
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

    $scope.openDivisionHistory = function() {
	    $('#modal-detail').modal('show');
    }

})
</script>
@endsection
