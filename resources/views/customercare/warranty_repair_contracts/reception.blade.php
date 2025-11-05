@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Chỉnh sửa phòng tiếp nhận hợp đồng dịch vụ SC - BH {{ $object->code }}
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
    $scope.reception = true;
    $scope.form = new WRInformation(@json($object), {scope: $scope, mode: 'show'});
    $scope.departments = @json(\App\Model\Common\Department::getForSelect(true));

    @include('customercare.warranty_repair_contracts.formJS')

    $scope.submitData = function (status) {
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.loading = true;

        // $scope.form.products.forEach((val, index) => {
        //     if (val._file_name) data.append(`products[${index}][attachment]`, $('#product_document' + index).get(0).files[0]);
        // });

        const url = "{{ route('WarrantyRepairContracts.reception', $object->id) }}";
        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    window.location.href = "{{ route('WarrantyRepairContracts.index') }}";
                    toastr.success('Chuyển phòng tiếp nhận hợp đồng thành công!');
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
})
</script>
@endsection
