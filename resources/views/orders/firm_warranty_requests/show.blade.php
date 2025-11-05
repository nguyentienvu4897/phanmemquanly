@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Chi tiết yêu cầu hãng bảo hành {{$object->code}}
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.firm_warranty_requests.form_show')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert2.min.js') }}"></script>

@include('orders.firm_warranty_requests.partials.FirmWarrantyRequestProductCost')
@include('orders.firm_warranty_requests.partials.FirmWarrantyRequestProductItem')
@include('orders.firm_warranty_requests.partials.FirmWarrantyRequestProduct')
@include('orders.firm_warranty_requests.partials.FirmWarrantyRequest')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.toggle = true;
    $scope.form = new FirmWarrantyRequest(@json($data), {mode: 'show', scope: $scope})
    $scope.show = true;
    @include('orders.firm_warranty_requests.formJs')

    $scope.unApprove = function(status) {
        $scope.loading.submit = true;
        let data = {};
        data.status = status;
        data.approver_comment = $scope.form.submit_data.approver_comment;

        $.ajax({
            type: 'POST',
            url: "{{ route('firmWarrantyRequest.unApprove', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('firmWarrantyRequest.index') }}?type=for-approved";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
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

    $scope.getDeputy()

})
</script>
@endsection
