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
    TẠO PHIẾU GIAO CHỈ TIÊU KINH DOANH THEO PHÒNG BAN
@endsection

@section('content')
<div ng-controller="Target">
    @include('target.company.form')
    @include('target.company.modal_company_edit')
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
    $scope.form = new BusinessTargetCompany(@json($objects), {mode: 'create', scope: $scope});
    $scope.years = @json($years);
    $scope.departmentGroup = @json($departmentGroup);
    $scope.areas = @json($areas);
    @include('target.company.formJs')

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
            if (!item['customer_name']) {
                $scope.error_modal['total_number'] = $scope.error_modal['total_number'] || {};
                $scope.error_modal['total_number'][index] = $scope.error_modal['total_number'][index] || {};
                $scope.error_modal['total_number'][index]['customer_name'] = 'Bắt buộc nhập';
                status = false;
            }
            if (!item['corporate_product_quantity_value'] && !item['corporate_service_quantity_value']) {
                if (!$scope.error_modal['total_number']) {
                    $scope.error_modal['total_number'] = $scope.error_modal['total_number'] || {};
                    $scope.error_modal['total_number'][index] = $scope.error_modal['total_number'][index] || {};
                }
                $scope.error_modal['total_number'][index]['corporate_service_quantity_value'] = 'Bắt buộc nhập hàng hóa hoặc dịch vụ';
                $scope.error_modal['total_number'][index]['corporate_product_quantity_value'] = 'Bắt buộc nhập hàng hóa hoặc dịch vụ';
                status = false;
            } else if (item['corporate_product_quantity_value'] && roundNumber(item['corporate_product_quantity_value']) <= 0) {
                if (!$scope.error_modal['total_number']) {
                    $scope.error_modal['total_number'] = $scope.error_modal['total_number'] || {};
                    $scope.error_modal['total_number'][index] = $scope.error_modal['total_number'][index] || {};
                }
                $scope.error_modal['total_number'][index]['corporate_product_quantity_value'] = 'Doanh số hàng hóa phải lớn hơn 0';
                status = false;
            } else if (item['corporate_service_quantity_value'] && roundNumber(item['corporate_service_quantity_value']) <= 0) {
                if (!$scope.error_modal['total_number']) {
                    $scope.error_modal['total_number'] = $scope.error_modal['total_number'] || {};
                    $scope.error_modal['total_number'][index] = $scope.error_modal['total_number'][index] || {};
                }
                $scope.error_modal['total_number'][index]['corporate_service_quantity_value'] = 'Doanh số dịch vụ phải lớn hơn 0';
                status = false;
            } 
        }
        return status;
    }
    $scope.save = function(detail) {
        let status = $scope.checkConditionSearch(detail.total_number);
        if (!status) {
            toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
            return;
        }
        // let total_corporate_product_quantity_value = detail.corporate_product_quantity_value ?? 0;
        // let total_corporate_service_quantity_value = detail.corporate_service_quantity_value ?? 0;
        let corporate_product_quantity_value = 0;
        let corporate_service_quantity_value = 0;
        // Khách hàng hãng
        // let corporate_product_customer_number = detail.corporate_product_customer_number ? roundNumber(detail.corporate_product_customer_number) : 0;
        // Khách hàng dịch vụ
        // let corporate_service_customer_number = detail.corporate_service_customer_number ? roundNumber(detail.corporate_service_customer_number) : 0;

         // Khách hàng hãng thực tế
         let real_corporate_product_customer_number = 0;
        // Khách hàng dịch vụ thực tế
        let  real_corporate_service_customer_number = 0;
        detail.total_number.forEach(function(value) {
            if (roundNumber(value.corporate_product_quantity_value) > 0) {
                real_corporate_product_customer_number += 1;
            }

            if (roundNumber(value.corporate_service_quantity_value) > 0) {
                real_corporate_service_customer_number += 1;
            }

            corporate_product_quantity_value += roundNumber(value.corporate_product_quantity_value);
            corporate_service_quantity_value += roundNumber(value.corporate_service_quantity_value);
        })

        detail.pd.corporate_product_customer_number = real_corporate_product_customer_number;
        detail.pd.corporate_service_customer_number = real_corporate_service_customer_number;
        detail.pd.corporate_product_quantity_value = corporate_product_quantity_value;
        detail.pd.corporate_service_quantity_value = corporate_service_quantity_value;
        // if (real_corporate_product_customer_number != corporate_product_customer_number) {
        //     toastr.warning('SL khách hàng hàng hóa chưa khớp!');
        //     return;
        // }

        // if (real_corporate_service_customer_number != corporate_service_customer_number) {
        //     toastr.warning('SL khách hàng hàng dịch vụ chưa khớp!');
        //     return;
        // }

        // if (roundNumber(total_corporate_product_quantity_value) != roundNumber(corporate_product_quantity_value)) {
        //     toastr.warning('Tổng cộng doanh số hàng hoá chưa khớp');
        //     return;
        // }

        // if (roundNumber(total_corporate_service_quantity_value) != roundNumber(corporate_service_quantity_value)) {
        //     toastr.warning('Tổng cộng doanh số dịch vụ chưa khớp');
        //     return;
        // }
        setTimeout(function() {
            $("#modal-detail").modal('hide');
            toastr.success("Lưu thông tin khách hàng thành công");
        }, 1000);
    }

    $scope.addDataCustomers = function(pd, province_id, corporate_product_customer_number, corporate_product_quantity_value, corporate_service_customer_number, corporate_service_quantity_value) {
        $scope.error_modal = {};
        $scope.loading.detail = false;
        if (pd.department_detail.length < 1) {
            let arr = [];
            arr.push({'changeInput' : false});
            pd.department_detail = arr;
        }

        $scope.detail = {'province_id': province_id, 'corporate_product_quantity_value' : roundNumber(corporate_product_quantity_value), 'corporate_service_quantity_value': roundNumber(corporate_service_quantity_value), 'total_number': pd.department_detail, 'corporate_product_customer_number' : roundNumber(corporate_product_customer_number), 'corporate_service_customer_number' :  roundNumber(corporate_service_customer_number), 'pd' : pd};
        $('#modal-detail').modal('show');
    }

    $scope.showDataCustomers = function(pd, province_id, corporate_product_customer_number, corporate_product_quantity_value, corporate_service_customer_number, corporate_service_quantity_value) {
        $scope.error_modal = {};
        $scope.loading.detail = false;
        let total_number = roundNumber(corporate_product_customer_number) + roundNumber(corporate_service_customer_number);

        $scope.detail = {'province_id': province_id, 'corporate_product_quantity_value' : roundNumber(corporate_product_quantity_value), 'corporate_service_quantity_value': roundNumber(corporate_service_quantity_value), 'total_number': pd.department_detail, 'corporate_product_customer_number' : roundNumber(corporate_product_customer_number), 'corporate_service_customer_number' :  roundNumber(corporate_service_customer_number), 'pd' : pd};
        $('#modal-detail-show').modal('show');
    }

    $scope.addCustomer  = function(pd) {
        pd._department_detail.push(new BusinessTargetDepartmentDetail({}, pd));
    }

    $scope.onInputBlur = function (pd) {
        pd.department_detail = [];
        return;
    }

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        $.ajax({
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            url: "{{ route('target_business_company.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('target_business_company.index') }}";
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

    $scope.cancel = function(obj) {
        swal({
            title: "Dữ liệu khách hàng sẽ bị xóa nếu bạn nhấn xác nhận. Nếu muốn giữ lại hãy nhấn lưu!",
            text: "Bạn có chắc chắn muốn xóa?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true,
            allowOutsideClick: true
        }, function(isConfirm) {
            if (isConfirm) {
                for (var index in  $scope.detail.total_number) {
                    $scope.detail.total_number[index].parent.department_detail = [];
                    break;
                }
                $scope.detail.pd.department_detail = [];
                $scope.detail.pd.corporate_product_customer_number = '';
                $scope.detail.pd.corporate_product_quantity_value = '';
                $scope.detail.pd.corporate_service_customer_number = '';
                $scope.detail.pd.corporate_service_quantity_value = '';
                toastr.warning("Dữ liệu khách hàng lưu tạm đã xoá");
                $('#modal-detail').modal('hide');
                $scope.$applyAsync();
            }
        })
        // for (var index in  $scope.detail.total_number) {
        //     $scope.detail.total_number[index].parent.department_detail = [];
        //     break;
        // }
        // toastr.warning("Dữ liệu khách hàng lưu tạm đã bị xoá");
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
