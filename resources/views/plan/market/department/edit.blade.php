@extends('layouts.app')

@section('css')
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
</style>
@endsection

@section('title')
Chỉnh Sửa Lập kế hoạch phát triển thị trường Phòng ban
@endsection

@section('content')
<div ng-controller="Plan">
    @include('plan.market.department.form')
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('partials.classes.plan.market.department.MarketDepartmentPlanCustomer')
@include('partials.classes.plan.market.department.MarketDepartmentEmployeePlanProvince')
@include('partials.classes.plan.market.department.MarketDepartmentEmployeePlanMonth')
@include('partials.classes.plan.market.department.MarketDepartmentEmployeePlan')
@include('partials.classes.plan.market.department.MarketDepartmentPlan')
@include('partials.classes.plan.market.department.MarketDepartmentPlanMarketTab')
@include('partials.classes.plan.market.department.MarketDepartmentMonthPlanMarketTab')
@include('partials.classes.plan.market.department.MarketDepartmentEmployeePlanMarketTab')
@include('partials.classes.plan.market.department.MarketDepartmentEmployeePlanMarketTabMonth')
@include('partials.classes.plan.market.department.MarketDepartmentMonthPlanMarketTabMonth')
<script>
app.controller('Plan', function($scope, $http, $location, $sce) {
    $scope.form = new MarketDepartmentPlan(@json($objects), {mode: 'edit', scope: $scope});
    $scope.isShow = 'edit';
    $scope.years = @json($years);
    $scope.departments = @json($departments);
    $scope.s_provinces = @json($provinces);
    $scope.department_id ={{ $department_id }};
    @include('plan.market.department.formJs')

    $scope.market_tab = function() {
        $scope.form.active_market_tab = 0;
        $scope.loading.search = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            url: "{{ route('plan_market_department.marketTab') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    let dataArray = Object.values(response.data);
                    $scope.markets = dataArray.map(val => new MarketDepartmentPlanMarketTab(val));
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
    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        $.ajax({
            type: 'PUT',
            dataType: 'json',
            contentType: 'application/json',
            url: "{{ route('plan_market_department.update', $objects['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('plan_market_department.index') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                    if ($scope.errors) {
                        $scope.errors.employees = ["bắt buộc nhập"];
                    }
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

    $scope.market_tab_month = function() {
        $scope.form.active_market_tab = 0;
        $scope.loading.search = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            url: "{{ route('plan_market_department.marketTabMonth') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    let dataArray = Object.values(response.data);
                    $scope.markets = dataArray.map(val => new MarketDepartmentMonthPlanMarketTabMonth(val));
                    $scope.summary = response.summary;
                } else {
                    toastr.warning(response.message);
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

    $scope.onInputBlur = function (p, c) {
        let exist = p.customers.find(val=> (val.customer_fullname == c.customer_fullname && c.$$hashKey != val.$$hashKey));
        if (!exist) {
            return c.customer_fullname;
        }
        c.customer_fullname = '';
        return;
    }
})
</script>
@endsection
