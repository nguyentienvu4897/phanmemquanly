@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection

@section('title')
    Biên bản bàn giao nghiệm thu - {{ $data['code'] }}
@endsection
@section('content')
    <div ng-controller="LiquidationRecordController">
        @include('customercare.handover_acceptance_records.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    @include('partials.classes.customercare.HandoverAcceptanceRecord')
    @include('partials.classes.customercare.HandoverAcceptanceRecordProduct')
    @include('partials.classes.customercare.HandoverAcceptanceRecordProductSerial')
    <script>
        app.controller('LiquidationRecordController', function($scope, $http, $sce) {
            $scope.loading = {};
            $scope.form = new HandoverAcceptanceRecord(@json($data), {mode: 'show'});
            $scope.form.mode = 'show';
            {{--$scope.form.canFix = true;--}}

            {{--$scope.submit = function(status = 2) {--}}
            {{--    $scope.loading.submit = true;--}}
            {{--    let data = $scope.form.submit_data;--}}
            {{--    data.append(`status`, status);--}}
            {{--    $.ajax({--}}
            {{--        type: 'POST',--}}
            {{--        url: "{{ route('handoverAcceptanceRecord.update', $data['id']) }}",--}}
            {{--        headers: {--}}
            {{--            'X-CSRF-TOKEN': CSRF_TOKEN--}}
            {{--        },--}}
            {{--        processData: false,--}}
            {{--        contentType: false,--}}
            {{--        data: data,--}}
            {{--        success: function(response) {--}}
            {{--            if (response.success) {--}}
            {{--                toastr.success(response.message);--}}
            {{--                window.location.href = "{{ route('handoverAcceptanceRecord.index') }}";--}}
            {{--            } else {--}}
            {{--                $scope.errors = response.errors;--}}
            {{--                toastr.warning(response.message);--}}
            {{--            }--}}
            {{--        },--}}
            {{--        error: function() {--}}
            {{--            toastr.error('Đã có lỗi xảy ra');--}}
            {{--        },--}}
            {{--        complete: function() {--}}
            {{--            $scope.loading.submit = false;--}}
            {{--            $scope.$applyAsync();--}}
            {{--        }--}}
            {{--    });--}}
            {{--}--}}
        });

        $(document).on('click', '.btn-delete', function (e) {
            e.preventDefault();
            var self = this;
            swal({
                title: "Xác nhận xóa!",
                text: "Bạn chắc chắn muốn xóa bản ghi này?",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: false
            }, function(isConfirm) {
                if (isConfirm) {
                    window.location.href = $(self).attr("href");
                }
            })
        });


    </script>
@endsection
