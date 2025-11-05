@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Tạo phiếu báo hàng về
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.product_arrived_notify2.form')
    <hr>
    <div class="text-right">
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit()">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Gửi
        </button>
        <a href="{{ route('productArrivedNotify2.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>

</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>


@include('partials.classes.order.ProductArrivedNotify2')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new ProductArrivedNotify2({}, {mode: 'create', scope: $scope});

    $scope.loading = {};

    $scope.currencies = currencies;

    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            url: "{{ route('productArrivedNotify2.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('productArrivedNotify2.index') }}?type=all";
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

    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('invoice2_id')) {
        $scope.form.addInvoice2({id: urlParams.get('invoice2_id'), alert:true});
    }

})
</script>
@endsection
