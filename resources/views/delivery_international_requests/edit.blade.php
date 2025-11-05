@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <style>
        .text-primary a {
            color: #1abc9c !important;
        }
    </style>
@endsection

@section('title')
Sửa yêu cầu vận chuyển quốc tế  {{$objects['code']}}
@endsection

@section('content')
    <div ng-controller="Order">
        @include('delivery_international_requests.form')
        <hr>
        <div class="text-right">
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
            <a href="{{ route('delivery_international_requests.index') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        </div>

    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>

    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>

    @include('partials.classes.delivery_international_requests.DeliveryInternationalRequest')
    @include('partials.classes.delivery_international_requests.DeliveryInternationalRequestCont')
    @include('partials.classes.delivery_international_requests.DeliveryInternationalRequestDetail')
    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Order', function ($scope) {
            $scope.loading = {};
            $scope.form = new DeliveryInternationalRequest(@json($objects), {mode: 'edit', scope: $scope});
            @include('delivery_international_requests.formJs');

            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 10;

            $scope.submit = function (status) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.status = status;
                $.ajax({
                    type: 'PUT',
                    url: "{{ route('delivery_international_requests.update',$objects['id']) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('delivery_international_requests.index') }}";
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

        })
    </script>
@endsection
