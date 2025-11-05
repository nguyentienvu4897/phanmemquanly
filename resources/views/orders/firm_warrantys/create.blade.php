@extends('layouts.app')

@section('css')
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
Tạo thư yêu cầu hãng bảo hành
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.firm_warrantys.form')
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('orders.firm_warrantys.partials.FirmWarrantyProductCost')
@include('orders.firm_warrantys.partials.FirmWarrantyProductItem')
@include('orders.firm_warrantys.partials.FirmWarrantyProduct')
@include('orders.firm_warrantys.partials.FirmWarranty')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.isDisabled = false;
    $scope.form = new FirmWarranty({}, {mode: 'create', scope: $scope});

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('firm_warranty_request_id')) {
        $scope.firm_warranty_request_id = urlParams.get('firm_warranty_request_id')
    }

    @include('orders.firm_warrantys.formJs')

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.form.products.forEach(function (product, indexP) {
            if (product._file_name) data.append(`products[${indexP}][attachment]`, $('#product_attachment' + indexP).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('firmWarranty.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('firmWarranty.index') }}?type=all";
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

})
</script>
@endsection
