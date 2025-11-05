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
            background-color: #fafafa;
    }

    .basic-table .head-col-2 {
        position: sticky;
        left: 80px;
        z-index: 5;
        background-color: #fafafa;
    }

    .basic-table .head-col-3 {
        position: sticky;
        left: 186px;
        z-index: 5;
        background-color: #fafafa;
    }
</style>
@endsection

@section('title')
Chỉnh Sửa Lập Kế hoạch bán hàng của nhân viên
@endsection

@section('content')
<div ng-controller="Plan">
    @include('plan.form')
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('partials.classes.plan.SaleEmployeePlanCustomer')
@include('partials.classes.plan.SaleEmployeePlanProvince')
@include('partials.classes.plan.SaleEmployeePlanMonth')
@include('partials.classes.plan.SaleEmployeePlan')
@include('partials.classes.plan.SaleEmployeeMonthPlanMarketTab')
@include('partials.classes.plan.SaleEmployeePlanMarketTab')
@include('partials.classes.plan.SaleEmployeeMonthPlanMarketTabMonth')
@include('partials.classes.plan.SaleEmployeeProvincePlanMarketTabMonth')
<script>
app.controller('Plan', function($scope, $http, $location, $sce) {
    $scope.form = new SaleEmployeePlan(@json($objects), {mode: 'edit', scope: $scope});
    $scope.isShow = 'edit';
    $scope.years = @json($years);
    $scope.s_provinces = @json($provinces);
    @include('plan.formJs');
    $scope.market_tab = function() {
        $scope.form.active_market_tab = 0;
        $scope.loading.search = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            url: "{{ route('plan_sale_employee.marketTab') }}",
            dataType: 'json',
            contentType: 'application/json',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    let dataArray = Object.values(response.data);
                    $scope.markets = dataArray.map(val => new SaleEmployeePlanMarketTab(
                        val));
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
            url: "{{ route('plan_sale_employee.marketTabMonth') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    let dataArray = Object.values(response.data);
                    $scope.markets = dataArray.map(val => new SaleEmployeeMonthPlanMarketTabMonth(val));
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

    $scope.onInputBlur = function (p, c) {
        let exist = p.customers.find(val=> (val.customer_fullname == c.customer_fullname && c.$$hashKey != val.$$hashKey));
        if (!exist) {
            return c.customer_fullname;
        }
        c.customer_fullname = '';
        return;
    }

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        $.ajax({
            type: 'PUT',
            url: "{{ route('plan_sale_employee.update', $objects['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            dataType: 'json',
            contentType: 'application/json',
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('plan_sale_employee.index') }}";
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
                }
            },
            error: function(err) {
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
