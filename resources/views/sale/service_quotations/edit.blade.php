@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
@endsection

@section('title')
    Chỉnh sửa báo giá dịch vụ bảo dưỡng - sửa chữa: {{$object->code}}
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
<div ng-controller="Sale">
    @include('sale.service_quotations.form')
</div>
@endsection

@section('script')
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('partials.classes.sale.DeliveryPlace')
@include('partials.classes.sale.Customer')
@include('partials.classes.sale.ServiceQuotationItemProduct')
@include('partials.classes.sale.ServiceQuotationItem')
@include('partials.classes.sale.ServiceQuotationCost')
@include('partials.classes.sale.ServiceQuotation')
@include('partials.classes.sale.Product')
@include('partials.classes.sale.TmpProduct')
<script>
    app.controller('Sale', function($scope, $http, $sce) {
        $scope.isEdit = true;
        $scope.loading = {};
        $scope.suppliers = @json(\App\Model\Sale\Supplier::all());
        $scope.statusOptions = [
            {title: 'Còn tốt', value: 1},
            {title: 'Cần sửa chữa', value: 2},
            {title: 'Cần đại tu', value: 3},
        ];
        $scope.form = new ServiceQuotation(@json($data), 'edit', $scope);
        console.log(@json($data));
        $scope.delivery_cost_tmp = null;

        // status: 1: đã duyệt, 2: chờ duyệt
        $scope.submitData = function (status = 1, tmp = false) {
            $scope.loading.submit = true;
            $scope.errors = {};
            let quotationSubmit = $scope.form.submit_data;
            quotationSubmit.status = status;
            quotationSubmit.delivery_cost_tmp = $scope.delivery_cost_tmp;


            var url = "{{ route('serviceQuotation.update', $object->id) }}";
            $.ajax({
                url: url,
                type: 'PUT',
                data: quotationSubmit,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                success: function(response) {
                    if (response.success) {
                        if (status != 3 || !tmp) window.location.href = "{{ route('serviceQuotation.index') }}";
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                },
                error: function() {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading.submit = false;
                    $scope.$apply();
                }
            });
        };

        @include('sale.service_quotations.formJs')
        @include('partials.modals.js.calculateDeliveryCost')

        $scope.updateStock($scope.form);
    })
</script>
@endsection
