@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Đơn hàng theo hãng: {{$object->code}}
@endsection

@section('content')
<div ng-controller="Order">
    <div id="summaryShow">
        @include('orders.inland_order_summary2.form')
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    @if ($object->canFirstApprove())
                    <div class="form-group">
                        <label>Ghi chú duyệt</label>
                        <textarea class="form-control" ng-model="form.first_approver_comment" rows="3"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.first_approver_comment">
                            <strong><% errors.first_approver_comment[0] %></strong>
                        </span>
                    </div>
                    @elseif ($object->canApprove())
                    <div class="form-group" ng-if="form.first_approver_comment">
                        <label><% form.first_approver.info.fullname %> duyệt</label>
                        <textarea class="form-control" ng-model="form.first_approver_comment" rows="3" disabled></textarea>
                    </div>
                    <div class="form-group">
                        <label>Ghi chú duyệt</label>
                        <textarea class="form-control" ng-model="form.approver_comment" rows="3"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.approver_comment">
                            <strong><% errors.approver_comment[0] %></strong>
                        </span>
                    </div>
                    @else
                    <div class="form-group">
                        <label><% form.first_approver.info.fullname %> duyệt</label>
                        <textarea class="form-control" ng-model="form.first_approver_comment" rows="3" disabled></textarea>
                    </div>
                    <div class="form-group">
                        <label>XNK duyệt</label>
                        <textarea class="form-control" ng-model="form.approver_comment" rows="3" disabled></textarea>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="text-right">
        @if ($object->canPrintQuotation())
        <button type="button" class="btn btn-success btn-cons" ng-click="supplierQuotationModal()">
            <i class="fa fa-print"></i>
            In yêu cầu báo giá
        </button>
        @endIf
        @if ($object->canFirstApprove())
        <button type="button" class="btn btn-success btn-cons" ng-click="firstApprove(2)" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-check"></i>
            Duyệt
        </button>
        <button type="button" class="btn btn-danger btn-cons" ng-click="firstApprove(3)" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-times"></i>
            Không duyệt
        </button>
        <a href="{{ route('inlandOrderSummary2.forFirstApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
        @elseif ($object->canApprove())
        <a class="btn btn-success btn-cons" href="{{ route('inlandBuyContract2.create') }}?summary_id={{ $object->id }}" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-check"></i>
            Lập hợp đồng
        </a>
        <button type="button" class="btn btn-success btn-cons" ng-click="searchRuleInlandBuyContract.open()" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-check"></i>
            Dùng hợp đồng nguyên tắc
        </button>
        <button type="button" class="btn btn-danger btn-cons" ng-click="reject()" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-times"></i>
            Không duyệt
        </button>
        <a href="{{ route('inlandOrderSummary2.forApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
        @else
            @if ($object->canEdit())
            <a class="btn btn-info btn-cons" href="{{ route('inlandOrderSummary2.edit', $object->id) }}">
                <i class="fa fa-pencil"></i>
                Sửa
            </a>
            @endIf
        <a href="{{ route('orderSummary2.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
        @endIf
    </div>

    <div class="modal fade" id="supplierQuotation" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">In yêu cầu báo giá</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Nhà cung cấp <span class="text-danger">(*)</span></label>
                        <select class="select2-in-modal form-control" ng-model="form.supplier_id">
                            <option value="">Chọn nhà cung cấp</option>
                            <option ng-repeat="s in suppliers" ng-value="s.id"><% s.fullname %></option>
                        </select>
                    </div>
                    <div class="form-group" ng-if="form.contacts && form.contacts.length">
                        <label class="form-label">Người liên hệ</label>
                        <select class="select2-dynamic-modal form-control" ng-model="form.contact_id">
                            <option value="">Chọn người liên hệ</option>
                            <option ng-repeat="c in form.contacts" ng-value="c.id"><% c.fullname %></option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ngôn ngữ <span class="text-danger">(*)</span></label>
                        <select class="select2-in-modal form-control" ng-model="form.lang">
                            <option ng-repeat="lang in languages"
                                ng-value="lang.id"
                                ng-selected="form.lang == lang.id">
                                <% lang.name %>
                            </option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mẫu <span class="text-danger">(*)</span></label>
                        <select class="select2-in-modal form-control" ng-model="form.export_type">
                            <option value="1">Cơ bản</option>
                            <option value="2">Nội bộ</option>
                            <option value="3">Caltex</option>
                            <option value="4">Jx</option>
                        </select>
                    </div>

                    <div class="form-group" ng-if="form.export_type == 3 || form.export_type == 4">
                        <label class="form-label">VAT</label>
                        <input type="number" class="form-control" ng-model="form.vat">
                    </div>

                    <div class="form-group" ng-if="form.export_type == 3">
                        <label class="form-label">Địa điểm giao hàng</label>
                        <input type="text" class="form-control" ng-model="form.place">
                    </div>

                    <div class="form-group" ng-if="form.export_type == 3">
                        <label class="form-label">Loại đơn hàng</label>
                        <input type="text" class="form-control" ng-model="form.order_type">
                    </div>
                </div>
                <div class="modal-footer">
                    <a class="btn btn-success" ng-if="form.supplier_id" ng-disabled="!form.lang"
                        href="javascript:void(0)" ng-click="validateLanguage(form, 'printQuotation')">
                        <i ng-if="!loading.validate" class="fa fa-print"></i>
                        <i ng-if="loading.validate" class="fa fa-spinner fa-spin"></i>
                        In
                    </a>
                    <a class="btn btn-success" ng-if="form.supplier_id" ng-disabled="!form.lang"
                        href="javascript:void(0)" ng-click="validateLanguage(form, 'exportQuotation')">
                        <i ng-if="!loading.validate" class="fa fa-print"></i>
                        <i ng-if="loading.validate" class="fa fa-spinner fa-spin"></i>
                        Xuất Excel
                    </a>
                    <a class="btn btn-success d-none" target="_blank" id="printQuotation"
                        href="{{ route('inlandOrderSummary2.printQuotation', $object->id) }}?supplier=<% form.supplier_id %>&lang=<% form.lang || 'en' %>&contact_id=<% form.contact_id || '' %>&export_type=<% form.export_type %>&vat=<% form.vat %>&place=<% form.place %>&order_type=<% form.order_type %>">
                        <i class="fa fa-print"></i>   In
                    </a>
                    <a class="btn btn-success d-none" target="_blank" id="exportQuotation"
                        href="{{ route('inlandOrderSummary2.exportQuotation', $object->id) }}?supplier=<% form.supplier_id %>&lang=<% form.lang || 'en' %>&contact_id=<% form.contact_id || '' %>&export_type=<% form.export_type %>&vat=<% form.vat %>&place=<% form.place %>&order_type=<% form.order_type %>">
                        <i class="fa fa-print"></i>   Xuất Excel
                    </a>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.InlandOrderSummaryProductCustomerDetail2')
