@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link type="text/css" href="//gyrocode.github.io/jquery-datatables-checkboxes/1.2.12/css/dataTables.checkboxes.css" rel="stylesheet" />

@endsection

@section('title')

Tạo hợp đồng mua dịch vụ
@endsection

@section('content')
    <div ng-controller="buyService">
        @include('orders.buy_service_contracts.form')
        @include('partials.modals.searchEmployee')
        <div class="col-md-12">
            <div class="text-right">
                <button ng-if="!show" type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Lưu
                </button>
                <button ng-if="!show" type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Lưu và gửi duyệt
                </button>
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
    <script type="text/javascript"
            src="//gyrocode.github.io/jquery-datatables-checkboxes/1.2.12/js/dataTables.checkboxes.min.js"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('orders.buy_service_contracts.partials.BuyServiceContract')
    @include('orders.buy_service_contracts.partials.BuyServiceContractPayment')
    @include('orders.buy_service_contracts.partials.BuyServiceContractDetail')
    @include('orders.buy_service_contracts.partials.BuyServiceContractDetailRequest')


    <script>
        app.controller('buyService', function ($scope, $http, $location, $sce, $timeout) {
            $scope.loading = false;
            $scope.form = new BuyServiceContract({}, {scope: $scope, mode: 'create'});
            $scope.arrayInclude = arrayInclude;
            $scope.approvers = @json(\App\Employee::permission('Duyệt hợp đồng mua dịch vụ'));
            @include('orders.buy_service_contracts.formJS');

            $scope.submit = function (status) {
                $scope.loading = true;
                let data = $scope.form.submit_data;
                data.status = status;
                data = jsonToFormData(data);
                $scope.addition_attachments.forEach((val, index) => {
                    data.append('attachments[]', $('#document' + index).get(0).files[0]);
                });
                $.ajax({
                    type: 'POST',
                    url: "{{ route('buyServiceContract.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('buyServiceContract.index') }}?type=all";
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

            const urlParams = new URLSearchParams(window.location.search);

            if (urlParams.get('buy_service_request_id')) {
                $scope.form.buy_service_request_id = urlParams.get('buy_service_request_id')
            }

            getParentInfo();

            function getParentInfo() {
                if (!$scope.form.buy_service_request_id) return;
                $scope.form.details = null;
                sendRequest({
                    type: 'GET',
                    url: `/admin/orders/buy-service-request/${$scope.form.buy_service_request_id}/getDataForContract`,
                    success: function(response) {
                        if (response.success) {
                            $scope.form.buy_service_requests.push(response.data);
                            $scope.form.getAddData();
                        } else {
                            toastr.warning(response.message);
                        }
                    }
                }, $scope);
            }

            // $scope.getParentInfo = getParentInfo;

            // $scope.chooseBuyServiceRequest = function(id) {
            //     $scope.form.buy_service_request = id;
            //     getParentInfo();
            //     $scope.searchBuyServiceRequest.close();
            // };

            // $scope.searchBuyServiceRequest = new BaseSearchModal({
            //     title: "Invoice",
            //     ajax: {
            //         url: "{!! route('buyServiceRequest.searchData') !!}",
            //         data: function (d, context) {
            //             DatatableSearchModal.mergeSearch(d, context);
            //             d.type = 'index';
            //             d.status = 4;
            //         }
            //     },
            //     language: i18nDataTable,
            //     columns: [
            //         {data: 'DT_RowIndex', orderable: false, title: "STT"},
            //         {data: 'code', title: "Mã phiếu"},
            //         {data: 'created_at', title: "Ngày tạo"},
            //     ],
            //     search_columns: [
            //         {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
            //     ]
            // }, function(obj) {
            //     $scope.chooseBuyServiceRequest(obj.id);
            // })

        })
    </script>
@endsection
