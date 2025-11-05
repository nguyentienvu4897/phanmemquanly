@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    .select2-dropdown {
        z-index: 99999;
    }
</style>
@endsection

@section('title')
Báo giá dịch vụ SC - BH
@endsection

@section('content')
<div ng-controller="WarrantyRepairInformationRequest">
    @include('customercare.service_quotations.form')
    <div ng-if="loadingAll" ng-cloak>
        @include('partials.loading')
    </div>
</div>

@endsection

@section('script')
<script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script type="text/javascript"
            src="//gyrocode.github.io/jquery-datatables-checkboxes/1.2.12/js/dataTables.checkboxes.min.js"></script>
<script>
    @include('partials.modals.js.createDataFormJs')
</script>
@include('customercare.warranty_repair_information_requests.WRInformation')

<script>
angular.module("App").requires.push('ui.bootstrap');
app.controller('WarrantyRepairInformationRequest', function($scope, $http, $location, $sce, Data) {
    $scope.data_loading = {};
    $scope.loading = false;
    $scope.show = false;
    $scope.form = new WRInformation(@json($object ?? null) || {}, {scope: $scope, mode: 'create'});
    $scope.isCreate = "{{ $isCreate }}";
    $scope.isShow = $scope.isCreate == '1' ? true : false;
    $scope.form2 = {};
    $scope.errors2 = null;
    $scope.form3 = {};
    $scope.errors3 = null;
    $scope.selectedProduct = null;
    $scope.selectedProductEquivalent = null;
    $scope.suppliers = @json($suppliers);
    $scope.mode = false;
    $scope.statusOptions = [
        {title: 'Còn tốt', value: 1},
        {title: 'Cần sửa chữa', value: 2},
        {title: 'Cần đại tu', value: 3},
    ];

    $scope.check = false;
    $scope.form.product_repairs.forEach(val => {
        if(! val.serial) {
            $scope.check = true;
            return;
        }
    })

    $scope.check_ = false;
    $scope.form.extend_products.forEach(val => {
        if(! val.serial) {
            $scope.check_ = true;
            return;
        }
    })

    if ($scope.form.customer_type) {
        $scope.form.customer_type_name = supplier_types.find(val => val.id == $scope.form.customer_type).name;
    }

    @include('customercare.service_quotations.formJS')

    $scope.submitData = function (status) {
        let data = $scope.form.submit_data;
        data.status = status;
        data.warranty_repair_information_request_id = $scope.form.id;
        data.isCreate = "{{ $isCreate }}";
        $scope.loading = true;
        let formData = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            formData.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        if (!$scope.checkValidateObject(data)) {
            $scope.loading = false;
            toastr.warning('Chưa có dữ liệu phù hợp!');
        } else if (!$scope.checkValidateSerialProducts(data)) {
            $scope.loading = false;
            toastr.warning('Số lượng serial nhập vượt quá số lượng cho phép!');
        } else {
            const url = "{{ route('WarrantyRepairServiceQuotations.store') }}";
            $.ajax({
                type: 'POST',
                // dataType: 'json',
                // contentType: 'application/json',
                processData: false,
                contentType: false,
                url: url,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: formData,
                success: function(response) {
                    if (response.success) {
                        window.location.href = "{{ route('WarrantyRepairServiceQuotations.index') }}?permission=all";
                        toastr.success('Tạo báo giá thành công');
                    } else {
                        $scope.errors = response.errors;
                        $scope.hasErr = true;
                        toastr.warning(response.message);
                    }
                },
                error: function(err) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading = false;
                    $scope.$applyAsync();
                }
            });
        }
    }

    $scope.wrInformationCode = new BaseSearchModal({
        title: "Danh sách phiếu cung cấp thông tin làm báo giá",
        ajax: {
            url: "{!! route('warrantyRepairInformationRequest.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.permission = 'waiting_create_quotation';
                d.status = 2;
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Mã phiếu"},
            {data: 'customer_name', orderable: false, title: 'Khách hàng'},
            {data: 'requester', orderable: false, title: 'Người yêu cầu'},
            {data: 'request_received_time', orderable: false, title: 'Ngày nhận yêu cầu'},
            {data: 'created_by', title: 'Người lập phiếu'},
            {data: 'created_at', title: 'Ngày lập phiếu'},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
        ]
    }, function(obj) {
        $scope.mode = true;
        $scope.addCopyInfo(obj.id);
    })


    $scope.addCopyInfo = (copy_id) => {
        $.ajax({
            type: 'GET',
            url: "{{ route('WarrantyRepairServiceQuotations.getDataCopy') }}" + '?copy_id=' + copy_id,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            success: function(response) {
                if (response.success) {
                    $scope.form = new WRInformation(response.data, {scope: $scope, mode: 'create'});
                    if ($scope.form.customer_type) {
                        $scope.form.customer_type_name = supplier_types.find(val => val.id == $scope.form.customer_type).name;
                        $scope.form.customer_id = response.data.customer.id;
                        $scope.form.customer_name = response.data.customer.fullname
                        $scope.form.customer_mobile = response.data.customer.mobile;
                        $scope.form.customer_code = response.data.customer.code;
                    }
                    toastr.success('Lấy dữ liệu thành công!');
                } else {
                    $scope.errors = response.errors;
                    $scope.hasErr = true;
                    toastr.warning(response.message);
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading = false;
                $scope.getListCustomerProducts();
                // $scope.isShow = true;
                // $scope.isCreate = true;
                $scope.$applyAsync();

            }
        });
    }

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('copy')) {
        let copy_id = urlParams.get('copy');
        $scope.mode = true;
        $scope.addCopyInfo(copy_id);
    }

    $scope.addServiceProduct = function (product) {
        $scope.selectedProduct = product;
        $scope.form2.product_id = product.id;
        $scope.form3.product_id = product.id;
        $('#searchServiceProduct').modal('hide')
    }

    $scope.addProductEquiValent = function (product) {
        $scope.selectedProductEquivalent = product;
        $scope.form3.product_id = product.id;
        $('#searchProductEquivalent').modal('hide')
    }

    $scope.submitOldEquipment = function () {
        $scope.loadingAll = true;
        let url;
        url = "/admin/customers/" + $scope.form.customer_id + "/add-old-equipment-customer";
        let data = $scope.form2;
        data.type_service = 1;
        data.customer_id = $scope.form.customer_id;
        data.customer_service = $scope.form.customer_service;
        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    $('#oldEquipment').modal('hide')
                    $scope.getListCustomerProducts(1);
                } else {
                    $scope.errors2 = response.errors;
                    toastr.warning('Thất bại, vui lòng kiểm tra lại các thông tin.');
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loadingAll = false;

                $scope.$applyAsync();
                $('#searchServiceProduct').modal('hide')
            }
        });
    }

    $scope.submitExternalEquipment = function () {
        $scope.loadingAll = true;
        let url;
        url = "/admin/customers/" + $scope.form.customer_id + "/add-external-equipment-customer";
        let data = $scope.form3;
        data.type_service = 1;
        data.customer_id = $scope.form.customer_id;
        data.customer_service = $scope.form.customer_service;
        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: $scope.form3,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    $('#oldEquipment').modal('hide');
                    $scope.getListCustomerProducts(1);
                } else {
                    $scope.errors3 = response.errors;
                    toastr.warning('Thất bại, vui lòng kiểm tra lại các thông tin.');
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loadingAll = false;
                $scope.$applyAsync();
                $('#searchServiceProduct').modal('hide')
            }
        });
    }
    @include('partials.modals.js.createQuotationDeviceError')
})
</script>
@include('partials.classes.customercare.CreateDeviceErrorModal')
@endsection
