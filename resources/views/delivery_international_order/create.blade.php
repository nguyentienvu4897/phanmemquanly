@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
    <style>
        .text-primary a {
            color: #1abc9c !important;
        }
    </style>
@endsection

@section('title')
TẠO ĐƠN HÀNG VẬN CHUYỂN QUỐC TẾ
@endsection

@section('content')
    <div ng-controller="Order">
        @include('delivery_international_order.form')
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
    @include('partials.classes.delivery_international_general.DeliveryInternationalGeneral')
    @include('partials.classes.delivery_international_general.DeliveryInternationalGeneralTab')
    @include('partials.classes.delivery_international_general.DeliveryInternationalCaculatorGeneral')

    <script>
        app.controller('Order', function ($scope) {
            $scope.loading = {};
            $scope.form = new DeliveryInternationalGeneral([], {mode:'create', scope: $scope});
            $scope.supliers = [];
            $scope.isShow = false;
            $scope.isEdit = false;
            $scope.cost_fees = @json(App\Model\Accounting\Cost::getForFeesSelect());
            let delivery_international_general_obj = @json($object);
            @include('delivery_international_order.formJs');
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 10;

            $scope.submit = function (status) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.status = status;
                data = jsonToFormData(data);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('delivery_international_order.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('delivery_international_order.index') }}";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;

                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;
                    },
                    complete: function () {
                        $scope.$applyAsync();
                    }
                });
            }

            if (getParam('delivery_international_general')) {
                if (delivery_international_general_obj) {
                    $scope.chooseQuotation(delivery_international_general_obj);
                }
            }

        })
    </script>
@endsection
