@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Sửa {{ \App\Model\Sale\Firm\Contract\FirmContract::TITLE[$contract_type] }}: {{ $data['code'] }}
@endsection

@section('content')
    <div ng-controller="ContractCreate">
        @include('sale.firm.contracts.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.firm.contract.FirmContract')
    <script>
        let role_by_company_current = true;
        app.controller('ContractCreate', function ($scope, $http, $sce, $rootScope) {
            $scope.form = new FirmContract(@json($data), {mode: 'edit', scope: $scope});
            $scope.form.firm_quotation_id = {{ $firm_quotation->id }};
            $scope.form.firm_quotation_code = '{{ $firm_quotation->code }}';
            $scope.form.log_approves = @json($data['log_approves']);

            $scope.submitData = function (status = 2) {
                if ($scope.loading.submit) return;
                let url = "{{ route('firmContract.update', $data['id']) }}";
                $scope.submitDataToServer(status, url, 'POST');
            }

            @include('sale.firm.contracts.formJs')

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
                            url: "{{ route('firmContract.deleteFile', $data['id']) }}",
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
        });
    </script>
@endsection
