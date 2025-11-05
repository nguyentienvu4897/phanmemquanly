@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Tạo phiếu báo hàng về
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.inland_product_arrived_notifies.form')
    <hr>
    <div class="text-right">
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit || form.can_submit" ng-click="submit()">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Gửi
        </button>
        <a href="{{ route('productArrivedNotify2.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.InlandProductArrivedNotifyProductDetail')
@include('partials.classes.order.InlandProductArrivedNotifyProduct')
@include('partials.classes.order.InlandProductArrivedNotify')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new InlandProductArrivedNotify({});

    $scope.loading = {};

    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            url: "{{ route('inlandProductArrivedNotify.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inlandProductArrivedNotify.index') }}";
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

    getParentInfo();

    function getParentInfo() {
        $scope.form.contract = null;
        if (!$scope.form.inland_buy_contract2_id) return;
        $scope.loading.search = true;
        $.ajax({
            type: 'GET',
            url: "/admin/orders/inland_buy_contract2/" + $scope.form.inland_buy_contract2_id + "/getData",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            success: function(response) {
                if (response.success) {
                    $scope.form.contract = response.data;
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.search = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.getParentInfo = getParentInfo;

    $scope.chooseInlandBuyContract2 = function(id) {
        $scope.form.inland_buy_contract2_id = id;
        getParentInfo();
        $scope.searchInlandBuyContract2.close();
    };

    $scope.searchInlandBuyContract2 = new BaseSearchModal({
        title: "Hợp đồng đặt hàng trong nước",
        ajax: {
            url: "{!! route('inlandBuyContract2.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'arrive';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Mã phiếu"},
            {data: 'created_at', title: "Ngày tạo"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
        ]
    },
    function(obj) {
        $scope.chooseInlandBuyContract2(obj.id);
    });

    if (getParam('inland_buy_contract2_id')) {
        $scope.chooseInlandBuyContract2(getParam('inland_buy_contract2_id'));
    }
})
</script>
@endsection
