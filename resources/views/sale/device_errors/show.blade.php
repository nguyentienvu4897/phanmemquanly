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
    Chi tiết lỗi thiết bị
@endsection

@section('content')

    <div ng-controller="DeviceError">
        @include('sale.device_errors.form');
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    @include('sale.device_errors.DeviceError')
    <script>
        app.controller('DeviceError', function($scope, $http, $location, $timeout) {
            $scope.loading = false;
            $scope.show = true;
            $scope.form = new DeviceError(@json($deviceError), { mode: 'show', scope: $scope});
            $scope.arrayInclude = arrayInclude;
            $scope.company = @json($company);
            $scope.types = @json(\App\Model\Sale\DeviceError::TYPES);

            @include('sale.device_errors.formJS');

        })
    </script>
@endsection
