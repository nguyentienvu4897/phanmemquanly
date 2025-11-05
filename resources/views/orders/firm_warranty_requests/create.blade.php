@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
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
Tạo yêu cầu hãng bảo hành
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.firm_warranty_requests.form')
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('orders.firm_warranty_requests.partials.FirmWarrantyRequestProductCost')
@include('orders.firm_warranty_requests.partials.FirmWarrantyRequestProductItem')
@include('orders.firm_warranty_requests.partials.FirmWarrantyRequestProduct')
@include('orders.firm_warranty_requests.partials.FirmWarrantyRequest')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new FirmWarrantyRequest({}, {mode: 'create', scope: $scope});
    @include('orders.firm_warranty_requests.formJs');
    $scope.form.send_company_id = {{ $company_id }};

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);

        $scope.form.products.forEach(function (product, indexP) {
            product.addition_attachments.forEach((val, index) => {
                data.append(`products[${indexP}][attachment][]`, $('#document' + indexP + index).get(0).files[0]);
            })
        });

        $.ajax({
            type: 'POST',
            url: "{{ route('firmWarrantyRequest.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('firmWarrantyRequest.index') }}?type=all";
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
