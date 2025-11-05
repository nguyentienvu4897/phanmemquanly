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
    CHI TIẾT PHIẾU GIAO CHỈ TIÊU KINH DOANH THEO NHÂN VIÊN
@endsection

@section('content')
<div ng-controller="Target">
    @include('target.department.form_show')
    @include('target.department.modal_company_show')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('partials.classes.target.department.BusinessTargetForDepartment')
@include('partials.classes.target.department.BusinessTargetForProvince')
@include('partials.classes.target.department.BusinessTargetForEmployee')
@include('partials.classes.target.department.BusinessTargetForCustomers')
@include('partials.classes.target.department.BusinessTargetForDepartmentTab')
@include('partials.classes.target.department.BusinessTargetForProvinceTab')
@include('partials.classes.target.department.BusinessTargetForEmployeeTab')
<script>
app.controller('Target', function($scope, $http, $location, $sce) {
    $scope.form = new BusinessTargetForDepartment(@json($objects), {mode: 'edit', scope: $scope});
    $scope.years = @json($years);
    $scope.isShow = 'show';
    $scope.departments = @json($departments);
    $scope.s_provinces = @json($provinces);
    $scope.created_by = @json($created_by);
    $scope.created_time = @json($created_time);
    @include('target.department.formJs')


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

    $scope.checkConditionSearch = (data) => {
        $scope.error_modal = {};
        let status = true;
        let search_requires = ['customer_code', 'corporate_product_quantity_value', 'corporate_service_quantity_value'];
        for (var index in data) {
            let item = data[index];
            search_requires.forEach(function(value) {
                if (!item[value]) {
                    $scope.error_modal['total_number'] = $scope.error_modal['total_number'] || {};
                    $scope.error_modal['total_number'][index] = $scope.error_modal['total_number'][index] || {};
                    $scope.error_modal['total_number'][index][value] = 'Bắt buộc nhập';
                    status = false;
                }
            })
        }
        return status;
    }

    $scope.save = function(detail) {
        let status = $scope.checkConditionSearch(detail.total_number);
        if (!status) {
            toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
            return;
        }
        let total_corporate_product_quantity_value = detail.corporate_product_quantity_value;
        let total_corporate_service_quantity_value = detail.corporate_service_quantity_value;
        let corporate_product_quantity_value = 0;
        let corporate_service_quantity_value = 0;
        detail.total_number.forEach(function(value) {
            corporate_product_quantity_value += roundNumber(value.corporate_product_quantity_value);
            corporate_service_quantity_value += roundNumber(value.corporate_service_quantity_value);
        })

        if (roundNumber(total_corporate_product_quantity_value) != roundNumber(corporate_product_quantity_value)) {
            toastr.warning('Tổng cộng doanh số hàng hoá chưa khớp');
            return;
        }

        if (roundNumber(total_corporate_service_quantity_value) != roundNumber(corporate_service_quantity_value)) {
            toastr.warning('Tổng cộng doanh số dịch vụ chưa khớp');
            return;
        }
        setTimeout(function() {
            $("#modal-detail").modal('hide');
        }, 1000);
    }

    $scope.addDataCustomers = function(e, province_id, corporate_product_customer_number, corporate_product_quantity_value, corporate_service_customer_number, corporate_service_quantity_value) {
        $scope.error_modal = {};
        $scope.loading.detail = false;
        let total_number = roundNumber(corporate_product_customer_number) + roundNumber(corporate_service_customer_number);

        if (e.customers.length < 1) {
            let arr = [];
            arr.push({'changeInput' : false});
            e.customers = arr;
        }

        $scope.detail = {'province_id': province_id, 'corporate_product_quantity_value' : roundNumber(corporate_product_quantity_value), 'corporate_service_quantity_value': roundNumber(corporate_service_quantity_value), 'total_number': e.customers, 'corporate_product_customer_number' : roundNumber(corporate_product_customer_number), 'corporate_service_customer_number' :  roundNumber(corporate_service_customer_number), 'e' : e};
        $('#modal-detail-show').modal('show');
    }

    $scope.onInputBlur = function (p, c) {
        let exist = p.employee.find(val=> (val.fullname == c.fullname && c.$$hashKey != val.$$hashKey));
        if (!exist) {
            return c.fullname;
        }
        c.fullname = '';
        return;
    }

    $scope.onInputBlurCus = function (e) {
        e.customers = [];
        return;
    }

    $scope.submit = function(status) {
        let data = {
            note: $scope.form.note,
            status: status
        };
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            url: "{{ route('target_business_department.approve', $objects->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('target_business_department.forApprover') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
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

    $scope.cancel = function(obj) {
        for (var index in  $scope.detail.total_number) {
            $scope.detail.total_number[index].parent.department_detail = [];
            break;
        }
    }

    $scope.general_targets = function() {
        $scope.loading.search = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            url: "{{ route('target_business_department.generalTarget') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    $scope.general_target = new BusinessTargetForDepartmentTab(response.data);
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
})
</script>
@endsection
