@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Tạo danh mục lỗi thiết bị
@endsection

@section('content')
    <div ng-controller="DeviceError">
        @include('sale.device_error_groups.form')
    </div>

{{--    @include('sale.device_errors.createErrorGroupModal')--}}
@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    @include('sale.device_error_groups.DeviceErrorGroup')
    <script>
        app.controller('DeviceError', function ($scope, $http, $location, $sce, $timeout) {
            $scope.loading = false;
            $scope.departments = @json(\App\Model\Common\Department::getForSelect());
            $scope.form = new DeviceErrorGroup({}, { mode: 'create', scope: $scope});
            $scope.arrayInclude = arrayInclude;
            $scope.form.employee_request = "{{auth()->user()->info->fullname}}";

            @include('sale.device_errors.formJS');

            $scope.submit = function (status) {
                $scope.loading = true;
                let data = $scope.form.submit_data;
                console.log(data);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('deviceErrorGroup.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('deviceErrorGroup.index') }}";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading = false;
                        }
                    },
                    error: function () {
                        $scope.loading = false;
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.$applyAsync();
                    }
                });
            }



        })
    </script>
@endsection
