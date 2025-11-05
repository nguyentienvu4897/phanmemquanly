@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
<style>
    #search-product-table tr {
        cursor: pointer;
    }
    #search-product-table_wrapper .row:first-child {
        display: none;
    }
</style>
@endsection

@section('title')
Chi tiết phiếu điều chuyển hàng nhập thẳng {{$object->code}}
@endsection

@section('content')
<div ng-controller="ProductImportDirect">
    @include('warehouse.product_import_direct_transfer_requests.form')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
<script type="text/javascript"
            src="//gyrocode.github.io/jquery-datatables-checkboxes/1.2.12/js/dataTables.checkboxes.min.js"></script>
@include('partials.classes.warehouse.ProductImportDirectTransferProduct')
@include('partials.classes.warehouse.ProductImportDirectTransfer')
<script>
app.controller('ProductImportDirect', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.show = true;
    $scope.form = new ProductImportDirectTransfer(@json($data), {mode: 'show', scope: $scope});

    @include('warehouse.product_import_direct_transfer_requests.formJs')

    $scope.approve = function (status) {
        $scope.loading = true;
        const url = "{{ route('productImportDirectTransfers.approve', ['id' => $object->id] )}}";
        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                approver_comment: $scope.form.approver_comment,
                status: status
            },
            success: function(response) {
                if (response.success) {
                    window.location.href = "{{ route('productImportDirectTransfers.index') }}?type=waiting_approve";
                    toastr.success('Thao tác thành công!');
                } else {
                    $scope.errors = response.errors;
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
