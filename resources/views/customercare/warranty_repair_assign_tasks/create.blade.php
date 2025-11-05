@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu giao việc
@endsection

@section('content')
<div ng-controller="WarrantyRepairInformationRequest">
    @include('customercare.warranty_repair_assign_tasks.form')
    @include('partials.classes.customercare.OpenMapModal')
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

@include('customercare.warranty_repair_assign_tasks.WrAssignTask')
<script>
app.controller('WarrantyRepairInformationRequest', function($scope, $http, $location, $sce) {
    $scope.data_loading = {};
    $scope.loading = false;
    $scope.show = false;
    $scope.form = new WrAssignTask({}, {scope: $scope, mode: 'create'});
    console.log($scope.form);

    @include('customercare.warranty_repair_assign_tasks.formJS')

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('assembly_request_id')) {
        $scope.assembly_request_id = urlParams.get('assembly_request_id')
    } else if (urlParams.get('wr_service_contract_id')) {
        $scope.wr_service_contract_id = urlParams.get('wr_service_contract_id')
    }  else if (urlParams.get('assign_other_request_id')) {
        $scope.assign_other_request_id = urlParams.get('assign_other_request_id')
    }

    getParentInfo();

    function getParentInfo() {
        if ($scope.assembly_request_id) {
            if (!$scope.assembly_request_id) return;
            sendRequest({
                type: 'GET',
                url: "/admin/customer-care/assembly_requests/" + $scope.assembly_request_id + "/getDataAssignTask",
                success: function(response) {
                    if (response.success) {
                        $scope.form = new WrAssignTask(response.data, {mode: 'create', scope: $scope});
                        console.log($scope.form);
                        toastr.success('Lấy dữ liệu thành công');
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, $scope);
        } else if ($scope.assign_other_request_id) {
            if (!$scope.assign_other_request_id) return;
            sendRequest({
                type: 'GET',
                url: "/admin/customer-care/assign_other_requests/" + $scope.assign_other_request_id + "/getDataAssignTask",
                success: function(response) {
                    if (response.success) {
                        $scope.form = new WrAssignTask(response.data, {mode: 'create', scope: $scope});
                        toastr.success('Lấy dữ liệu thành công');
                    } else {
                        toastr.warning(response.message);

                    }
                }
            }, $scope);
        } else if ($scope.wr_service_contract_id) {
            if (!$scope.wr_service_contract_id) return;
            sendRequest({
                type: 'GET',
                url: "/admin/customer-care/warranty_repair_contracts/" + $scope.wr_service_contract_id + "/getDataAssignTask",
                success: function(response) {
                    if (response.success) {
                        $scope.form = new WrAssignTask(response.data, {mode: 'create', scope: $scope});
                        toastr.success('Lấy dữ liệu thành công');
                    } else {
                        toastr.warning(response.message);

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

        const url = "{{ route('WrAssignTasks.store') }}";
        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            sync: true,
            success: function(response) {
                if (response.success) {
                    window.location.href = "{{ route('WrAssignTasks.index') }}?type=all";
                    toastr.success('Tạo phiếu giao việc thành công!');
                } else {
                    $scope.errors = response.errors;
                    $scope.hasErr = true;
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
