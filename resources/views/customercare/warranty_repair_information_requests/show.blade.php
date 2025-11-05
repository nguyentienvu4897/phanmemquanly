@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu cung cấp thông tin làm báo giá {{ $object->code }}
@endsection

@section('content')
<div ng-controller="WarrantyRepairRequest">
    @include('customercare.warranty_repair_information_requests.form')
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
app.controller('WarrantyRepairRequest', function($scope, $http, $location, $sce) {
    $scope.data_loading = {};
    $scope.loading = false;
    $scope.show = true;
    $scope.form = new WRInformation(@json($object), {scope: $scope, mode: 'show'});

    $scope.form.customer_type_name = supplier_types.find(val => val.id == $scope.form.customer_type).name;

    @include('customercare.warranty_repair_information_requests.formJS')
    $scope.unApprove = function() {
        let data = {};
        data.status = 9;
        data.approve_comment = $scope.form.submit_data.approve_comment;
        $scope.loading = true;

        const url = "{{ route('warrantyRepairInformationRequest.unApprove', $object->id) }}";
        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    window.location.href = "{{ route('warrantyRepairInformationRequest.index') }}?permission=waiting_create_quotation";
                    toastr.success('Thao tác thành công!');
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    $scope.loading = false;
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading = false;
            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }
})
</script>
@endsection
