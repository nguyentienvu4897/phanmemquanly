@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Lập hợp đồng dịch vụ SC - BH
@endsection

@section('content')
<div ng-controller="WarrantyRepairInformationRequest">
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
app.controller('WarrantyRepairInformationRequest', function($scope, $http, $location, $sce) {
    $scope.data_loading = {};
    $scope.loading = false;
    $scope.show = false;
    $scope.reception = false;
    $scope.form = new WRInformation({}, {scope: $scope, mode: 'create'});
    $scope.departments = @json(\App\Model\Common\Department::getForSelect(true));

    @include('customercare.warranty_repair_contracts.formJS')

    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('wr_service_quotation_id')) {
        $scope.form.wr_service_quotation_id = urlParams.get('wr_service_quotation_id');
    }

    getParentInfo();

    function getParentInfo() {
        if ($scope.form.wr_service_quotation_id) {
            sendRequest({
                type: 'GET',
                url: "/admin/customer-care/warranty_repair_service_quotations/" + $scope.form.wr_service_quotation_id + "/getForServiceContract",
                success: function(response) {
                    if (response.success) {
                        $scope.form = new WRInformation(response.data, {scope: $scope, mode: 'create'});
                        $scope.form.customer_type_name = supplier_types.find(val => val.id == $scope.form.customer_type).name;
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                }
            }, $scope);
        }
    }

    $scope.submitData = function (status) {
        let data = $scope.form.submit_data;
        data.status = status;
        data.product_repairs = JSON.stringify(data.product_repairs);
        let formData = jsonToFormData(data);

        // Thêm tệp đính kèm vào FormData
        $scope.addition_attachments.forEach((val, index) => {
            formData.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $scope.loading = true;

        const url = "{{ route('WarrantyRepairContracts.store') }}";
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
