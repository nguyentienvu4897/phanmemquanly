@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
@endsection

@section('title')
    Chi tiết báo giá {{ \App\Model\Sale\Firm\Quotation\FirmQuotation::TITLE[$quotation_type] }}: {{ $object->code }}
@endsection
@section('content')
    <div ng-controller="Sale">
        @include('sale.firm.quotations.form_show')
    </div>
@endsection

@section('script')
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
    @include('partials.classes.sale.Product')
    @include('partials.classes.sale.TmpProduct')
    @include('partials.classes.sale.DeliveryPlace')
    @include('partials.classes.sale.Customer')
    @include('partials.classes.sale.firm.quotation.FirmQuotation')
    <script>
        app.controller('Sale', function($scope, $http, $sce) {
            $scope.loading = {};
            $scope.form = new FirmQuotation(@json($data), {mode: 'show', scope: $scope});
            console.log($scope.form.products);
            $scope.form.isShow = true;
            $scope.customerDemands = @json($customerDemands);

            @include('sale.firm.quotations.formJs')

            $scope.updateStock($scope.form);

            $scope.updateAttachments = function() {
                $scope.loading.submit = true;
                let data = {};
                data = jsonToFormData(data);
                $scope.addition_attachments.forEach((val, index) => {
                    data.append('attachments[]', $('#document' + index).get(0).files[0]);
                });
                $.ajax({
                    type: 'POST',
                    url: "{{ route('firmQuotation.updateFile', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        toastr.success(response.message);
                        window.location.href = "{{ route('firmQuotation.index', ['quotation_type' => $quotation_type, 'type' => 'all']) }}";
                        $scope.$applyAsync();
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
                                    $scope.$applyAsync();
                                } else {
                                    toastr.warning(response.message);
                                }
                            },
                        }, $scope);
                    }
                })
            }
        })
    </script>
@endsection
