@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Phiếu báo hàng về
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.inland_product_arrived_new.form')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>

@include('partials.classes.order.InlandProductArrivedNew')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new InlandProductArrivedNew({
        type: '{{ request()->type ?: 'free' }}'
    }, {mode: 'create', scope: $scope});
    $scope.form.created_at = null;

    @include('orders.inland_product_arrived_new.formJs')

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $.ajax({
            type: 'POST',
            url: "{{ route('inlandProductArrivedNew.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inlandProductArrivedNew.index') }}"+'?type='+ '{{ request()->type }}' + '&_type=all';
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

    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('inland_buy_contract_new_id')) {
        $scope.form.addInlandBuyContractNew({id: urlParams.get('inland_buy_contract_new_id'), alert: true});
    }

})
</script>
@endsection
