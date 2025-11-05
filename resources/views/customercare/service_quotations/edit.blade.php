@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Chỉnh sửa báo giá dịch vụ SC - BH {{ $object->wr_service_quotation_code }}
@endsection

@section('content')
<div ng-controller="WarrantyRepairHandleRequest">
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
app.controller('WarrantyRepairHandleRequest', function($scope, $http, $location, $sce, Data) {
    $scope.data_loading = {};
    $scope.loading = false;
    $scope.show = false;
    $scope.mode = true;
    {{--$scope.isShow = "{!! $isShow !!}";--}}
    $scope.form = new WRInformation(@json($object), {scope: $scope, mode: 'edit'});
    $scope.isCreate = "{{ $isCreate }}";
    $scope.form2 = {};
    $scope.errors2 = null;
    $scope.form3 = {};
    $scope.errors3 = null;
    $scope.selectedProduct = null;
    $scope.selectedProductEquivalent = null;
    $scope.suppliers = @json($suppliers);
    $scope.statusOptions = [
        {title: 'Còn tốt', value: 1},
        {title: 'Cần sửa chữa', value: 2},
        {title: 'Cần đại tu', value: 3},
    ];

    $scope.form.customer_type_name = supplier_types.find(val => val.id == $scope.form.customer_type).name;

    @include('customercare.service_quotations.formJS')

    $scope.getListCustomerProducts();

    $scope.submitData = function (status) {
        let data = $scope.form.submit_data;
        data.status = status;
        data.warranty_repair_information_request_id = $scope.form.id;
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
            const url = "{{ route('WarrantyRepairServiceQuotations.update', $object['wr_service_quotation_id']) }}";
            $.ajax({
                type: 'POST',
                url: url,
                // dataType: 'json',
                // contentType: 'application/json',
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: formData,
                success: function(response) {
                    if (response.success) {
                        window.location.href = "{{ route('WarrantyRepairServiceQuotations.index') }}?permission=all";
                        toastr.success('Cập nhật báo giá thành công');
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

    $scope.deleteFile = function(file) {
        swal({
            title: "Xác nhận!",
            text: `Bạn chắc chắn muốn xóa file này?`,
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                sendRequest({
                    type: 'POST',
                    url: "{{ route('WarrantyRepairServiceQuotations.deleteFile', $object['id']) }}",
                    data: {
                        file: file
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $scope.form.attachments = response.data.attachments;
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            }
        })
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
                    $scope.form = new WRInformation(response.data, {scope: $scope, mode: 'edit'});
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
                $scope.isShow = true;
                $scope.isCreate = true;
                $scope.getListCustomerProducts();
                $scope.$applyAsync();
            }
        });
    }

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('copy')) {
        let copy_id = urlParams.get('copy');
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
