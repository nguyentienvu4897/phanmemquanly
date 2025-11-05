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
Yêu cầu hạch toán mua dịch vụ
@endsection

@section('content')

    <div ng-controller="buyService">
        @include('orders.buy_service_accounting_requests.form')
        <div class="col-md-12">
            <div class="text-right">
                @if ($object->canAccounting())
                <a href="{{ route('buyServiceAccounting.create'). '?buy_service_accounting_request_id='. $object->id }}" class="btn btn-success btn-cons">
                    Hạch toán
                </a>
                <button type="button" class="btn btn-danger btn-cons" ng-click="reject()">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Không duyệt
                </button>
                @endif
                <a href="{{ route('buyServiceAccountingRequest.index') }}?type=all" class="btn btn-danger btn-cons">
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
    @include('orders.buy_service_accounting_requests.partials.BuyServiceAccountingRequest')
    @include('orders.buy_service_accounting_requests.partials.BuyServiceAccountingRequestDetail')
    @include('orders.buy_service_accounting_requests.partials.BuyServiceAccountingRequestDetailRequest')

    <script>
        app.controller('buyService', function($scope, $http, $location, $timeout) {
            $scope.loading = false;
            console.log($scope.loading);
            $scope.show = true;
            $scope.form = new BuyServiceAccountingRequest(@json($object), { mode: 'show', scope: $scope});

            @include('orders.buy_service_accounting_requests.formJS');

            $scope.reject = function (type) {
                $scope.loading.submit = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('buyServiceAccountingRequest.reject', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        comment: $scope.form.comment,
                    },
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('buyServiceAccountingRequest.index') }}?type=for-approve";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;
                        }
                    },
                    error: function () {
                        $scope.loading.submit = false;
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.$applyAsync();
                    }
                });
            }
            console.log($scope.loading);
        })
    </script>
@endsection
