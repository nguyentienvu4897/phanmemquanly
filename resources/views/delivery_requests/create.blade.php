@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <style>
        .basic-table {
            max-height: calc(100vh - 100px);
            width: 100%;
            overflow: scroll;
        }
        .basic-table .table {
            border-collapse: collapse;
            border-radius: 0.25em;
            margin-bottom: 0;
        }
        .basic-table th, .basic-table td {
            white-space: nowrap;
            padding: 0.25rem 0.5rem;
        }
        .basic-table thead{
            position: sticky;
            top: 0; /* Don't forget this, required for the stickiness */
            box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
            z-index: 3;
        }
        .text-primary a {
            color: #1abc9c !important;
        }
    </style>
@endsection

@section('title')
    Tạo phiếu yêu cầu vận chuyển
@endsection

@section('content')
    <div ng-controller="Bill">
        @include('delivery_requests.form')
        <hr>
        <div class="text-right">
            <button type="button" class="btn btn-success btn-cons" ng-click="submitSave()" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
            <button type="button" class="btn btn-success btn-cons" ng-click="submitAndSendApprove()"
                    ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu và gửi duyệt
            </button>
            <a href="{{ route('delivery_requests.index') }}" class="btn btn-danger btn-cons">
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

    @include('partials.classes.delivery_requests.DeliveryRequest')
    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Bill', function ($scope) {
            $scope.loading = {};
            $scope.form = new DeliveryRequest({}, {scope: $scope});
            $scope.arrayInclude = arrayInclude;
            @include('delivery_requests.formJs');

            // $scope.current = {page: 1};
            // $scope.total_items = 0;
            // $scope.per_page = 10;

            $scope.submit = function () {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data = jsonToFormData(data);
                $scope.addition_attachments.forEach((val, index) => {
                    data.append('attachments[]', $('#document' + index).get(0).files[0]);
                });

                $.ajax({
                    type: 'POST',
                    url: "{{ route('delivery_requests.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('delivery_requests.index') }}";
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

            $scope.submitSave = function () {
                $scope.form.status = 1;
                $scope.submit();
            }

            $scope.submitAndSendApprove = function () {
                $scope.form.status = 2;
                $scope.submit();
            }

        })
    </script>
@endsection
