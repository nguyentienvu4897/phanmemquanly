@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<style>
    tr.expand, tr.expand + tr {
        background-color: #dcf7d9;
    }
    .disabled {
        color: #ccc !important;
    }
    .quotation-area {
        border: 1px dashed green!important;
        border-radius: 4px;
    }
    .quotation-item {
        background-color: #2ecc71!important;
        color: white;
        border-radius: 4px;
    }
</style>
@endsection

@section('title')
Đơn hỏi hàng - PO: {{$object->code}}
@endsection

@section('content')
<div ng-controller="Order">

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin chung</h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_at %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Thương hiệu</label>
                                <input class="form-control" ng-value="form.brand.name" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Hãng sản xuất</label>
                                <input class="form-control" ng-value="form.manufacture_name" disabled>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.type == 2 && form.rule_contract_id">
                            <div class="form-group custom-group">
                                <label>Nhà cung cấp</label>
                                <input class="form-control" ng-value="form.supplier_name || form.supplier.fullname" disabled>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.type == 2 && form.rule_contract_id">
                            <div class="form-group custom-group">
                                <label class="form-label">Hợp đồng nguyên tắc</label>
                                    <div class="form-control">
                                        <a target="_blank" href="/admin/orders/rule_inland_buy_contracts/<% form.rule_contract_id %>/show"><% form.rule_contract_code %></a>
                                    </div>
                                    <span ng-repeat="annex in form.rule_inland_contract.annexes">
                                        <b>PL: </b>
                                        <a target="_blank" href="/admin/orders/rule_inland_buy_contracts/<% annex.id %>/show"><% annex.code %></a>
                                        &nbsp;
                                    </span>
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Tổng hợp cho luồng</label>
                                <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                    <div ng-if="!form.order_notifications || !form.order_notifications.length">Chưa chọn luồng</div>
                                    <div ng-if="form.order_notifications" ng-repeat="order_notify in form.order_notifications"
                                         class="m-1 quotation-item px-2 py-1">

                                        <a class="text-light" target="_blank" href="/admin/orders/inland_order_notification_new/<% order_notify.id %>/show">
                                            <% order_notify.employee_create.info.fullname + ' - ' + order_notify.brand.name + ' - ' + (order_notify.expired_date | date:'dd/MM/yyyy') %>
                                        </a>
                                    </div>
                                </div>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['order_notification_ids']">
                                    <strong><% errors['order_notification_ids'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Địa điểm giao hàng</label>
                                <input class="form-control" ng-model="form.delivery_address" disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Ghi chú</label>
                                <textarea type="text" class="form-control" ng-model="form.note" disabled></textarea>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-end">
                        <div class="border-checkbox-section mr-3" title="Xem chi tiết">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="expand" ng-model="form.expand">
                                <label class="border-checkbox-label m-0" for="expand">Chi tiết</label>
                            </div>
                        </div>
                        <div style="width:180px" class="mr-2">
                            <select class="form-control no-disable" ng-model="form.stock_query" ng-change="updateStock(form)">
                                <option value="">Xem tồn</option>
                                <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="w.id == form.stock_query">
                                    <% w.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-block">
                    <div class="col-md-12 p-b-15 basic-table" style="max-height: calc(100vh - 100px);">
                        <table class="table table-condensed table-bordered table-head-border">
                            <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2" class="space-normal">Hàng hóa</th>
                                    <th rowspan="2" class="space-normal">Model</th>
                                    <th rowspan="2" class="space-normal">Code đặt hàng</th>
                                    <th rowspan="2" class="space-normal">ĐVT</th>
                                    <th rowspan="2" class="space-normal">SL đặt</th>
                                    <th colspan="4" class="space-normal">Khách hàng</th>
                                    <th rowspan="2" class="space-normal" ng-if="form.type == 2 && form.rule_contract_id">Giá mua</th>
                                    <th rowspan="2" class="space-normal" ng-if="form.type == 2 && form.rule_contract_id">Thành tiền</th>
                                    <th rowspan="2" class="space-normal">SL mua tối thiểu</th>
                                    <th rowspan="2" class="space-normal">Tồn bán được</th>
                                    <th rowspan="2" class="space-normal">Tồn đang về kho</th>
                                </tr>
                                <tr>
                                    <th>Khách hàng</th>
                                    <th>SL duyệt</th>
                                    <th>SL đặt hãng</th>
                                    {{-- <th></th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="product in form.products track by $index">
                                    <td rowspan="<% product.rowspan %>" class="text-center"><% $index + 1 %></td>
                                    <td rowspan="<% product.rowspan %>" class="td-width-300">
                                        <span><b><% product.product_name %></b></span>
                                        <div><b>Mã hàng: </b><% product.product.code %></div>
                                        <div><b>Xuất xứ: </b><% product.product.origin.name %></div>
                                        <div ng-if="product.note" class="text-danger">Ghi chú: <% product.note %></div>
                                    </td>
                                    <td rowspan="<% product.rowspan %>"><span><% product.model_name %></span></td>
                                    <td rowspan="<% product.rowspan %>"><span><% product.all_barcodes %></span></td>

                                    <td rowspan="<% product.rowspan %>"><span><% product.unit_name %></span></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center">
                                        <span ng-if="product.total_qty > 0"><% product.total_qty %></span>
                                        <span ng-if="product.total_qty == 0" class="text-danger"><b>Đã hủy</b></span>
                                    </td>
                                    <td colspan="4" class="p-0"></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center" ng-if="form.type == 2 && form.rule_contract_id"><% product.price | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center" ng-if="form.type == 2 && form.rule_contract_id"><% product.amount | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center"><% product.min_buy_qty %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center"><% product.in_stock || '-' %></td>
                                    <td rowspan="<% product.rowspan %>"></td>

                                </tr>

                                <tr ng-repeat="c in product.details">
                                    <td class="v-align-middle td-width-450" ng-if="c.type == 1">
                                        <a target="_blank" href="/admin/orders/inland_order_request_new/<% c.order_request.id %>/show"><% c.order_request.code %></a>
                                        - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                        <div><b><% c.customer_code %></b></div>
                                        <div ng-if="form.expand">
                                            <div><b>Tên khách:</b> <% c.customer_name %></div>
                                            <div><b>Ngày cần:</b> <% c.date_needed | toDate | date:'dd/MM/yyyy' %></div>
                                            <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                            <div ng-if="c.note"><b>Ghi chú tạo:</b> <% c.note %></div>
                                        </div>
                                        @if ($object->canApprove())
                                        <button type="button" class="btn btn-link btn-mini d-block"
                                                ng-click="c.showNote = !c.showNote" title="<% c.comment %>">
                                            <i class="fa fa-pencil"></i> <% c.comment || "Ghi chú duyệt" %>
                                        </button>
                                        <input class="form-control" type="text" ng-if="c.showNote"
                                                ng-model="c.comment" ng-blur="c.showNote = false">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['products.' + $parent.$parent.$index + '.details.' + $parent.$index + '.customers.' + $index + '.comment'][0] %></strong>
                                        </span>
                                        @else
                                        <div ng-if="form.expand && c.comment"><b>Ghi chú duyệt:</b> <% c.comment %></div>
                                        @endif
                                    </td>
                                    <td class="v-align-middle td-width-450" ng-if="c.type == 2">
                                        <a target="_blank"
                                        href="/admin/orders/inland_order_request_new/<% c.order_request.id %>/show"><% c.order_request.code %></a>
                                        - <% c.order_request.employee_create.info.fullname %> -
                                        <% c.order_request.employee_create.info.department.code %>

                                        <div><b>Đặt tồn kho</b></div>
                                    </td>

                                    <td class="v-align-middle"><% c.qty | number %></td>

                                    @if ($object->canApprove())
                                    <td class="v-align-middle">
                                        <input type="text" class="form-control" ng-model="c.adjusted_qty" />
                                    </td>
                                    @else
                                    <td class="v-align-middle"><% c.adjusted_qty %></td>
                                    @endif
                                </tr>
                                {{-- <tr ng-repeat-end></tr> --}}
                                <tr ng-if="product.addition">
                                    <td class="v-align-middle"><b>Đặt tồn kho bổ sung</b></td>
                                    <td class="v-align-middle"></td>
                                    <td class="v-align-middle">
                                        <% product.addition %>
                                    </td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-if="!form.products || !form.products.length">
                                    <td colspan="21">
                                        Chưa có hàng hóa
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <label>Ghi chú duyệt</label>
                        <textarea class="form-control" ng-model="form.approver_comment" rows="3" {{ $object->canApprove() ? '' : 'disabled' }} ></textarea>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors.approver_comment[0] %></strong>
                        </span>
                    </div>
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
        @if ($object->canCancelApprove())
        <button type="button" class="btn btn-danger btn-cons" ng-click="cancelApprove()" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            Hủy duyệt
        </button>
        @endif
        @if ($object->canApprove())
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
        @endif
        @if ($object->canCreatePI())
            <a href="{{ route('inlandPurchaseInvoice.create', ['inland_order_summary_new_id' => $object->id]) }}" class="btn btn-primary btn-cons">
                Lập PI
            </a>
        @endif
        @if ($object->canEdit())
        <a class="btn btn-info btn-cons" href="{{ route('inlandOrderSummaryNew.edit', $object->id) }}">
            <i class="fa fa-pencil"></i>
            Sửa
        </a>
        @endIf
        <a href="{{ route('inlandOrderSummaryNew.index', ['type' => $object->type == 1 ? 'free' : 'firm']) }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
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
                        href="{{ route('inlandOrderSummaryNew.printQuotation', $object->id) }}?supplier=<% form.supplier_id %>&lang=<% form.lang || 'en' %>&contact_id=<% form.contact_id || '' %>&export_type=<% form.export_type %>">
                        <i class="fa fa-print"></i>   In
                    </a>
                    <a class="btn btn-success d-none" target="_blank" id="exportQuotation"
                        href="{{ route('inlandOrderSummaryNew.exportQuotation', $object->id) }}?supplier=<% form.supplier_id %>&lang=<% form.lang || 'en' %>&contact_id=<% form.contact_id || '' %>&export_type=<% form.export_type %>">
                        <i class="fa fa-print"></i>   Xuất Excel
                    </a>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
        </div>
    </div>

    @include('partials.modals.searchProduct')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.InlandOrderSummaryNew')
<script>
    $(document).on('show.bs.collapse', '.details', function () {
        let index = $(this).data('index');
        $("#details-cell-" + index).removeClass('d-none');
    })

    $(document).on('hidden.bs.collapse', '.details', function () {
        let index = $(this).data('index');
        $("#details-cell-" + index).addClass('d-none');
    })
</script>
<script>
app.controller('Order', function($scope, $sce) {
    $scope.form = new InlandOrderSummaryNew({
        ...@json($data),
        suppliers: @json($suppliers)
    }, {mode: 'show', scope: $scope});
    console.log($scope.form);
    $scope.loading = {};
    $scope.languages = languages;
    $scope.form.lang = 'en';
    $scope.form.export_type = '1';
    $scope.isShow = true;

    $scope.suppliers = @json($suppliers);

    $scope.validateLanguage = function(form, action) {
        if (!form.lang) return;
        $scope.loading.validate = true;
        $.ajax({
            type: 'GET',
            url: "{{ route('inlandOrderSummaryNew.validateLanguage', $object->id) }}?lang=" + form.lang,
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
        let data = $scope.form.approve_data;
        data.status = status;
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('inlandOrderSummaryNew.approve', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inlandOrderSummaryNew.index') }}?type={{$object->type == 1 ? 'free' : 'firm'}}&_type=for-approve";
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

    $scope.cancelApprove = function() {
        swal({
            title: "Hủy yêu cầu đặt hàng này",
            text: "Bạn có chắc chắn muốn thực hiện?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true,
            closeOnCancel: true
        }, function (isConfirm) {
            if (isConfirm) {
                $scope.loading.submit = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('inlandOrderSummaryNew.cancelApprove', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },

                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('inlandOrderSummaryNew.index') }}?type={{$object->type == 1 ? 'free' : 'firm'}}&_type=for-approve";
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

    }

    @include('orders.inland_order_summary_new.formJs')
    $scope.updateStock($scope.form);



    @include('partials.modals.js.searchProductJs')


})
</script>
@endsection