@include('partials.classes.order.InlandOrderSummaryProductDetail2')
@include('partials.classes.order.InlandOrderSummaryProduct2')
@include('partials.classes.order.InlandOrderSummary2')
<script>
app.controller('Order', function($scope, $sce) {
    $scope.form = new InlandOrderSummary2({
        ...@json($data),
        suppliers: @json($suppliers)
    });
    $scope.loading = {};
    $scope.languages = languages;
    $scope.form.lang = 'en';
    $scope.form.export_type = '1';
    $scope.isShow = true;

    $scope.suppliers = @json($suppliers);

    $scope.supplierQuotationModal = function() {
        $scope.form.supplier_id = '';
        $('#supplierQuotation').modal('show');
        setTimeout(() => {
            $('#supplierQuotation .select2-in-modal').trigger('change');
        })
    }

    $scope.validateLanguage = function(form, action) {
        if (!form.lang) return;
        $scope.loading.validate = true;
        $.ajax({
            type: 'GET',
            url: "{{ route('inlandOrderSummary2.validateLanguage', $object->id) }}?lang=" + form.lang,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            success: function(response) {
                if (response.success) {
                    if (response.valid) document.getElementById(action).click();
                    else toastr.warning(response.message);
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.validate = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.firstApprove = function(status) {
        let data = {
            first_approver_comment: $scope.form.first_approver_comment,
            status: status
        };
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('inlandOrderSummary2.firstApprove', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inlandOrderSummary2.forFirstApprover') }}";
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

    $scope.reject = function(status) {
        let data = {
            approver_comment: $scope.form.approver_comment,
        };
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('inlandOrderSummary2.reject', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inlandOrderSummary2.forApprover') }}";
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

    $(document).ready(function() {
        $('#summaryShow').find('input, select:not(.no-disable), textarea, button').prop('disabled', true);
    })

    @include('orders.inland_order_summary2.formJs')
    $scope.updateStock($scope.form);

    $scope.searchRuleInlandBuyContract = new BaseSearchModal({
        title: "Hợp đồng nguyên tắc",
        ajax: {
            url: "{!! route('ruleInlandBuyContract.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'use';
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Số hợp đồng"},
            {data: 'created_by', title: "Người tạo"},
            {data: 'created_at', title: "Ngày tạo"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
            {
                data: 'created_by', search_type: "select", placeholder: "Người tạo",
                column_data: EMPLOYEES
            },
        ]
    }, function(obj) {
        $scope.chooseRuleInlandBuyContract(obj.id);
    })

    $scope.chooseRuleInlandBuyContract = function(id) {
        sendRequest({
            type: 'POST',
            url: "{{ route('inlandOrderSummary2.useRuleInlandBuyContract', $object->id) }}",
            data: {
                contract_id: id
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('ruleInlandBuyContract.index') }}";
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    };
})
</script>
@endsection
