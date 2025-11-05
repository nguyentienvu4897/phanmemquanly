@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
@endsection

@section('title')
    @if ($quotation_type == 'cost-fix')
        Tạo báo giá vật tư công sửa chữa
    @else
        Tạo báo giá
    @endif
@endsection
@section('breadcrumb')

@endsection
@section('content')
<div ng-controller="PurchaseOrderCreate">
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
    let searchEmployeeType = 'Duyệt báo giá';
    let searchEmployeeLevel = 1;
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
app.controller('PurchaseOrderCreate', function($scope, $http, $sce) {

    $scope.form = new Quotation({}, 'edit', $scope);
	$scope.quotation = $scope.form;
	$scope.delivery_cost_tmp = null;

    $scope.addQuotationParent = function(quotationData) {
        swal({
            title: "Nếu bạn chọn báo giá này, những sản phẩm hiện có trên màn hình sẽ bị thay thế bởi sản phẩm của báo giá này.",
            text: "Bạn có chắc chắn muốn dùng?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                $scope.chooseQuotation(quotationData);
                $scope.chooseQuotationModal.close();
            }
        })
    };

    $scope.chooseQuotation = function(quotationData) {
        sendRequest({
            type: "GET",
            url: `/admin/quotations/${quotationData.id}/show`,
            success: function(response) {
                let quotation = response.data;
                quotation.parent = response.data;
                delete quotation.approve_comment;
                $scope.form = new Quotation(quotation);
				$scope.quotation = $scope.form;
                $scope.form.province_id = quotation.delivery_place_root?.province_id;
                $scope.form.district_id = quotation.delivery_place_root?.district_id;
                $scope.$applyAsync();
                $scope.updateStock($scope.form);
            }
        })
    }

    // status: 1: đã duyệt, 2: chờ duyệt
    $scope.submitData = function (status = 1, tmp = false) {
        $scope.loading = true;
        $scope.errors = {};
        $scope.hasErr = false;
        let quotationSubmit = $scope.form.submit_data;

        quotationSubmit.status = status;
        quotationSubmit.quotation_type = quotationType === 'cost-fix' ? 3 : 1;
        quotationSubmit.delivery_cost_tmp = $scope.delivery_cost_tmp;

        if ($scope.form.quotation_products.length === 0 && quotationSubmit.quotation_type !== 3) {
            $scope.hasErr = true;
            toastr.warning("Báo giá chưa có hàng hóa");
        }

        // Validate thành công, lưu dữ liệu
        if(!$scope.hasErr) {
            var url = "{{ route('quotationStore') }}";
            $.ajax({
                type: 'POST',
                url: url,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: quotationSubmit,
                success: function(response) {
                    if (response.success) {
                        if (status == 3 && tmp) window.location.href = "/admin/quotations/" + response.id + "/edit" + (quotationType === 'cost-fix' ? '?quotation_type=cost-fix' : '');
                        else window.location.href = "{{ route('quotationIndex') }}" + (quotationType === 'cost-fix' ? '?quotation_type=cost-fix' : '');
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        $scope.hasErr = true;
                        toastr.warning(response.message);
                    }
                },
                error: function(err) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading = false;
                    $scope.$applyAsync();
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

    const urlParams = new URLSearchParams(window.location.search);
    let copy = urlParams.get('copy');

    if (copy) {
        $scope.chooseQuotation({id: copy})
    }

})
</script>
@endsection
