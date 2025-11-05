@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Phụ lục giảm đơn hàng nguyên tắc: {{ $data['code'] }}
@endsection

@section('content')
    <div ng-controller="FirmContractAnnexUpdate">
        @include('sale.firm.zt_annexes.principle.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.firm.contract.FirmContractAnnex')
    <script>
        let role_by_company_current = true;
        app.controller('FirmContractAnnexUpdate', function ($scope, $http, $sce, $rootScope) {
            $scope.form = new FirmContractAnnex(@json($data), {mode: 'edit', scope: $scope});
            $scope.form.parent_contract = @json($parent_contract);
            if ($scope.form._delivery_decrease_annex > Number($scope.form.parent_contract.contract_delivery_cost))
                $scope.form.delivery_decrease_annex = Number($scope.form.parent_contract.contract_delivery_cost);

            @include('sale.firm.zt_annexes.formJs')

            $scope.submitData = function (status = '2') {
                if ($scope.loading.submit) return;
                $scope.errors = {};
                let data = $scope.form.submit_data;
                let hasProductPromotion = data.products.some(p => p.group_name.includes('Hàng mua theo'))
                data.status = status;
                if (status == 2 && hasProductPromotion) {
                    swal({
                        title: "Hàng bạn giảm nằm trên chương trình khuyến mại, nếu giảm bạn sẽ không được hưởng khuyến mại theo đơn hàng.",
                        text: "Bạn có chắc chắn muốn lưu và gửi duyệt?",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonClass: "btn-danger",
                        confirmButtonText: "Xác nhận",
                        cancelButtonText: "Hủy",
                        closeOnConfirm: true
                    }, function(isConfirm) {
                        if (isConfirm) {
                            $scope.loading.submit = true;
                            $scope.errors = {};
                            $scope.submitDataToServer(data, "{{ route('zt.firmContractAnnexes.update', $data['id']) }}");
                        }
                    })
                } else {
                    $scope.loading.submit = true;
                    $scope.errors = {};
                    $scope.submitDataToServer(data, "{{ route('zt.firmContractAnnexes.update', $data['id']) }}");
                }
            }
        });
    </script>
@endsection
