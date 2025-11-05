@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
@endsection

@section('title')
Chỉnh sửa báo giá {{ \App\Model\Sale\Firm\Quotation\FirmQuotation::TITLE[$quotation_type] }}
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
        console.log(@json($data))
        $scope.form = new FirmQuotation(@json($data), {mode: 'edit', scope: $scope});
        console.log($scope.form)
        $scope.customerDemands = @json($customerDemands);
        @include('sale.firm.quotations.formJs')
        $scope.submitData = function (status = 3, tmp = false) {
            $scope.loading.submit = true;
            $scope.errors = {};
            let quotationSubmit = $scope.form.submit_data;
            $scope.addition_attachments.forEach((val, index) => {
                quotationSubmit.append('attachments[]', $('#document' + index).get(0).files[0]);
            });
            quotationSubmit.append('status', status);
            let url = "{{ route('firmQuotation.update', $object->id) }}";
            $.ajax({
                url: url,
                type: 'POST',
                processData: false,
                contentType: false,
                data: quotationSubmit,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                success: function(response) {
                    if (response.success) {
                        if (!tmp) window.location.href = "{{ route('firmQuotation.index', ['quotation_type' => $quotation_type, 'type' => 'all']) }}";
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

        $scope.deleteFile = function(file) {
            swal({
                title: "Xác nhận!",
                text: `Bạn chắc chắn muốn xóa file này?`,
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: true
            }, function(isConfirm) {
                if (isConfirm) {
                    sendRequest({
                        type: 'POST',
                        url: "{{ route('firmQuotation.deleteFile', $object->id) }}",
                        data: {
                            file: file
                        },
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.message);
                                $scope.form.attachments = response.data.attachments;
                            } else {
                                toastr.warning(response.message);
                            }
                        },
                    }, $scope);
                }
            })
        }

        $scope.getListComboCategory($scope.form.customer_id);

        $scope.updateAllStock($scope.form);
    })
</script>
@endsection
