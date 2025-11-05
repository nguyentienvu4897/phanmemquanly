@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection

@section('title')
    Chỉnh sửa quyết toán hợp đồng - {{ $data['code'] }}
@endsection
@section('content')
    <div ng-controller="SettlementContractController">
        @include('sale.settlement_contract.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.SettlementContract')
    <script>
        app.controller('SettlementContractController', function($scope, $http, $sce) {
            $scope.loading = {};
            $scope.form = new SettlementContract(@json($data));
            console.log($scope.form.isFirmContract);
            @include('sale.settlement_contract.formJs')

            $scope.submit = function(status = 2) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.append(`status`, status);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('settlementContract.update', $data['id']) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('settlementContract.index') }}?type=all";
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
                        $scope.$applyAsync();
                    }
                });
            }
        });
    </script>
@endsection
