@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Hợp đồng mua hàng {{ $contract->code }}
@endsection

@section('content')
<div ng-controller="Order">
    <div class="row">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin chung</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Ngày tạo</label>
                                <input class="form-control" value="<% form.created_at %>" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Người tạo</label>
                                <input class="form-control" ng-value="form.creator" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Dựa trên đề xuất </label>
                                <div class="form-control">
                                    <a href="/admin/orders/buy_requests/<% form.parent.id %>/show"><% form.parent.code %></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Nhà cung cấp</label>
                                <input class="form-control" value="<% form.supplier_name %>" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Số điện thoại</label>
                                <input class="form-control" value="<% form.supplier_mobile %>" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Fax</label>
                                <input class="form-control" value="<% form.supplier_fax %>" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4" ng-if="form.supplier_type == 2 || form.supplier_type == 3">
                            <div class="form-group">
                                <label class="form-label">Người đại diện</label>
                                <input class="form-control" ng-model="form.deputy_name" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4" ng-if="form.supplier_type == 2 || form.supplier_type == 3">
                            <div class="form-group">
                                <label class="form-label">Chức vụ</label>
                                <input class="form-control" ng-model="form.deputy_role" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4" ng-if="form.supplier_type == 2 || form.supplier_type == 3">
                            <div class="form-group">
                                <label class="form-label">MST</label>
                                <input class="form-control" value="<% form.supplier_tax_code %>" type="text" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="row" ng-if="form.type == 2">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Loại hợp đồng</label>
                                <input class="form-control" value="Phụ lục bổ sung" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Hợp đồng gốc</label>
                                <div class="form-control">
                                    <a href="/admin/orders/buy_contracts/<% form.parent_contract.id %>/show"><% form.parent_contract.code %></a>
                                </div>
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
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#tab1ListProduct"
                            role="tab" aria-expanded="true">Hàng hóa</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#chi_phi"
                            role="tab" aria-expanded="false">Chi phí</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab1ThanhToan"
                                role="tab" aria-expanded="false">
                                Điều khoản thanh toán
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="tab1ListProduct">
                            <table class="table table-hover table-condensed table-bordered table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th style="width: 300px">Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Code đặt hàng</th>
                                    <th>HS Code</th>
                                    <th>ĐVT</th>
                                    <th>SL lập hợp đồng</th>
                                    <th>Đơn giá (<% form.currency %>)</th>
                                    <th>Thành tiền</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.products track by $index">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td><% product.product_name %></td>
                                        <td><% product.model_name %></td>
                                        <td><% product.all_barcodes %></td>
                                        <td><% product.hs_code %></td>
                                        <td><% product.unit_name %></td>
                                        <td><% product.qty | number %></td>
                                        <td><% product.supplier_price %></td>
                                        <td><% product.total_amount | number %></td>
                                    </tr>
                                    <tr ng-if="!form.products || !form.products.length">
                                        <td colspan="7">
                                            Chưa có hàng hóa
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="chi_phi">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Chi phí</th>
                                    <th>Giá trị</th>
                                    <th>File đính kèm</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.costs">
                                        <td><% $index + 1 %></td>
                                        <td><% cost.name %></td>
                                        <td><% cost.value %></td>
                                        <td style="width: 150px">
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="document-item">
                                                    <a href="<% cost.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                    <a href="<% cost.attachment %>" target="_blank" class="mt-1">File</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.costs.length">
                                        <td colspan="4">Không có chi phí</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="tab1ThanhToan">
                            <table
                                class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th class="text-center v-align-middle">STT</th>
                                    <th class="text-center v-align-middle">
                                        % thanh toán
                                    </th>
                                    <th class="text-center v-align-middle">
                                        Số tiền thanh toán
                                    </th>
                                    <th class="text-center v-align-middle">
                                        Hình thức thanh toán
                                    </th>
                                    <th class="text-center v-align-middle">
                                        Ghi chú
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="item in form.payments">
                                    <td class="v-align-middle text-center"><% $index + 1 %></td>
                                    <td class="v-align-middle"><% item.percent %></td>
                                    <td class="v-align-middle"><% item.amount %></td>
                                    <td class="v-align-middle"><% item.payment_method %></td>
                                    <td class="v-align-middle"><% item.note %></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin thanh toán</h4>
                </div>
                <div class="card-block" ng-cloak>
                <div class="row">
                    <div class="offset-md-6 col-md-3 text-right">
                        Thành tiền <% form.currency ? '(' + form.currency + ')' : '' %>
                    </div>
                    <div class="col-md-3 p-b-10">
                        <input class="form-control text-right" value="<% form.total_product_cost | number %>" type="text"
                            disabled>
                    </div>
                </div>
                <div class="row" ng-repeat="cost in form.costs">
                    <div class="offset-md-6 col-md-3 text-right">
                        <% cost.name %> <% form.currency ? '(' + form.currency + ')' : '' %>
                    </div>
                    <div class="col-md-3 p-b-10">
                        <input class="form-control text-right" value="<% cost.value | number %>" type="text"
                            disabled>
                    </div>
                </div>
                    <div class="row">
                        <div class="offset-md-6 col-md-3 text-right">
                            Tổng thanh toán <% form.currency ? '(' + form.currency + ')' : '' %>
                        </div>
                        <div class="col-md-3 p-b-10">
                            <input class="form-control text-right" value="<% form.payed_cost | number %>"
                                type="text" disabled>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-header">
                    <h4>Tài khoản nhà cung cấp</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <label class="form-label">Số tài khoản</label>
                        <input class="form-control" ng-model="form.account_number" type="text" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tên tài khoản</label>
                        <input class="form-control" ng-model="form.account_name" type="text" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ngân hàng</label>
                        <input class="form-control" ng-model="form.bank_name" type="text" disabled>
                    </div>
                    <div class="form-group" ng-if="form.supplier_type != 3">
                        <label class="form-label">Tỉnh/TP</label>
                        <select class="form-control select2" ng-model="form.bank_province_id" disabled>
                            <option value="" ng-selected="!form.bank_province_id">Chọn Tỉnh/TP</option>
                            <option ng-repeat="province in provinces track by $index"
                                    ng-selected="form.bank_province_id == province.id"
                                    ng-value="province.id"><% province.name %>
                            </option>
                        </select>
                    </div>
                    <div class="form-group" ng-if="form.supplier_type != 3">
                        <label class="form-label">Chi nhánh</label>
                        <input class="form-control" ng-model="form.bank_branch" type="text" disabled>
                    </div>
                    <div class="form-group" ng-if="form.supplier_type == 3">
                        <label class="form-label">Swift Code</label>
                        <input class="form-control" ng-model="form.swift_code" type="text" disabled>
                    </div>
                    <div class="form-group" ng-if="form.supplier_type == 3">
                        <label class="form-label">BIC Code</label>
                        <input class="form-control" ng-model="form.bic_code" type="text" disabled>
                    </div>
                    <div class="form-group" ng-if="form.supplier_type == 3">
                        <label class="form-label">IBAN Number</label>
                        <input class="form-control" ng-model="form.iban" type="text" disabled>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Tài khoản công ty</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <label class="form-label">Tài khoản</label>
                        <select class="form-control select2" ng-model="form.company_account_id" disabled>
                            <option value="" ng-selected="!form.company_account_id">Chọn tài khoản</option>
                            <option ng-repeat="acc in accounts" value="<% acc.id %>" ng-selected="form.company_account_id == acc.id">
                                <% acc.account_number %> tại <% acc.bank_name %> chi nhánh <% acc.bank_branch %>
                            </option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="card" ng-if="form.status == 1">
                <div class="card-header">
                    <h4>Duyệt hợp đồng</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Người duyệt</label>
                                <input type="text" class="form-control" placeholder="Người duyệt..."
                                    ng-value="form.approver.info.fullname || form.approver.name" disabled>
                            </div>
                            <div class="form-group" ng-if="form.approver && form.approver.id">
                                <label class="form-label">Chức vụ</label>
                                <input type="text" class="form-control" ng-value="form.approver_role" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    @if ($contract->canApprove())
                    <textarea class="form-control" rows="3" ng-model="form.comment"></textarea>
                    <span class="invalid-feedback d-block" role="alert"
                        ng-if="errors && errors['comment']">
                        <strong><% errors['comment'][0] %></strong>
                    </span>
                    @else
                    <textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
                    @endIf
                </div>
            </div>
        </div>
    </div>

    <hr>
    <div class="text-right">
        <a href="{{ route('buyContract.print', $contract->id) }}" target="_blank" class="btn btn-info btn-cons">
            <i class="fa fa-print"></i> Xem mẫu in
        </a>
        @if ($contract->canApprove())
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="approve(1)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt
        </button>
        <button class="btn btn-danger btn-cons" ng-disabled="loading.submit" ng-click="approve(3)">
            <i ng-if="!loading.submit" class="fa fa-times"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Không duyệt
        </button>
        <a href="{{ route('buyContract.forApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
        @else
            @if ($contract->canCreateProductArrivedNotify())
            <a href="{{ route('productArrivedNotify.create') }}?contract={{ $contract->id }}" class="btn btn-success btn-cons">
                <i class="fa fa-file-o"></i> Tạo phiếu báo hàng về
            </a>
            @endIf
            @if ($contract->canEdit())
            <a href="{{ route('buyContract.edit', $contract->id) }}" class="btn btn-info btn-cons">
                <i class="fa fa-pencil"></i> Sửa
            </a>
            @endIf
        <a href="{{ route('buyContract.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
        @endIf
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('partials.classes.order.BuyContractPayment')
@include('partials.classes.order.BuyContractProduct')
@include('partials.classes.order.BuyContract')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new BuyContract(@json($contract));
    $scope.loading = {};
    $scope.provinces = @json($provinces);
    $scope.accounts = @json($accounts);

    $scope.approve = function(status) {
        $scope.loading.submit = true;
        let data = {
            status: status,
            comment: $scope.form.comment
        };
        $.ajax({
            type: 'POST',
            url: "{{ route('buyContract.approve', $contract->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('buyContract.forApprover') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function(err) {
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
