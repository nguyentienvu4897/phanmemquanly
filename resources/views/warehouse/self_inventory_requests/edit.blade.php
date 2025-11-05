@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Kế hoạch kiểm kê hàng hóa: {{$object->code}}
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.self_inventory_requests.form')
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
            Lưu & gửi
        </button>
        <a href="{{ route('selfInventoryRequest.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
    @include('partials.modals.searchProduct')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('warehouse.self_inventory_requests.partials.SelfInventoryRequestProductAccountingWarehouse')
@include('warehouse.self_inventory_requests.partials.SelfInventoryRequestProduct')
@include('warehouse.self_inventory_requests.partials.SelfInventoryRequestMember')
@include('warehouse.self_inventory_requests.partials.SelfInventoryRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    let data = @json($data);
    data.warehouses = data.warehouses.map(val => val.id);
    $scope.form = new SelfInventoryRequest(@json($data), {mode: 'edit', scope: $scope});

    @include('partials.modals.js.searchProductJs')
    @include('warehouse.self_inventory_requests.formJs')

    $scope.submit = function(status = 3) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        $.ajax({
            type: 'POST',
            url: "{{ route('selfInventoryRequest.update', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('selfInventoryRequest.index') }}?type=all";
                } else {
                    $scope.errors = response.errors;
                    if (typeof response.message === 'object' && response.message != null) {
                        $scope.results = response.message;
                        $('#messageError').modal('show');
                    } else {
                        toastr.warning(response.message);
                    }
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
