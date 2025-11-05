@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Tạo phiếu xuất giữ
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.warehouse_prepick_requests.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        {{-- <button ng-if="switch" type="button" class="btn btn-success btn-cons" ng-click="submit(4)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Chuyển duyệt
        </button> --}}
        <button ng-if="!switch" type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt giữ hàng
        </button>
        <button ng-if="!switch" type="button" class="btn btn-danger btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Không duyệt
        </button>
        <a href="{{ route('warehousePrepickRequest.all') }}" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.WarehousePrepickRequestDetail')
@include('partials.classes.warehouse.WarehousePrepickRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.loading = {};
    $scope.types = PREPICK_TYPES;
    $scope.form = new WarehousePrepickRequest({}, { mode: 'create', scope: $scope});

    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('product_prepick_request_id')) {
        $scope.form.type = 1;
        $scope.form.parent.id = urlParams.get('product_prepick_request_id');
    }

    getParentInfo();

    function getParentInfo() {
        if (!$scope.form.parent || !$scope.form.parent.id) return;
        $scope.form.products = null;
        if ($scope.form.type == 1) {
            sendRequest({
                type: 'GET',
                url: "/admin/warehouse/product_prepick_requests/" + $scope.form.parent.id + "/getDataForWarehousePrepickRequest",
                success: function(response) {
                    if (response.success) {
                        $scope.form.parent = response.data;
                        // $scope.switch = $scope.form.parent.switch;
                        $("#searchRequest").modal('hide');
                        $scope.updateStock($scope.form);
                    }
                }
            }, $scope);
        }
    }

    $scope.clearParent = function() {
        $scope.form.clearParent();
    };

    $scope.submit = function(status = 3) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('warehousePrepickRequest.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('warehousePrepickRequest.all') }}";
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



    $scope.chooseRequest = function(id) {
        $scope.form.type = 1;
        $scope.form.parent.id = id;
        getParentInfo();
    };

    $scope.searchProductPrepickRequest = new BaseSearchModal({
        title: "Phiếu yêu cầu xuất giữ",
        ajax: {
            url: "{!! route('productPrepickRequest.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'accounting';
                d.status = 2;
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Mã phiếu"},
            {data: 'created_by', title: "Người tạo"},
            {data: 'created_at', title: "Ngày tạo"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
            {
                data: 'created_by', search_type: "select", placeholder: "Người tạo",
                column_data: EMPLOYEES
            },
        ]
    }, function(obj) {
        $scope.chooseRequest(obj.id);
    })

    @include('warehouse.warehouse_prepick_requests.formJs')
})
</script>
@endsection
