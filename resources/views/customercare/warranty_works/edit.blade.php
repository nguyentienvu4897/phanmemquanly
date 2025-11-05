@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Cập nhật phiếu giao việc bảo hành
@endsection

@section('content')
    <div ng-controller="warrantyWork">
        @include('customercare.warranty_works.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        app.controller('warrantyWork', function($scope, $http, $location, $sce) {
            $scope.data_loading = {};
            $scope.loading = false;
            $scope.form = @json($warranty_work);
            $scope.form.products = @json($products);
            $scope.form.employees = @json($employees);

            $scope.selectEmployee = function (employee) {
                const e = $scope.form.employees.find(e=> e.id === employee.id);
                if (!e) {
                    $scope.form.employees.push(employee)
                    toastr.success('Thêm thành công.');
                } else {
                    toastr.error('Nhân viên đã tồn tại.');
                }
                $scope.$apply();
            };

            $scope.removeEmployee = function (employee) {
                $scope.form.employees = $scope.form.employees.filter(e => e.id !== employee.id);
            }

            $scope.getSubmitData = function (status) {
                return {
                    warranty_request_id: $scope.warranty_request_id,
                    description: $scope.form.description,
                    note: $scope.form.note,
                    request_time: $scope.form.request_time,
                    leader_id: $scope.form.leader_id,
                    status,
                    employee_ids: $scope.form.employees.map(e => e.id)
                }
            }

            @include('partials.modals.searchEmployee_v2', ['permission' => 'Nhân viên bảo hành', 'title' => 'Nhân viên bảo hành', 'callback' => '$scope.selectEmployee(obj)'])

            $scope.submitData = function (status) {
                const data = $scope.getSubmitData(status);
                $scope.loading = true;

                const url = "{{ route('warrantyWork.update', $warranty_work->id) }}";
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('warrantyWork.index') }}";
                            toastr.success('Cập nhật thông tin thành công');
                        } else {
                            $scope.errors = response.errors;
                            $scope.hasErr = true;
                            toastr.warning(response.message);
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading = false;
                        $scope.$applyAsync();
                    }
                });
            }
        })
    </script>
@endsection
