@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Tạo phiếu hủy hàng giữ
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.accounting_prepick_cancel.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit || !form.can_submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt
        </button>
        <a href="{{ route('prepickCancel.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>

    <style>
        #search-request-table_filter {
            display: none;
        }
    </style>
    <div class="modal fade" id="searchPrepickCancelRequest" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 id="searchEmployeeLabel" class="semi-bold">Phiếu yêu cầu hủy hàng giữ</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <select class="select2-in-modal form-control"
                                ng-model="searchRequestQuery.created_by">
                                <option value="">Người lập</option>
                                <option ng-repeat="employee in employees" value="<% employee.id %>"><% employee.name %></option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input class="form-control" placeholder="Mã phiếu" type="text"
                                ng-model="searchRequestQuery.code">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-primary h-100" ng-click="searchRequest()">
                                <i class="fa fa-search"></i> Tìm kiếm
                            </button>
                        </div>
                    </div>
                    <table class="table table-bordered no-more-tables table-head-border" id="search-prepick-cancel-request-table">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Mã phiếu</th>
                                <th>Người lập</th>
                                <th>Ngày lập</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                        Đóng</button>
                </div>
            </div>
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
@include('partials.classes.warehouse.AccountingPrepickCancelDetail')
@include('partials.classes.warehouse.AccountingPrepickCancelDetailCustomer')
@include('partials.classes.warehouse.AccountingPrepickCancel')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.loading = {};
    $scope.form = new AccountingPrepickCancel({
    });

    @include('warehouse.accounting_prepick_cancel.formJs')

    $scope.searchRequestQuery = {
        code: "",
        created_by: "",
    };

    $scope.employees = @json(\App\Employee::getEmployeeActive());

    $scope.getEmployees = function() {
        return $scope.employees;
    }

    $scope.changeEmployee = function (product) {
        console.log(product)
        sendRequest({
            type: 'GET',
            url: '{{route('product.getCustomerPrepickByEmployee')}}',
            data: {
                product_id: product.product_id,
                employee_id: product.employee_id
            },
            success: function(response) {
                if (response.success) {
                    product.customers = response.data
                }
            }
        }, $scope);
    }

    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            url: "{{ route('accountingPrepickCancel.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('accountingPrepickCancel.index') }}";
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

})
</script>
@endsection
