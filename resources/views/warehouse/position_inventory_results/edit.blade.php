@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
Kiểm kê theo vị trí: {{ $object->code }}
@endsection

@section('content')
    <div ng-controller="Warehouse">
        @include('warehouse.position_inventory_results.form')
        <hr>
        <div class="text-right">
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu & Gửi
            </button>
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
    @include('partials.classes.warehouse.InventoryDetailHandle')
    @include('partials.classes.warehouse.PositionInventoryItemProductDetailResult')
    @include('partials.classes.warehouse.PositionInventoryItemProductDetail')
    @include('partials.classes.warehouse.PositionInventoryItemProductCompany')
    @include('partials.classes.warehouse.PositionInventoryItemProduct')
    @include('partials.classes.warehouse.PositionInventoryItem')
    @include('partials.classes.warehouse.PositionInventoryMember')
    @include('partials.classes.warehouse.PositionInventory')
    <script>
        app.controller('Warehouse', function($scope, $http, $location, $sce) {
            $scope.form = new PositionInventory({...@json($data), is_result: true}, {mode: 'edit', scope: $scope});
            $scope.syncDataEdit = true;
            $scope.dataEdit = @json($data);
            @include('warehouse.position_inventory_results.formJs')

            $scope.filter();

            $scope.submit = function(status) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.status = status;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('positionInventoryResult.update', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: JSON.stringify(data),
                    contentType: "application/json; charset=utf-8",
                    dataType: "json",
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('positionInventoryResult.index') }}?type=all";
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
        })
    </script>
@endsection
