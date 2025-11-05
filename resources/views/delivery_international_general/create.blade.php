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
TỔNG HỢP GIÁ VẬN CHUYỂN QUỐC TẾ
@endsection

@section('content')
    <div ng-controller="Shipping">
        @include('delivery_international_general.form')
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
    @include('partials.classes.delivery_international_requests.DeliveryInternationalRequestCont')
    @include('partials.classes.delivery_international_requests.DeliveryInternationalRequestDetail')
    @include('partials.classes.delivery_international_general.DeliveryInternationalGeneral')
    @include('partials.classes.delivery_international_general.DeliveryInternationalGeneralTab')
    @include('partials.classes.delivery_international_general.DeliveryInternationalCaculatorGeneral')

    <script>
        app.controller('Shipping', function ($scope) {
            $scope.loading = {};
            $scope.form = new DeliveryInternationalGeneral({'tabs':[{}]}, {mode:'create', scope: $scope});
            $scope.supliers = [];
            $scope.isShow = false;
            $scope.isEdit = false;
            $scope.cost_fees = @json(App\Model\Accounting\Cost::getForFeesSelect());
            let delivery_international_request_obj = @json($object);
            @include('delivery_international_general.formJs');

            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 10;

            $scope.submit = function (status) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.status = status;
                data = jsonToFormData(data);
                $scope.addition_attachments.forEach((val, index) => {
                    data.append('attachments[]', $('#document' + index).get(0).files[0]);
                });
                $.ajax({
                    type: 'POST',
                    url: "{{ route('delivery_international_general.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('delivery_international_general.index') }}";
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

            $scope.caculator_tab = function() {
                $scope.form.active_market_tab = 0;
                $scope.loading.search = true;
                let data = $scope.form.submit_data;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('delivery_international_general.caculatorTab') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            let dataArray = Object.values(response.data);
                            $scope.generals = dataArray.map(val => new DeliveryInternationalCaculatorGeneral(val));
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                    error: function(err) {
                        $scope.loading.search = false;
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.search = false;
                        $scope.$applyAsync();
                    }
                });
            }

            if (getParam('delivery_international_request')) {
                if (delivery_international_request_obj) {
                    $scope.chooseQuotation(delivery_international_request_obj);
                }
            }
        })
    </script>
@endsection
