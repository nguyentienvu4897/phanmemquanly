@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Đơn hàng theo hãng: {{$summary->code}}
@endsection

@section('content')
<div ng-controller="Order">
    <div id="summaryShow">
        @include('orders.order_summaries.form')
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    @if ($summary->canApprove())
                    <div class="form-group">
                        <label>Ghi chú duyệt</label>
                        <textarea class="form-control" ng-model="form.comment" rows="3"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.comment">
                            <strong><% errors.comment[0] %></strong>
                        </span>
                    </div>
                    @elseif ($summary->canSuggest())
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
                        <textarea class="form-control" ng-model="form.comment" rows="3" disabled></textarea>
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
        @if ($summary->canPrintQuotation())
        <button type="button" class="btn btn-success btn-cons" ng-click="supplierQuotationModal()">
            <i class="fa fa-print"></i>
            In yêu cầu báo giá
        </button>
        @endIf
        @if ($summary->canApprove())
        <button type="button" class="btn btn-success btn-cons" ng-click="approve(2)" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            Duyệt
        </button>
        <button type="button" class="btn btn-danger btn-cons" ng-click="approve(3)" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            Không duyệt
        </button>
        <a href="{{ route('orderSummary.forFirstApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
        @elseif ($summary->canSuggest())
        <a class="btn btn-success btn-cons" href="{{ route('buyRequest.create') }}?summary={{ $summary->id }}">
            <i class="fa fa-check"></i>
            Đề xuất đặt mua
        </a>
        <button type="button" class="btn btn-danger btn-cons" ng-click="reject()" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            Không duyệt
        </button>
        <a href="{{ route('orderSummary.forApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
        @elseif ($summary->canAnnex())
        <a class="btn btn-success btn-cons" href="{{ route('orderSummary.annex', $summary->id) }}">
            <i class="fa fa-check"></i>
            Tạo phụ lục điều chỉnh
        </a>
        <a href="{{ route('orderSummary.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
        @else
            @if ($summary->canEdit())
            <a class="btn btn-info btn-cons" href="{{ route('orderSummary.edit', $summary->id) }}">
                <i class="fa fa-pencil"></i>
                Sửa
            </a>
            @elseif ($summary->canAdjust())
            <a class="btn btn-info btn-cons" href="{{ route('orderSummary.adjust', $summary->id) }}">
                <i class="fa fa-pencil"></i>
                Điều chỉnh
            </a>
            @endIf
        <a href="{{ route('orderSummary.index') }}" class="btn btn-danger btn-cons">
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
                        </select>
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
                        href="{{ route('orderSummary.printQuotation', $summary->id) }}?supplier=<% form.supplier_id %>&lang=<% form.lang || 'en' %>&contact_id=<% form.contact_id || '' %>&export_type=<% form.export_type %>">
                        <i class="fa fa-print"></i>   In
                    </a>
                    <a class="btn btn-success d-none" target="_blank" id="exportQuotation"
                        href="{{ route('orderSummary.exportQuotation', $summary->id) }}?supplier=<% form.supplier_id %>&lang=<% form.lang || 'en' %>&contact_id=<% form.contact_id || '' %>&export_type=<% form.export_type %>">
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
@include('partials.classes.order.OrderSummaryProductCustomerDetail')
@include('partials.classes.order.OrderSummaryProductDetail')
@include('partials.classes.order.OrderSummaryProduct')
@include('partials.classes.order.OrderSummary')
<script>
app.controller('Order', function($scope, $sce) {
    $scope.form = new OrderSummary({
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
            url: "{{ route('orderSummary.validateLanguage', $summary->id) }}?lang=" + form.lang,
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

    $scope.approve = function(status) {
        let data = {
            comment: $scope.form.comment,
            status: status
        };
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('orderSummary.approve', $summary->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('orderSummary.forFirstApprover') }}";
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

    $scope.reject = function(status) {
        let data = {
            approver_comment: $scope.form.approver_comment,
        };
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('orderSummary.reject', $summary->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('orderSummary.forApprover') }}";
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

    $(document).ready(function() {
        $('#summaryShow').find('input, select:not(.no-disable), textarea, button').prop('disabled', true);
    })

    @include('orders.order_summaries.formJs')
})
</script>
@endsection
