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
    CHI TIẾT PHIẾU GIAO CHỈ TIÊU KINH DOANH THEO PHÒNG BAN
@endsection

@section('content')
<div ng-controller="Target">
    @include('target.company.form_show')
    @include('target.company.modal_company_show')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('partials.classes.target.company.BusinessTargetCompany')
@include('partials.classes.target.company.BusinessTargetDepartmentGroup')
@include('partials.classes.target.company.BusinessTargetProvince')
@include('partials.classes.target.company.BusinessTargetDepartment')
@include('partials.classes.target.company.BusinessTargetDepartmentDetail')
@include('partials.classes.target.company.BusinessTargetDepartmentGroupDepartment')
@include('partials.classes.target.company.BusinessTargetCompanyTab')
@include('partials.classes.target.company.BusinessTargetDepartmentGroupTab')
@include('partials.classes.target.company.BusinessTargetProvinceTab')
@include('partials.classes.target.company.BusinessTargetDepartmentTab')
<script>
app.controller('Target', function($scope, $http, $location, $sce) {
    $scope.form = new BusinessTargetCompany(@json($objects), {mode: 'edit', scope: $scope});
    $scope.years = @json($years);
    $scope.departmentGroup = @json($departmentGroup);
    $scope.areas = @json($areas);
    $scope.isShow = 'show';
    @include('target.company.formJs')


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

    $scope.addDataCustomers = function(pd, province_id, corporate_product_customer_number, corporate_product_quantity_value, corporate_service_customer_number, corporate_service_quantity_value) {
        $scope.error_modal = {};
        $scope.loading.detail = false;

        if (pd.department_detail.length < 1) {
            let arr = [];
            // for (let index = 0; index < total_number; index++) {
            //     arr.push({});
            // }
            arr.push({'changeInput' : false});
            pd.department_detail = arr;
        }

        $scope.detail = {'province_id': province_id, 'corporate_product_quantity_value' : roundNumber(corporate_product_quantity_value), 'corporate_service_quantity_value': roundNumber(corporate_service_quantity_value), 'total_number': pd.department_detail, 'corporate_product_customer_number' : roundNumber(corporate_product_customer_number), 'corporate_service_customer_number' :  roundNumber(corporate_service_customer_number), 'pd' : pd};
        $('#modal-detail-show').modal('show');
    }

    $scope.onInputBlur = function (pd) {
        pd.department_detail = [];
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
            url: "{{ route('target_business_company.approve', $objects->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('target_business_company.forApprover') }}";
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
            url: "{{ route('target_business_company.generalTarget') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    $scope.general_target = new BusinessTargetCompanyTab(response.data);
                    $scope.summary = response.summary;
                    console.log($scope.summary);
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
