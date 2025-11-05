@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Chỉnh sửa hợp đồng dịch vụ SC - BH {{ $object->code }}
@endsection

@section('content')
<div ng-controller="WarrantyRepairHandleRequest">
    @include('customercare.warranty_repair_contracts.form')
</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('customercare.warranty_repair_information_requests.WRInformation')
<script>
app.controller('WarrantyRepairHandleRequest', function($scope, $http, $location, $sce) {
    $scope.data_loading = {};
    $scope.loading = false;
    $scope.show = false;
    $scope.edit = true;
    $scope.reception = false;
    $scope.form = new WRInformation(@json($object), {scope: $scope, mode: 'edit'});
    $scope.departments = @json(\App\Model\Common\Department::getForSelect(true));

    $scope.form.customer_type_name = supplier_types.find(val => val.id == $scope.form.customer_type).name;

    @include('customercare.warranty_repair_contracts.formJS')
    console.log($scope.form);

    $scope.submitData = function (status) {
        let data = $scope.form.submit_data;
        data.status = status;
        data.product_repairs = JSON.stringify(data.product_repairs);
        let formData = jsonToFormData(data);
        $scope.loading = true;

        // Thêm tệp đính kèm vào FormData
        $scope.addition_attachments.forEach((val, index) => {
            formData.append('attachments[]', $('#document' + index).get(0).files[0]);
        });

        const url = "{{ route('WarrantyRepairContracts.update', $object->id) }}";
        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    window.location.href = "{{ route('WarrantyRepairContracts.index') }}?type=all";
                    toastr.success('Chỉnh sửa hợp đồng thành công!');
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
                    url: "{{ route('WarrantyRepairContracts.deleteFile', $object->id) }}",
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
})
</script>
@endsection
