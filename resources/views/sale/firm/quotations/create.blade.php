@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
@endsection

@section('title')
    Tạo báo giá {{ \App\Model\Sale\Firm\Quotation\FirmQuotation::TITLE[$quotation_type] }}
@endsection

@section('content')
    <div ng-controller="Sale">
        @include('sale.firm.quotations.form')
    </div>

    @include('sale.firm.quotations.partials.createCustomerDemandModal')
@endsection

@section('script')
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
    <script type="text/javascript"
            src="//gyrocode.github.io/jquery-datatables-checkboxes/1.2.12/js/dataTables.checkboxes.min.js"></script>

    @include('partials.classes.sale.Product')
    @include('partials.classes.sale.TmpProduct')
    @include('partials.classes.sale.DeliveryPlace')
    @include('partials.classes.sale.Customer')
    @include('partials.classes.sale.firm.quotation.FirmQuotation')
    <script>
        app.controller('Sale', function($scope, $http, $sce) {
            $scope.loading = {};
            $scope.form = new FirmQuotation({quotation_type: {{ $quotation_type ?: 1 }}}, {mode: 'edit', scope: $scope});
            $scope.customerDemands = @json($customerDemands);

            $scope.form.isCopy = false;
            @include('sale.firm.quotations.formJs')

            $scope.submitData = function (status = 1, tmp = false) {
                $scope.errors = {};
                let quotationSubmit = $scope.form.submit_data;
                $scope.addition_attachments.forEach((val, index) => {
                    quotationSubmit.append('attachments[]', $('#document' + index).get(0).files[0]);
                });
                quotationSubmit.append('status', status);
                quotationSubmit.append('quotation_type', '{{ $quotation_type ?: 1 }}');
                $scope.loading.submit = true;
                let url = "{{ route('firmQuotation.store') }}";
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: quotationSubmit,
                    success: function(response) {
                        if (response.success) {
                            console.log(tmp);
                            if (tmp) {
                                window.location.href = "/admin/sale/firm-quotations/"+response.data.id+"/edit";
                            } else {
                                window.location.href = "{{ route('firmQuotation.index', ['quotation_type' => $quotation_type, 'type' => 'all']) }}";
                            }
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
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
            };

            let copy = getParam('copy');
            if (copy) {
                $scope.form.isCopy = true;
                $scope.$applyAsync();
                $scope.chooseQuotation({id: copy})
            }
        })
    </script>
@endsection
