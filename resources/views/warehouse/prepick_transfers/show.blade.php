@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Điều chuyển hàng giữ
@endsection

@section('content')
<div ng-controller="Warehouse">
<div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.employee_create.info.fullname %> - <% form.created_at | toDate | date:'dd/MM/yyyy' %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Hàng hóa</label>
                            <input type="text" class="form-control" value="<% form.product.code %> - <% form.product.name %>" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Kho</label>
                            <input type="text" class="form-control" value="<% form.warehouse.name %>" disabled>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note" disabled>
                        </div>
                    </div>
                    <div class="col-md-12" ng-if="form.comment">
                        <div class="form-group">
                            <label>Ghi chú duyệt</label>
                            <textarea rows="3" class="form-control" ng-model="form.comment" disabled></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6 px-2">
                        <div class="border h-100 px-3 py-2">
                            <div class="form-group">
                                <label>Chuyển từ</label>
                                <input type="text" class="form-control" value="<% form.from_employee.info.fullname %>" disabled>
                            </div>
                            <div class="form-group">
                                <label>Khách hàng</label>
                                <input type="text" class="form-control" disabled
                                    value="<% form.from_customer.fullname %>">
                            </div>
                            <div class="form-group">
                                <label>Số lượng chuyển</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" ng-value="form.qty | number" disabled>
                                    <span class="input-group-addon"><% form.unit.name %></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 px-2">
                        <div class="border h-100 px-3 py-2">
                            <div class="form-group">
                                <label>Chuyển đến</label>
                                <input type="text" class="form-control" value="<% form.to_employee.info.fullname %>" disabled>
                            </div>
                            <div class="form-group">
                                <label>Khách hàng</label>
                                <input type="text" class="form-control" value="<% form.to_customer.fullname %>" disabled>
                            </div>
                            <div class="form-group">
                                <label>Thời hạn giữ</label>
                                <input class="form-control" type="text" ng-value="form.expire_date | date:'dd/MM/yyyy'" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if ($object->canApprove())
    <div class="card">
        <div class="card-header d-flex">
            <h4>Ghi chú duyệt</h4>
        </div>
        <div class="card-block">
            <div class="form-group">
                <textarea class="form-control" rows="3" ng-model="comment"></textarea>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['comment'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
    @endIf
    <hr>
    <div class="text-right">
        @if ($object->canApprove())
        <a class="btn btn-danger btn-cons" href="javascript:void(0)" ng-click="deny()" ng-disabled="loading.approve">
            <i ng-if="loading.approve" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.approve" class="fa fa-times"></i>
            Không duyệt
        </a>
        <a class="btn btn-success btn-cons" href="javascript:void(0)" ng-click="approve()" ng-disabled="loading.approve">
            <i ng-if="loading.approve" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.approve" class="fa fa-check"></i>
            Duyệt
        </a>
        @endIf
        <a href="{{ route('prepickTransfer.index') }}" class="btn btn-danger btn-cons">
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
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = @json($data);

    $scope.deny = function() {
        $scope.loading.approve = true;
        $.ajax({
            type: 'GET',
            url: "{{ route('prepickTransfer.deny', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('prepickTransfer.forAccounting') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.approve = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.approve = function() {
        $scope.loading.approve = true;
        $.ajax({
            type: 'GET',
            url: "{{ route('prepickTransfer.approve', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('prepickTransfer.forAccounting') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.approve = false;
                $scope.$applyAsync();
            }
        });
    }
})
</script>
@endsection
