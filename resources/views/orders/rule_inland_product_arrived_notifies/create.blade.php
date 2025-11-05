@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Tạo phiếu báo hàng về
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.rule_inland_product_arrived_notifies.form')
    <hr>
    <div class="text-right">
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit()">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Gửi
        </button>
        <a href="{{ route('inlandProductArrivedNotify.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.InlandOrderSummaryProductCustomerDetail2')
@include('partials.classes.order.InlandOrderSummaryProductDetail2')
@include('partials.classes.order.InlandOrderSummaryProduct2')
@include('partials.classes.order.InlandOrderSummary2')
@include('partials.classes.order.RuleInlandProductArrivedNotifyProductDetail')
@include('partials.classes.order.RuleInlandProductArrivedNotifyProduct')
@include('partials.classes.order.RuleInlandProductArrivedNotify')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new RuleInlandProductArrivedNotify({});

    $scope.loading = {};

    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            url: "{{ route('ruleInlandProductArrivedNotify.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('ruleInlandProductArrivedNotify.index') }}";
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
        $scope.form._summary = null;
        $scope.form.products = null;
        if (!$scope.form.inland_order_summary2_id) return;
        $scope.loading.search = true;
        $.ajax({
            type: 'GET',
            url: "/admin/orders/inland_order_summary2/" + $scope.form.inland_order_summary2_id + "/getDataForArrive",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            success: function(response) {
                if (response.success) {
                    $scope.form.summary = response.data;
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

    $scope.addDetail = function(type, object) {
        if (type == 'detail') {
            let exist = $scope.form.details.find(val => val.type == 1 && val.summary_detail_id == object.id);
            if (exist) toastr.warning('Đã được chọn');
            else {
                $scope.form.addDetail(type, object);
                toastr.success('Chọn thành công');
            }
        } else if (type == 'product') {
            let exist = $scope.form.details.find(val => val.type == 2 && val.summary_product_id == object.id);
            if (exist) toastr.warning('Đã được chọn');
            else {
                $scope.form.addDetail(type, object);
                toastr.success('Chọn thành công');
            }
        }
    }

    $scope.getParentInfo = getParentInfo;

    $scope.chooseSummary = function(id) {
        $scope.form.inland_order_summary2_id = id;
        getParentInfo();
        $scope.searchInlandOrderSummary2.close();
    };

    $scope.searchInlandOrderSummary2 = new BaseSearchModal({
        title: "Phiếu tổng hợp đặt hàng",
        ajax: {
            url: "{!! route('inlandOrderSummary2.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'arrive';
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Mã phiếu"},
            {data: 'created_at', title: "Ngày tạo"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
        ]
    }, function(obj) {
        $scope.chooseSummary(obj.id);
    })
})
</script>
@endsection
