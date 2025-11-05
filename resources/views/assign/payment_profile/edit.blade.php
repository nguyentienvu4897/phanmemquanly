@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
@endsection

@section('title')
    Sửa hồ sơ thanh toán {{$assignRequest->code}}
@endsection
@section('content')
    <div ng-controller="PaymentProfile">
        @include('assign.payment_profile.form')
        <hr>

        <div class="text-right">
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)"
                    ng-="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>

            <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)"
                    ng-="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu và gửi
            </button>


            <a href="" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
    @include('assign.payment_profile.PaymentProfile')
    @include('assign.payment_profile.PaymentProfileEmployee')
    @include('assign.payment_profile.PaymentProfileEmployeeDetail')
    @include('assign.payment_profile.PaymentProfileOtherCost')
    @include('assign.payment_profile.PaymentProfileTask')
    @include('assign.payment_profile.PaymentProfileJobRequest')
    @include('assign.payment_profile.PaymentProfileJobRequestDetail')

    <script>
        app.controller('PaymentProfile', function($scope, $http, $sce) {
            $scope.loading = {};
            $scope.form = new PaymentProfile(@json($assignRequest), {mode: 'edit', scope: $scope});

            console.log($scope.form)
            @include('assign.payment_profile.formJs')

            // lấy tuyến đường có trong danh mục định mức
            $scope.form.roads = $scope.form.roads_default.filter(road => road_moving_norm_ids.includes(road.id));

            // lấy danh sách phương tiện theo tuyến đường cho từng nhân viên
            $scope.form.employees.forEach((emp) => {
                // 1 employee có nhiều tuyến đường
                emp.details.forEach((empR, i) => {
                    let moving_norm = $scope.movingNorm.find(val => val.road_id == empR.road_id);
                    if(moving_norm) {
                        let transport_type_ids = moving_norm.details.map( val => val.transport_type_id);
                        empR.transportTypes = $scope.transport_type_defaults.filter(val => transport_type_ids.includes(val.id));
                    } else {
                        empR.transportTypes = $scope.transport_type_defaults;
                    }
                })
            });

            $scope.submit = function(status) {
                $scope.loading.submit = true;

                let data = $scope.form.submit_data;
                data.status = status;

                data = jsonToFormData(data);
                $scope.addition_toll_cost_attachment.forEach((val, index) => {
                    data.append('addition_toll_cost_attachment[]', $('#document' + index).get(0).files[0]);
                });

                if($scope.form._file_cost_stay_name) data.append('cost_stay_attachments[]', $('#cost_stay_document').get(0).files[0]);

                $scope.form.other_costs.forEach((val, index) => {
                    if (val._file_name) data.append(`other_costs[${index}][attachment]`, $('#other_costs_document' + index).get(0).files[0]);
                });

                $.ajax({
                    type: 'POST',
                    url: "{{route('payment-profile.update', $assignRequest->id)}}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('payment-profile.index') }}";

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

        })
    </script>
@endsection
