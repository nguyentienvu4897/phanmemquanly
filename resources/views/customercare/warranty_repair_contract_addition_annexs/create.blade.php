@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Lập phụ lục bổ sung hợp đồng dịch vụ SC - BH
@endsection

@section('content')
<div ng-controller="WarrantyRepairInformationRequest">
    @include('customercare.warranty_repair_contract_addition_annexs.form')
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
app.controller('WarrantyRepairInformationRequest', function($scope, $http, $location, $sce) {
    $scope.data_loading = {};
    $scope.loading = false;
    $scope.show = false;
    $scope.reception = false;
    $scope.form = new WRInformation({}, {scope: $scope, mode: 'create'});
    $scope.departments = @json(\App\Model\Common\Department::getForSelect(true));


    @include('customercare.warranty_repair_contract_addition_annexs.formJS')

    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('wr_service_contract_id')) {
        $scope.form.wr_service_contract_id = urlParams.get('wr_service_contract_id');
    }

    getParentInfo();

    function getParentInfo() {
        if ($scope.form.wr_service_contract_id) {
            sendRequest({
                type: 'GET',
                url: "/admin/customer-care/warranty_repair_contracts/" + $scope.form.wr_service_contract_id + "/getForAdditionAnnex",
                success: function(response) {
                    if (response.success) {
                        $scope.form = new WRInformation(response.data, {scope: $scope, mode: 'create'});
                        $scope.form.code =  $scope.form.code + '-PL';
                        $scope.form.customer_type_name = supplier_types.find(val => val.id == $scope.form.customer_type).name;
                        triggerSelect2();
                    }
                }
            }, $scope);
        }
    }

    $scope.submitData = function (status) {
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.loading = true;

        const url = "{{ route('WarrantyRepairContractAdditionAnnex.store') }}";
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
                    window.location.href = "{{ route('WarrantyRepairContractAdditionAnnex.index') }}?type=all";
                    toastr.success('Tạo hợp đồng thành công!');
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
