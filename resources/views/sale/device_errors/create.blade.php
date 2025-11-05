@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link type="text/css" href="//gyrocode.github.io/jquery-datatables-checkboxes/1.2.12/css/dataTables.checkboxes.css" rel="stylesheet" />

@endsection

@section('title')
@if (isset($copyId))
    Sao chép danh mục công việc / lỗi thiết bị
@else
    Tạo danh mục công việc / lỗi thiết bị
@endif
@endsection

@section('content')
    <div ng-controller="DeviceError">
        @include('sale.device_errors.form')

    </div>

    @include('sale.device_errors.createErrorGroupModal')
@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script type="text/javascript"
            src="//gyrocode.github.io/jquery-datatables-checkboxes/1.2.12/js/dataTables.checkboxes.min.js"></script>

    @include('sale.device_errors.DeviceError')
    @include('sale.device_errors.DeviceErrorGroup')


    <script>
        app.controller('DeviceError', function ($scope, $http, $location, $sce, $timeout) {
            $scope.loading = false;
            $scope.departments = @json(\App\Model\Common\Department::getForSelect());
            $scope.form = new DeviceError({}, {scope: $scope});
            $scope.arrayInclude = arrayInclude;
            $scope.form.employee_request = "{{auth()->user()->info->fullname}}";
            $scope.errorGroups = @json(\App\Model\Sale\DeviceErrorGroup::getForSelect());
            $scope.company = @json($company);

            @include('sale.device_errors.formJS');
        })
    </script>
@endsection
