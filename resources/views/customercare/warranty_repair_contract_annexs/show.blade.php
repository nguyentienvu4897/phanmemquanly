@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phụ lục giảm hợp đồng dịch vụ SC - BH {{ $object->code }}
@endsection

@section('content')
<div ng-controller="WarrantyRepairRequest">
    @include('customercare.warranty_repair_contract_annexs.form')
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
@include('customercare.warranty_repair_contract_annexs.partials.WRInformationAnnex')
<script>
app.controller('WarrantyRepairRequest', function($scope, $http, $location, $sce) {
    $scope.data_loading = {};
    $scope.show = true;
    $scope.reception = false;
    $scope.form = new WRInformationAnnex(@json($object), {scope: $scope, mode: 'show'});
    $scope.departments = @json(\App\Model\Common\Department::getForSelect(true));

    $scope.form.customer_type_name = supplier_types.find(val => val.id == $scope.form.customer_type).name;

    @include('customercare.warranty_repair_contract_annexs.formJS')

    $scope.reject = function () {
        let data = {
            comment: $scope.form.comment
        };
        data.status = status;
        console.log(data);
        $scope.loading = true;

        const url = "{{ route('WarrantyRepairContractAnnex.reject', ['id' => $object->id]) }}";
        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    window.location.href = "{{ route('WarrantyRepairContractAnnex.index') }}?type=all";
                    toastr.success('Thao tác thành công!');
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

    $scope.approve = function () {
        let data = {
            comment: $scope.form.comment
        };
        data.status = status;
        $scope.loading = true;

        const url = "{{ route('WarrantyRepairContractAnnex.approve', ['id' => $object->id]) }}";
        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    window.location.href = "{{ route('WarrantyRepairContractAnnex.index') }}";
                    toastr.success('Thao tác thành công!');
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
