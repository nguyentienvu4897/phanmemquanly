@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Lập Phiếu Báo Hàng Về
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.product_arrived_notifies.form')
    <hr>
    <div class="text-right">
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit()">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Gửi
        </button>
        <!-- <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(2)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi
        </button> -->
        <a href="{{ route('productArrivedNotify.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>

</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.InlandProductArrivedPromotion')
@include('partials.classes.order.ProductArrivedNotifyProductDetail')
@include('partials.classes.order.ProductArrivedNotifyProduct')
@include('partials.classes.order.ProductArrivedNotify')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new ProductArrivedNotify({
        ...@json($contract),
        warehouses: @json($warehouses)
    }, {{ $type }}, {mode: 'create', scope: $scope});

    $scope.form.parent = @json($contract);
    $scope.form.products.forEach(val => {
        val.arrived = true;
    })

    $scope.loading = {};

    $scope.suppliers = @json($suppliers);
    $scope.currencies = currencies;

    $scope.getDetails = function(form) {
        form.expand = !form.expand;
        if (!form.expand ) return;
        product.loading = true;
        $.ajax({
            type: 'GET',
            url: "{{ route('warehouseInfo.getPrepickDetails') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                ...current_search,
                product_id: product.id,
            },
            success: function(response) {
                if (response.success) {
                    product.details = response.data;
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                product.loading = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            url: "{{ route('productArrivedNotify.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('productArrivedNotify.index') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                    $scope.loading.submit = false;

                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.submit = false;

            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }
})
</script>
@endsection
