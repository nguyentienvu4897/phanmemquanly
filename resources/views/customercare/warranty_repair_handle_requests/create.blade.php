@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Tạo phiếu xử lý yêu cầu đi kiểm tra SC - BH
@endsection

@section('content')
<div ng-controller="WarrantyRepairHandleRequest">
    @include('customercare.warranty_repair_handle_requests.form')
</div>
@endsection


@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
    @include('partials.modals.js.createDataFormJs')
</script>
<script>
app.controller('WarrantyRepairHandleRequest', function($scope, Data) {
    $scope.data_loading = {};
    $scope.loading = false;
    $scope.show = false;
    $scope.form = @json($wr_request);

    console.log($scope.form);

    @include('partials.modals.js.searchProductJs')
    @include('customercare.warranty_repair_handle_requests.formJS')

    $scope.submitData = function (status) {
        let data = $scope.getSubmitData(status);

        data = jsonToFormData(data);
        $scope.loading = true;

        $scope.form.products.forEach((val, index) => {
            if (val.file_name) data.append(`products[${index}][attachment]`, $('#wr_document' + index).get(0).files[0]);
        });
        const url = "{{ route('warrantyRepairHandleRequest.store') }}";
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
                    window.location.href = "{{ route('warrantyRepairHandleRequest.index') }}?type=all";
                    toastr.success('Tạo mới phiếu xử lý yêu cầu thành công');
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

    $scope.deleteFile = function (product, index) {
        $scope.form.products[index]['attachment'] = null;
        $scope.$applyAsync();
    }

    @include('partials.modals.js.createDeviceError')
})
</script>
@include('partials.classes.customercare.CreateDeviceErrorModal')
@endsection
