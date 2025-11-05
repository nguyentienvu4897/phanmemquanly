@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Tạo phiếu yêu cầu xuất giữ
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.product_prepick_requests.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(6)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi duyệt
        </button>
        <a href="{{ route('productPrepickRequest.all') }}" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.ProductPrepickRequestDetail')
@include('partials.classes.warehouse.ProductPrepickRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.types = PREPICK_TYPES;
    $scope.loading = {};
    $scope.form = new ProductPrepickRequest({});

    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('contract')) {
        $scope.form.type = 1;
        $scope.form.parent.id = urlParams.get('contract');
    } else if (urlParams.get('wr_service_contract')) {
        $scope.form.type = 3;
        $scope.form.parent.id = urlParams.get('wr_service_contract');
    } else if (urlParams.get('project_contract')) {
        $scope.form.type = 4;
        $scope.form.parent.id = urlParams.get('project_contract');
    } else if (urlParams.get('contract_addition_annexe')) {
        $scope.form.type = 1;
        $scope.form.parent.id = urlParams.get('contract_addition_annexe');
    } else if (urlParams.get('firm_contract')) {
        $scope.form.type = 5;
        $scope.form.parent.id = urlParams.get('firm_contract');
    }
    getParentInfo();

    function getParentInfo() {
        if (!$scope.form.type || !$scope.form.parent || !$scope.form.parent.id) return;
        $scope.form.products = null;
        if ($scope.form.type == 1 || $scope.form.type == 2) {
            sendRequest({
                type: 'GET',
                url: "/admin/contracts/" + $scope.form.parent.id + "/getDataForWarehouseExport?type=" + $scope.form.type,
                success: function(response) {
                    if (response.success) {
                        $scope.form.parent = response.data.parent;
                        $scope.form.products = response.data.products;
                        $scope.updateStock($scope.form);
                    }
                }
            }, $scope);
        } else if ($scope.form.type == 3) {
            sendRequest({
                type: 'GET',
                url: "/admin/customer-care/warranty_repair_contracts/" + $scope.form.parent.id + "/getDataForWarehousePrepick",
                success: function(response) {
                    if (response.success) {
                        $scope.form.parent = response.data.parent;
                        $scope.form.products = response.data.products;
                        $scope.updateStock($scope.form);
                    }
                }
            }, $scope);
        } else if ($scope.form.type == 4) {
            sendRequest({
                type: 'GET',
                url: "/admin/sale/project_contracts/" + $scope.form.parent.id + "/getDataForWarehousePrepick",
                success: function(response) {
                    if (response.success) {
                        $scope.form.parent = response.data.parent;
                        $scope.form.products = response.data.products;
                        $scope.updateStock($scope.form);
                    }
                }
            }, $scope);
        } else if ($scope.form.type == 5) {
            sendRequest({
                type: 'GET',
                url: "/admin/sale/firm-contracts/" + $scope.form.parent.id + "/getDataForWarehousePrepick",
                success: function(response) {
                    if (response.success) {
                        $scope.form.parent = response.data.parent;
                        $scope.form.products = response.data.products;
                        $scope.updateStock($scope.form);
                    }
                }
            }, $scope);
        }
    }

    $scope.getParentInfo = getParentInfo;

    $scope.searchContract = new BaseSearchModal({
        title: "Hợp đồng",
        ajax: {
            url: "{!! route('contract.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'can_prepick';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'created_at', title: "Ngày lập"},
            {data: 'code', title: "Số hợp đồng"},
            {data: 'customer_id', orderable: false, title: "Khách hàng"},
            {data: 'payed_cost', title: "Tổng thanh toán"},
            {data: 'approved_date', title: "Ngày duyệt"},
            {data: 'approver', orderable: false, title: "Người duyệt"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
        ],
        in_modal: true
    }, function(obj) {
        $scope.chooseContract(obj);
    })

    $scope.chooseContract = function(parent) {
        swal({
            title: "Nếu bạn thay đổi hợp đồng các hàng hóa hiện có sẽ bị thay thế!",
            text: "Bạn có chắc chắn muốn thay đổi?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                $scope.form.parent = parent;
                getParentInfo();
                $scope.searchContract.close();
                $scope.$applyAsync();
            }
        })
    };

    $scope.searchServiceContract = new BaseSearchModal({
        title: "Hợp đồng dịch vụ",
        ajax: {
            url: "{!! route('serviceContract.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'can_prepick';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'created_at', title: "Ngày lập"},
            {data: 'code', title: "Số hợp đồng"},
            {data: 'customer_id', orderable: false, title: "Khách hàng"},
            {data: 'payed_cost', title: "Tổng thanh toán"},
            {data: 'approved_date', title: "Ngày duyệt"},
            {data: 'approver', orderable: false, title: "Người duyệt"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
        ],
        in_modal: true
    }, function(obj) {
        $scope.chooseServiceContract(obj);
    })

    $scope.chooseServiceContract = function(parent) {
        swal({
            title: "Nếu bạn thay đổi hợp đồng các hàng hóa hiện có sẽ bị thay thế!",
            text: "Bạn có chắc chắn muốn thay đổi?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                $scope.form.parent = parent;
                getParentInfo();
                $scope.searchServiceContract.close();
                $scope.$applyAsync();
            }
        })
    };

    $scope.searchProjectContract = new BaseSearchModal({
        title: "Hợp đồng dự án",
        ajax: {
            url: "{!! route('projectContracts.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'can_prepick';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'created_at', title: "Ngày lập"},
            {data: 'code', title: "Số hợp đồng"},
            {data: 'customer_id', orderable: false, title: "Khách hàng"},
            {data: 'payed_cost', title: "Tổng thanh toán"},
            {data: 'approved_date', title: "Ngày duyệt"},
            {data: 'approver', orderable: false, title: "Người duyệt"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
        ],
        in_modal: true
    }, function(obj) {
        $scope.chooseProjectContract(obj);
    })

    $scope.chooseProjectContract = function(parent) {
        swal({
            title: "Nếu bạn thay đổi hợp đồng các hàng hóa hiện có sẽ bị thay thế!",
            text: "Bạn có chắc chắn muốn thay đổi?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                $scope.form.parent = parent;
                getParentInfo();
                $scope.searchProjectContract.close();
                $scope.$applyAsync();
            }
        })
    };

    $scope.searchFirmContract = new BaseSearchModal({
        title: "Hợp đồng hãng",
        ajax: {
            url: "{!! route('firmContract.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'can_prepick';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'created_at', title: "Ngày lập"},
            {data: 'code', title: "Số hợp đồng"},
            {data: 'customer_id', orderable: false, title: "Khách hàng"},
            {data: 'total_after_vat', title: "Tổng thanh toán"},
            {data: 'approved_time', title: "Ngày duyệt"},
            {data: 'approver', orderable: false, title: "Người duyệt"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
        ],
        in_modal: true
    }, function(obj) {
        $scope.chooseFirmContract(obj);
    })

    $scope.chooseFirmContract = function(parent) {
        swal({
            title: "Nếu bạn thay đổi hợp đồng các hàng hóa hiện có sẽ bị thay thế!",
            text: "Bạn có chắc chắn muốn thay đổi?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                $scope.form.parent = parent;
                getParentInfo();
                $scope.searchFirmContract.close();
                $scope.$applyAsync();
            }
        })
    };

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
        let can_submit = true;
        let product_need_export = $scope.form.products.filter(val => val.need_export);
        product_need_export.forEach(product => {
            if (product.qty > product.in_stock) {
                can_submit = false;
            }
        });

        if (!can_submit) {
            toastr.warning('Số lượng đề nghị vượt quá số lượng có thể giữ!');
            $scope.loading.submit = false;
            return false;
        }

        $.ajax({
            type: 'POST',
            url: "{{ route('productPrepickRequest.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('productPrepickRequest.all') }}";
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

    @include('warehouse.product_prepick_requests.formJs')
    @include('partials.modals.js.locationJs')
    @include('partials.modals.js.searchCustomerJs')

})
</script>
@endsection
