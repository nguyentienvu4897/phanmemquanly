@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Tạo biên bản bàn giao, lắp đặt (sơ bộ)
@endsection
@section('content')
    <div ng-controller="HandoverRecords">
        @include('warehouse.handover_records.form')

        <div class="text-right">
            @if($data['status'] ==1 || $data['status'] ==4)
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Gửi duyệt
            </button>
            @endif
            <a href="{{ route('handoverRecords.index') }}?type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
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
    @include('partials.classes.warehouse.HandoverRecordProductJs')
    @include('partials.classes.warehouse.HandoverRecordJs')
    <script>
        var searchEmployeeType = 'Bàn giao lắp đặt';
        var searchEmployeeLevel = null;
        app.controller('HandoverRecords', function($scope, $http, $timeout) {
            $scope.loading = {};
            $scope.form = new HandoverRecord(@json($data), 'edit', $scope);
            $scope.addition_attachments = [];
            $scope.attachments_delete = [];

            $scope.removeFileUploaded = function (file) {
                $scope.form.attachments = $scope.form.attachments.filter(a => a.id !== file.id);
                $scope.attachments_delete.push(file.id)
            }

            @include('warehouse.handover_records.formJs')

            $scope.submit = function (status) {
                let data = $scope.form.submit_data;
                data.attachments_delete = $scope.attachments_delete;
                data.status = status;
                data = jsonToFormData(data);
                $scope.addition_attachments.forEach((val, index) => {
                    data.append('attachments[]', $('#document' + index).get(0).files[0]);
                });
                sendRequest({
                    type: 'POST',
                    url: "{{ route('handoverRecords.update', $data['id']) }}",
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('handoverRecords.index') }}?type=all";
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning('Thất bại, vui lòng kiểm tra lại các thông tin.');
                        }
                    }
                }, $scope);
            }
        })
    </script>
@endsection
