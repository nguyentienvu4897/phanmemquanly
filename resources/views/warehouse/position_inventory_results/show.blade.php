@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Kiểm kê kho theo vị trí: {{ $object->code }}
@endsection

@section('content')
    <div ng-controller="Warehouse">
        @include('warehouse.position_inventory_results.form')
        <hr>
        <div class="text-right">
            @if($object->canUpdateResult())
            <button type="button" class="btn btn-success btn-cons" ng-click="updateResult()" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu kết quả
            </button>
            @endif
            @if($object->canApprove())
            <button type="button" class="btn btn-success btn-cons" ng-click="approve()" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Duyệt kết quả
            </button>
            <button type="button" class="btn btn-danger btn-cons" ng-click="unApprove()" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Không duyệt
            </button>
            @endif
            @if($object->canHandle())
            <a ng-if="form.canTransfer" target="_blank" href="{{ route('positionTransfer.create') }}?position_inventory_result_id={{$object->id}}" class="btn btn-success btn-cons">
                Tạo phiếu điều chuyển vị trí
            </a>
            <button ng-if="!form.canTransfer" type="button" class="btn btn-success btn-cons" ng-click="complete()" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Hoàn thành
            </button>
            @endif
            <a href="{{ route('positionInventoryResult.index') }}?type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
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
    @include('partials.classes.warehouse.PositionInventoryItemProductDetailResult')
    @include('partials.classes.warehouse.PositionInventoryItemProductDetail')
    @include('partials.classes.warehouse.PositionInventoryItemProductCompany')
    @include('partials.classes.warehouse.PositionInventoryItemProduct')
    @include('partials.classes.warehouse.PositionInventoryItem')
    @include('partials.classes.warehouse.PositionInventoryMember')
    @include('partials.classes.warehouse.PositionInventory')
    <script>
        app.controller('Warehouse', function($scope, $http, $location, $sce) {
            $scope.show = true;
            $scope.canHandle = @json($object->canHandle());
            $scope.form = new PositionInventory({...@json($data), is_result: true}, {mode: 'show', scope: $scope});

            @include('warehouse.position_inventory_results.formJs')

            $scope.updateResult = function() {
                let res = $scope.form.validateResult();
                if (!res.status) {
                    toastr.warning(res.message);
                    return false;
                }

                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data = jsonToFormData(data);
                let result =
                $scope.addition_attachments.forEach((val, index) => {
                    data.append('attachments[]', $('#document' + index).get(0).files[0]);
                });
                $.ajax({
                    type: 'POST',
                    url: "{{ route('positionInventoryResult.updateResult', ['id' => $object->id]) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('positionInventoryResult.index') }}";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;

                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;

                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.approve = function() {
                $scope.loading.submit = true;

                sendRequest({
                    type: 'POST',
                    url: "{{ route('positionInventoryResult.approve', ['id' => $object->id]) }}",
                    data: {
                        comment: $scope.form.comment,
                    },
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('positionInventoryResult.index') }}?type=wait-approve-result";
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;
                        }
                    },
                }, $scope);
            }

            $scope.unApprove = function() {
                $scope.loading.submit = true;
                sendRequest({
                    type: 'POST',
                    url: "{{ route('positionInventoryResult.unApprove', ['id' => $object->id]) }}",
                    data: {
                        comment: $scope.form.comment,
                    },
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('positionInventoryResult.index') }}?type=wait-approve-result";
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;
                        }
                    },
                }, $scope);
            }

            $scope.updateInventoryAll = function (res) {
                sendRequest({
                    type: 'POST',
                    url: "{{ route('positionInventoryResult.updateInventoryAll', ['id' => $object->id]) }}",
                    data: {
                        result_id: res.id,
                        inventory_all: res.inventory_all ? 1 : 0
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            }

            $scope.complete = function() {
                $scope.loading.submit = true;
                sendRequest({
                    type: 'POST',
                    url: "{{ route('positionInventoryResult.complete', ['id' => $object->id]) }}",
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('positionInventoryResult.index') }}";
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;
                        }
                    },
                }, $scope);
            }
        })
    </script>
@endsection
