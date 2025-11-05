@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Yêu cầu lắp đặt bàn giao {{ $object->code }}
@endsection

@section('content')
<div ng-controller="WarrantyRepairHandleRequest">
    @include('customercare.assembly_requests.form')
    <div ng-if="loadingAll" ng-cloak>
        @include('partials.loading')
    </div>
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
@include('partials.classes.sale.DeliveryPlace')
@include('partials.classes.sale.Customer')
@include('customercare.assembly_requests.AssemblyRequestDetail')
@include('customercare.assembly_requests.AssemblyRequest')
<script>
app.controller('WarrantyRepairHandleRequest', function($scope, $http, $location, $sce) {
    $scope.loading = false;
    $scope.show = false;
    $scope.mode = true;
    $scope.form = new AssemblyRequest(@json($object), {scope: $scope, mode: 'edit'});

    @include('customercare.assembly_requests.formJS')

    $scope.submitData = function (status) {
        let data = $scope.form.submit_data;
        data.status = status
        data = jsonToFormData(data);

        $scope.loading = true;

        const url = "{{ route('assemblyRequest.update', $object->id) }}";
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
                    window.location.href = "{{ route('assemblyRequest.index') }}?type=all";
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
