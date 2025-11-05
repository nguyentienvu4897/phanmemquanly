@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Sửa khai báo tồn đầu kỳ
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                {{-- <div class="card-header">
                    <h4>Chi tiết</h4>
                </div> --}}
                <div class="card-block collapse show" id="filter">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Hàng hóa</label>
                                <input type="text" class="form-control" placeholder="Hàng hóa..."
                                    value="<% form.product.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Đơn vị</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2" ng-model="form.unit_id">
                                    <option value="" ng-selected="!form.unit_id">Chọn đơn vị</option>
                                    <option ng-repeat="u in form.units" value="<% u.unit_id %>" ng-selected="form.unit_id == u.unit_id">
                                        <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['unit_id'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kho</label>
                                <input class="form-control" ng-value="form.accounting_warehouse.name" disabled>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Số lượng</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="number" step=".01" ng-model="form.qty">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['qty'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Giá trị tồn</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" ng-model="form.total_price">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['total_price'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Cập nhật
        </button>
        <a href="{{ route('beginningAccountingStock.index') }}" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.BeginningAccountingStockAccWarehouse')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new BeginningAccountingStockAccWarehouse(@json($data), {});

    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            url: "{{ route('beginningAccountingStock.update', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('beginningAccountingStock.index') }}";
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
