@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu yêu cầu giao việc khác {{ $object->code }}
@endsection

@section('content')
<div ng-controller="WarrantyRepairRequest">
    @include('customercare.assign_other_requests.form')
</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.sale.DeliveryPlace')
@include('partials.classes.sale.Customer')
@include('customercare.assign_other_requests.AssignOtherRequestDetail')
@include('customercare.assign_other_requests.AssignOtherRequest')
<script>
app.controller('WarrantyRepairRequest', function($scope, $http, $location, $sce) {
    $scope.form = new AssignOtherRequest(@json($object), {scope: $scope, mode: 'show'});
    $scope.show = true;
    @include('customercare.assign_other_requests.formJS')


    $scope.reject = function () {

        $scope.loading = true;

        const url = "{{ route('assignOtherRequest.reject', $object->id) }}";
        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.form.comment
            },
            success: function(response) {
                if (response.success) {
                    window.location.href = "{{ route('assignOtherRequest.index') }}?type=all";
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
