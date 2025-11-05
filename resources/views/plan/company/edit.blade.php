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
        word-wrap: break-word !important;
    }
</style>
@endsection

@section('title')
Chỉnh sửa Lập kế hoạch bán hàng của công ty
@endsection

@section('content')
<div ng-controller="Plan">
    @include('plan.company.form')
    @include('plan.company.modal_company_edit')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('partials.classes.plan.company.SalesCompanyPlanCustomer')
@include('partials.classes.plan.company.SalesCompanyEmployeePlanProvince')
@include('partials.classes.plan.company.SalesCompanyEmployeePlanMonth')
@include('partials.classes.plan.company.SalesCompanyEmployeePlan')
@include('partials.classes.plan.company.SalesCompanyPlan')
@include('partials.classes.plan.company.SalesCompanyDepartmentPlan')
@include('partials.classes.plan.company.SalesCompanyPlanMarketTab')
@include('partials.classes.plan.company.SalesCompanyMonthPlanMarketTab')
@include('partials.classes.plan.company.SalesCompanyEmployeePlanMarketTab')
@include('partials.classes.plan.company.SalesEmployeePlan')
@include('partials.classes.plan.company.SalesEmployeeSubPlan')
@include('partials.classes.plan.company.SalesCompanyProvincePlanMarketTabMonth')
@include('partials.classes.plan.company.SalesCompanyMonthPlanMarketTabMonth')
@include('partials.classes.plan.company.SalesCompanyDepartmentPlanMarketTabMonth')
<script>
app.controller('Plan', function($scope, $http, $location, $sce) {
    $scope.form = new SalesCompanyPlan(@json($objects), {mode: 'edit', scope: $scope});
    $scope.years = @json($years);
    $scope.isShow = 'edit';
    $scope.departments = @json($departments);
    $scope.provinces = @json($provinces);
    @include('plan.company.formJs')

    $scope.market_tab = function() {
        $scope.form.active_market_tab = 0;
        $scope.loading.search = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            url: "{{ route('plan_sale_company.marketTab') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    let dataArray = Object.values(response.data);
                    $scope.sales = dataArray.map(val => new SalesCompanyPlanMarketTab(val));
                    $scope.summary = response.summary;
                } else {
                    toastr.warning(response.message);
                }
            },
            error: function(err) {
                $scope.loading.search = false;
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.search = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.market_tab_month = function() {
        $scope.form.active_market_tab = 0;
        $scope.loading.search = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            url: "{{ route('plan_sale_company.marketTabMonth') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    let dataArray = Object.values(response.data);
                    $scope.sales = dataArray.map(val => new SalesCompanyMonthPlanMarketTabMonth(val));
                    $scope.summary = response.summary;
                } else {
                    toastr.warning(response.message);
                }
            },
            error: function(err) {
                $scope.loading.search = false;
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.search = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.save = function() {
        $scope.loading.submit = true;
        let data = $scope.detail.submit_data;
        $.ajax({
            type: 'POST',
            url: "{{ route('plan_sale_company.storePlanDetail') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    $scope.filter();
                    setTimeout(function() {
                    $("#modal-detail").modal('hide');
                }, 1000);
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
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

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        $.ajax({
            type: 'PUT',
            dataType: 'json',
            contentType: 'application/json',
            url: "{{ route('plan_sale_company.update', $objects['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('plan_sale_company.index') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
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
})
</script>
@endsection
