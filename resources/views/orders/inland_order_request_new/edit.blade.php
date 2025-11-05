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
Sửa yêu cầu đặt hàng trong nước {{$object['code']}}
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.inland_order_request_new.form')
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('partials.classes.order.InlandOrderRequestProductDetail2')
@include('partials.classes.order.InlandOrderRequestProduct2')
@include('partials.classes.order.InlandOrderRequest2')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new InlandOrderRequest2(@json($object), {scope: $scope});
    $scope.form.notification = @json($notification);

    @include('orders.inland_order_request_new.formJs')
    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        $.ajax({
            type: 'PUT',
            url: "{{ route('inlandOrderRequestNew.update', $object['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inlandOrderRequestNew.index') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.updateStock($scope.form);
})
</script>
@endsection
