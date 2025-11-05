@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Chỉnh sửa phiếu yêu cầu đi kiểm tra sửa chữa - bảo hành
@endsection

@section('content')
<div ng-controller="WarrantyRepairRequest">
    @include('customercare.warranty_repair_requests.form')
</div>

@endsection

@section('script')
<script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
    var searchEmployeeType = 'Duyệt hợp đồng';
    var searchEmployeeLevel = 1;
    var role_by_company_current = true;
</script>
@include('partials.classes.sale.DeliveryPlace')
@include('partials.classes.sale.Customer')
@include('customercare.warranty_repair_requests.WrRequest');
<script>
angular.module("App").requires.push('ui.bootstrap');
app.controller('WarrantyRepairRequest', function($scope, $http, $location, $sce) {
    $scope.data_loading = {};
    $scope.loading = false;
    $scope.show = false;

    $scope.form = new WrRequest(@json($warranty_repair_request), {scope: $scope, mode: 'edit'});
    console.log($scope.form);
    $scope.departments = @json(\App\Model\Common\Department::getForSelect());

    @include('customercare.warranty_repair_requests.formJS')
    $scope.getListCustomerProducts(1);

    $scope.form.customer_type_name = supplier_types.find(val => val.id == $scope.form.customer_type).name;

    $scope.submitData = function (status) {
        let data = $scope.form.submit_data;
        const products = data.products.map(product => {
        const { device_errors, ...rest } = product;
        return rest;
        });
        data.products = products;
        data.status = status;
        data = jsonToFormData(data);
        $scope.loading = true;

        $scope.form.products.forEach(function (product, index) {
            if (product.file_name) data.append(`products[${index}][attachment]`, $('#wr_document' + index).get(0).files[0]);
        });

        const url = "{{ route('warrantyRepairRequest.update', $warranty_repair_request->id) }}";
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
                    window.location.href = "{{ route('warrantyRepairRequest.index') }}?type=all";
                    toastr.success('Chỉnh sửa phiếu yêu cầu đi kiểm tra sửa chữa - bảo hành');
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

    $scope.deleteFile = function (product, index) {
        console.log( $scope.form.products[index]);
        $scope.form.products[index]['attachment'] = null;
        $scope.$applyAsync();
    }


    @include('customercare.warranty_repair_requests.addProductCustomerJs')

})
</script>
@endsection
