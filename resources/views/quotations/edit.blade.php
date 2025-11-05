@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
@endsection

@section('title')
    @if ($quotation_type == 'cost-fix')
        Chỉnh sửa báo giá sửa chữa và vật tư thay thế - {{$quotation->code}}
    @else
        Chỉnh sửa báo giá: {{$quotation->code}}
    @endif
@endsection
@section('breadcrumb')

@endsection
@section('content')
    <div ng-controller="PurchaseOrderEdit">
        @include('quotations.form')
    </div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
<script>
    var searchEmployeeType = 'Duyệt báo giá';
    var searchEmployeeLevel = 1;
    let quotationType = '{{$quotation_type}}';
</script>
@include('partials.classes.sale.DeliveryPlace')
@include('partials.classes.sale.Customer')
@include('partials.classes.sale.QuotationProductPromoGroupOption')
@include('partials.classes.sale.QuotationProductPromoGroup')
@include('partials.classes.sale.QuotationProduct')
@include('partials.classes.sale.Quotation')
@include('partials.classes.sale.Product')
@include('partials.classes.sale.TmpProduct')
<script>
    app.controller('PurchaseOrderEdit', function($scope, $http, $sce) {
        $scope.isEdit = true;

        $scope.form = new Quotation(@json($data), 'edit', $scope);
		$scope.quotation = $scope.form;
        $scope.form.is_liquidation = $scope.form.quotation_type === 2;

        $scope.delivery_cost_tmp = null;

        // status: 1: đã duyệt, 2: chờ duyệt
        $scope.submitData = function (status = 1, tmp = false) {
            $scope.loading = true;
            $scope.errors = {};
            $scope.hasErr = false;
            let quotationSubmit = $scope.form.submit_data;
            quotationSubmit._token = CSRF_TOKEN;

            quotationSubmit.status = status;
            quotationSubmit.quotation_type = $scope.form.quotation_type;
            quotationSubmit.delivery_cost_tmp = $scope.delivery_cost_tmp;

            if($scope.form.quotation_products.length === 0 && quotationSubmit.quotation_type !== 3) {
                $scope.hasErr = true;
                toastr.warning("Báo giá chưa có hàng hóa");
            }

            // Validate thành công, lưu dữ liệu
            if(!$scope.hasErr) {
                var url = "{{ route('quotationUpdate', $quotation->id) }}";
                $.ajax({
                    url: url,
                    type: 'PUT',
                    data: quotationSubmit,
                    success: function(response) {
                        if (response.success) {
                            if (status != 3 || !tmp) window.location.href = "{{ route('quotationIndex') }}" + (quotationType === 'cost-fix' ? '?quotation_type=cost-fix' : '');
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            $scope.hasErr = true;
                            toastr.warning(response.message);
                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading = false;
                        $scope.$apply();
                    }
                });
            } else {
                $scope.loading = false;
            }
        };

        $scope.changeDeliveryCost = function () {
            if(parseNumberString($scope.quotation.delivery_cost) > 0) {
                $scope.form.footer = $scope.form.footer.replace('chưa bao gồm', 'đã bao gồm');
            } else if(! (parseNumberString($scope.quotation.delivery_cost))) {
                console.log( $scope.form.footer);
                $scope.form.footer = $scope.form.footer.replace('đ&atilde; bao gồm', 'chưa bao gồm');
            }
            $scope.$applyAsync();
        }


        @include('partials.tmpProduct.createTmpProductJs')

        @include('quotations.formJs')

        @include('partials.modals.js.calculateDeliveryCost')

        @include('partials.modals.js.searchEmployeeJs')

        @include('partials.modals.js.searchContactJs')

        @include('partials.modals.js.searchProductQuotationJs')

        @include('partials.modals.js.DeliveryPlace')

        @include('partials.modals.js.searchCustomerJs')

        @include('partials.modals.js.createHamletJs')

        @include('products.productClassifyJs')

        @include('partials.sale.barcodes.createBarcodeJs')

        $scope.updateStock($scope.form);
    })
</script>
@endsection
