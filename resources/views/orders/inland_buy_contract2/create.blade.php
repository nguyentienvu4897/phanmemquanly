@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Hợp đồng mua hàng
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.inland_buy_contract2.form')
    <hr>
    <div class="text-right">
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(3)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(2)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi
        </button>
        <a href="{{ route('inlandOrderSummary2.forApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('partials.classes.order.InlandBuyContractPayment2')
@include('partials.classes.order.InlandBuyContractProductDetail2')
@include('partials.classes.order.InlandBuyContractProduct2')
@include('partials.classes.order.InlandBuyContract2')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new InlandBuyContract2({}, $scope);
    $scope.form.created_at = null;

    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('summary_id')) {
        $scope.form.inland_order_summary2_id = urlParams.get('summary_id');
    }

    getParentInfo();

    function getParentInfo() {
        $scope.form.products = null;
        if (!$scope.form.inland_order_summary2_id) return;
        sendRequest({
            type: 'GET',
            url: "/admin/orders/inland_order_summary2/" + $scope.form.inland_order_summary2_id + "/getDataForContract",
            success: function(response) {
                if (response.success) {
                    $scope.form.summary = response.data;
					$scope.updatePrice($scope.form);
                }
            },
        }, $scope)
    }

    @include('orders.inland_buy_contract2.formJs')

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('inlandBuyContract2.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inlandBuyContract2.index') }}";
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

    $scope.getSupplier();

    $scope.searchInlandOrderSummary2 = new BaseSearchModal({
        title: "Phiếu tổng hợp đặt hàng",
        ajax: {
            url: "{!! route('inlandOrderSummary2.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'contract';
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

    $scope.chooseSummary = function(id) {
        $scope.form.inland_order_summary2_id = id;
        getParentInfo();
    };
})
</script>
@endsection
