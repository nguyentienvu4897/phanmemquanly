@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
@endsection

@section('title')
    Chỉnh sửa báo giá hàng thúc đẩy bán - {{$quotation->code}}
@endsection
@section('breadcrumb')
    {{-- <div class="form-wizard-steps">
        <ul class="wizard-steps">
            <li class="wizard-steps-item active" data-target="#step1">
                <a href="#tab1" data-toggle="tab"> <span class="step">1</span> <span class="title">Tạo báo
                    giá</span> </a>
            </li>
            <li data-target="#step2" class="wizard-steps-item">
                <a href="#tab2" data-toggle="tab"> <span class="step">2</span> <span class="title">Duyệt báo
                    giá</span> </a>
            </li>
            <li data-target="#step3" class="wizard-steps-item">
                <a href="#tab3" data-toggle="tab"> <span class="step">3</span> <span class="title">Gửi khách
                    hàng</span>
                </a>
            </li>
            <li data-target="#step4" class="wizard-steps-item">
                <a href="#tab4" data-toggle="tab"> <span class="step">4</span> <span class="title">Tạo hợp đồng
                    <br></span></a>
            </li>
            <li data-target="#step5" class="wizard-steps-item">
                <a href="#tab4" data-toggle="tab"> <span class="step">5</span> <span class="title">Duyệt hợp
                    đồng <br></span></a>
            </li>
        </ul>
        <div class="clearfix"></div>
    </div> --}}
@endsection
@section('content')
    <div ng-controller="PurchaseOrderEdit">
        @include('sale.liquidation_quotations.form')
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
</script>
@include('partials.classes.sale.DeliveryPlace')
@include('partials.classes.sale.Customer')
@include('partials.classes.sale.LiquidationQuotationProduct')
@include('partials.classes.sale.LiquidationQuotation')
@include('partials.classes.sale.Product')

<script>
    app.controller('PurchaseOrderEdit', function($scope, $http, $sce) {
        $scope.isEdit = true;

        $scope.form = new LiquidationQuotation(@json($data));
        $scope.form.is_liquidation = true;
		$scope.quotation = $scope.form;
        $scope.delivery_cost_tmp = null;

        // status: 1: đã duyệt, 2: chờ duyệt
        $scope.submitData = function (status = 1, tmp = false) {
            $scope.loading = true;
            $scope.errors = {};
            $scope.hasErr = false;
            let quotationSubmit = $scope.form.submit_data;
            quotationSubmit._token = CSRF_TOKEN;

            quotationSubmit.status = status;
            quotationSubmit.delivery_cost_tmp = $scope.delivery_cost_tmp;

            if($scope.form.quotation_products.length == 0) {
                $scope.hasErr = true;
                toastr.warning("Báo giá chưa có hàng hóa");
            }

            // Validate thành công, lưu dữ liệu
            if(!$scope.hasErr) {
                var url = "{{ route('liquidationQuotationUpdate', $quotation->id) }}";
                $.ajax({
                    url: url,
                    type: 'PUT',
                    data: quotationSubmit,
                    success: function(response) {
                        if (response.success) {
                            if (status != 3 || !tmp) window.location.href = "{{ route('liquidationQuotationIndex') }}";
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

        @include('products.productClassifyJs')

        @include('sale.liquidation_quotations.formJs')

        @include('partials.modals.js.calculateDeliveryCost')

        @include('partials.modals.js.searchEmployeeJs')

        @include('partials.modals.js.searchContactJs')

        @include('partials.modals.js.searchProductQuotationJs')

        @include('partials.modals.js.DeliveryPlace')

        @include('partials.modals.js.searchCustomerJs')

        @include('partials.modals.js.createHamletJs')

        @include('partials.sale.barcodes.createBarcodeJs')

        $scope.updateStock($scope.form);
    })
</script>
@endsection
