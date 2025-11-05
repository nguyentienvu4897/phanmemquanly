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
Hợp đồng mua dịch vụ
@endsection

@section('content')

    <div ng-controller="buyService">
        @include('orders.buy_service_contracts.form')
        <div class="col-md-12">
            <div class="text-right">
                <button ng-if="!show" type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Lưu
                </button>
                @if ($object->canEdit())
                <a href="{{ route('buyServiceContract.edit', $object->id) }}" class="btn btn-success btn-cons">
                    <i class="fa fa-edit"></i>
                    Sửa
                </a>
                @endif
                @if ($object->canApprove())
                <button type="button" class="btn btn-success btn-cons" ng-click="approve(3)" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Duyệt
                </button>
                <button type="button" class="btn btn-danger btn-cons" ng-click="approve(4)" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Không duyệt
                </button>
                @endif
                <a href="{{ route('buyServiceContract.index') }}?type=all" class="btn btn-danger btn-cons">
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
    @include('orders.buy_service_contracts.partials.BuyServiceContract')
    @include('orders.buy_service_contracts.partials.BuyServiceContractDetail')
    @include('orders.buy_service_contracts.partials.BuyServiceContractPayment')
    @include('orders.buy_service_contracts.partials.BuyServiceContractDetailRequest')
    <script>
        app.controller('buyService', function($scope, $http, $location, $timeout) {
            $scope.loading = false;
            $scope.show = true;
            $scope.form = new BuyServiceContract(@json($data), { mode: 'show', scope: $scope});
            $scope.approvers = @json(\App\Employee::getForSelect());
            console.log($scope.approvers);
            @include('orders.buy_service_contracts.formJS');

            $scope.approve = function (status) {
                $scope.loading = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('buyServiceContract.approve', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        status: status,
                        comment: $scope.form.comment
                    },
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('buyServiceContract.index') }}?type=for-approve";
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
