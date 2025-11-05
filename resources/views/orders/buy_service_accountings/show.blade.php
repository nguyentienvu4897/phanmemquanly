@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        .employee-area {
            border: 1px dashed green !important;
            border-radius: 4px;
        }

        .employee-item {
            background-color: #2ecc71 !important;
            color: white;
            border-radius: 4px;
        }
    </style>
@endsection

@section('title')
Hạch toán mua dịch vụ: {{ $object->code }}
@endsection

@section('content')

    <div ng-controller="buyService">
        @include('orders.buy_service_accountings.form_show')
        <div class="col-md-12">
            <div class="text-right">
                <a href="{{ route('buyServiceAccounting.index') }}?type=all" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Quay lại
                </a>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('orders.buy_service_accountings.partials.BuyServiceAccounting')
    @include('orders.buy_service_accountings.partials.BuyServiceAccountingDetail')
    @include('orders.buy_service_accountings.partials.BuyServiceAccountingDetailRequest')
    <script>
        app.controller('buyService', function($scope, $http, $location, $timeout) {
            $scope.loading = false;
            $scope.show = true;
            $scope.form = new BuyServiceAccounting(@json($object), { mode: 'show', scope: $scope});

            @include('orders.buy_service_accountings.formJS');



        })
    </script>
@endsection
