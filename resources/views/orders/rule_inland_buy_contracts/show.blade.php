@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Hợp đồng nguyên tắc mua hàng trong nước theo hãng {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Order">
    <div class="row">
        <div class="col-md-12">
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
                        <div class="col-md-4" ng-if="form.type == 2">
                            <div class="form-group">
                                <label class="form-label">Phụ lục cho hợp đồng</label>
                                <div class="form-control">
                                    <a href="/admin/orders/rule_inland_buy_contracts/<% form.parent_contract_id %>/show" target="_blank">
                                        <% form.parent.code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Nhà cung cấp</label>
                                <select class="form-control select2" ng-model="form.supplier_id" disabled>
                                    <option value="">Chọn nhà cung cấp</option>
                                    <option ng-repeat="s in form.suppliers" value="<% s.id %>" ng-selected="s.id == form.supplier_id">
                                        <% s.fullname %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4" ng-if="form.supplier.type == 1">
                            <div class="form-group">
                                <label class="form-label">CMT</label>
                                <input class="form-control" value="<% form.supplier.identity_card_number %>" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4" ng-if="form.supplier.type == 2 || form.supplier.type == 3">
                            <div class="form-group">
                                <label class="form-label">MST</label>
                                <input class="form-control" value="<% form.supplier.tax_code %>" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Địa chỉ</label>
                                <input class="form-control" value="<% form.supplier.address_text %>" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Số điện thoại</label>
                                <input class="form-control" value="<% form.supplier.mobile %>" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Fax</label>
                                <input class="form-control" value="<% form.supplier.fax %>" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4" ng-if="form.supplier.type == 2 || form.supplier.type == 3">
                            <div class="form-group">
                                <label class="form-label">Người đại diện</label>
                                <input class="form-control" ng-model="form.deputy_name" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4" ng-if="form.supplier.type == 2 || form.supplier.type == 3">
                            <div class="form-group">
                                <label class="form-label">Chức vụ</label>
                                <input class="form-control" ng-model="form.deputy_role" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <hr>
                            <div class="form-group">
                                <label>File đính kèm: </label>
                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in form.documents">
                                        <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4>Tài khoản</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-4" ng-if="form.supplier.type != 3">
                            <div class="form-group">
                                <label class="form-label">Số tài khoản</label>
                                <input class="form-control" ng-model="form.account_number" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4" ng-if="form.supplier.type != 3">
                            <div class="form-group">
                                <label class="form-label">Tên tài khoản</label>
                                <input class="form-control" ng-model="form.account_name" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4" ng-if="form.supplier.type != 3">
                            <div class="form-group">
                                <label class="form-label">Ngân hàng</label>
                                <input class="form-control" ng-model="form.bank_name" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4" ng-if="form.supplier.type != 3 && form.bank_province_id">
                            <div class="form-group">
                                <label class="form-label">Tỉnh/TP</label>
                                <select class="form-control select2" ng-model="form.bank_province_id" disabled>
                                    <option value="" ng-selected="!form.bank_province_id">Chọn Tỉnh/TP</option>
                                    <option ng-repeat="province in provinces track by $index"
                                            ng-selected="form.bank_province_id == province.id"
                                            ng-value="province.id"><% province.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4" ng-if="form.supplier.type != 3">
                            <div class="form-group">
                                <label class="form-label">Chi nhánh</label>
                                <input class="form-control" ng-model="form.bank_branch" type="text" disabled>
                            </div>
                        </div>
                        <div ng-if="form.supplier.type == 3" class="col-md-4">
                            <div class="form-group" ng-if="form.supplier_type == 3">
                                <label class="form-label">Swift Code</label>
                                <input class="form-control" ng-model="form.swift_code" type="text" disabled>
                            </div>
                        </div>
                        <div ng-if="form.supplier.type == 3" class="col-md-4">
                            <div class="form-group" ng-if="form.supplier_type == 3">
                                <label class="form-label">BIC Code</label>
                                <input class="form-control" ng-model="form.bic_code" type="text" disabled>
                            </div>
                        </div>
                        <div ng-if="form.supplier.type == 3" class="col-md-4">
                            <div class="form-group" ng-if="form.supplier_type == 3">
                                <label class="form-label">IBAN Number</label>
                                <input class="form-control" ng-model="form.iban" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Tài khoản công ty</label>
                                <select class="form-control select2" ng-model="form.company_account_id" disabled>
                                    <option value="" ng-selected="!form.company_account_id">Chọn tài khoản</option>
                                    <option ng-repeat="acc in accounts" value="<% acc.id %>" ng-selected="form.company_account_id == acc.id">
                                        <% acc.account_number %> tại <% acc.bank_name %> chi nhánh <% acc.bank_branch %>
                                    </option>
                                </select>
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
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true">
                                <% form.type == 1 ? 'Chi tiết hợp đồng' : 'Thay đổi hàng hóa' %>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <div class="table-responsive">
                                <table class="table table-hover table-condensed table-bordered table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th style="width: 300px">Tên hàng hóa</th>
                                            <th>Mã</th>
                                            <th>Model</th>
                                            <th>ĐVT</th>
                                            <th>SL</th>
                                            <th>Đơn giá</th>
                                            <th>Giảm giá (%) </th>
                                            <th>Đơn giá sau giảm</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.products track by $index">
                                            <td class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td>
                                                <div><% product.product_name %></div>
                                                <div ng-if="product.note"><b>Ghi chú: </b><% product.note %></div>
                                            </td>
                                            <td><% product.code %></td>
                                            <td><% product.model_name %></td>
                                            <td><% product.unit_name %></td>
                                            <td class="text-center">1</td>
                                            <td class="text-right">
                                                <% product.supplier_price %>
                                            </td>
                                            <td class="text-right">
                                                <% product.discount_percent %>
                                            </td>
                                            <td class="text-right">
                                                <% product.price_after_discount | number %>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin thanh toán</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="offset-md-6 col-md-3 text-right">
                            VAT (%)
                        </div>
                        <div class="col-md-3 p-b-10">
                            <input class="form-control text-right" ng-model="form.vat_percent" type="text" disabled>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card" ng-if="form.status == 1">
                <div class="card-header">
                    <h4>Duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Người duyệt</label>
                                <input type="text" class="form-control" placeholder="Người duyệt..."
                                    ng-value="form.approver.info.fullname" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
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
                    <div class="form-group">
                        @if ($object->canApprove())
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
    </div>

    <hr>
    <div class="text-right">
        @if ($object->canApprove())
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="approve(1)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt
        </button>
        <button class="btn btn-danger btn-cons" ng-disabled="loading.submit" ng-click="approve(3)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Không duyệt
        </button>
        <a href="{{ route('ruleInlandBuyContract.forApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
        @else
            @if ($object->canEdit())
            <a href="{{ route('ruleInlandBuyContract.edit', $object->id) }}" class="btn btn-info btn-cons">
                <i class="fa fa-pencil"></i> Sửa
            </a>
            @endIf
        <a href="{{ route('ruleInlandBuyContract.index') }}?type=all" class="btn btn-danger btn-cons">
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
@include('partials.classes.order.RuleInlandBuyContractProduct')
@include('partials.classes.order.RuleInlandBuyContract')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new RuleInlandBuyContract(@json($object));
    $scope.loading = {};
    $scope.provinces = @json($provinces);
    $scope.accounts = @json($accounts);
    $scope.getFileName = getFileName;

    $scope.approve = function(status) {
        $scope.loading.submit = true;
        let data = {
            status: status,
            comment: $scope.form.comment
        };
        $.ajax({
            type: 'POST',
            url: "{{ route('ruleInlandBuyContract.approve', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('ruleInlandBuyContract.forApprover') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                    $scope.loading.submit = false;

                }
            },
            error: function(err) {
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
