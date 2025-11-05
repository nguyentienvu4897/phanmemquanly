<style>
    tr.expand,
    tr.expand+tr {
        background-color: #dcf7d9;
    }

    .quotation-area {
        border: 1px dashed green !important;
        border-radius: 4px;
    }

    .quotation-item {
        background-color: #2ecc71 !important;
        color: white;
        border-radius: 4px;
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Thương hiệu</label>
                            <input class="form-control" ng-value="form.brand.name" disabled>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Hãng sản xuất</label>
                            <input class="form-control" ng-value="form.manufacture_name" disabled>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.type == 2">
                        <div class="form-group custom-group">
                            <label>Nhà cung cấp</label>
                            <input class="form-control" ng-value="form.supplier_name || form.supplier.fullname" disabled>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="form.type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label">Hợp đồng nguyên tắc</label>
                            <div class="input-group mb-0">
                                <div class="form-control py-1">
                                    <a target="_blank" href="/admin/orders/rule_inland_buy_contracts/<% form.rule_contract_id %>/show"><% form.rule_contract_code %></a>
                                </div>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="form.ruleContractSearch()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['rule_contract_id']">
                                <strong><% errors['rule_contract_id'][0] %></strong>
                            </span>
                        </div>
                    </div>


                    <div class="col-md-5">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Tổng hợp cho luồng</label>
                            <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                <div ng-if="!form.order_notifications || !form.order_notifications.length">Chưa chọn
                                    luồng</div>
                                <div ng-if="form.order_notifications"
                                    ng-repeat="order_notify in form.order_notifications"
                                    class="m-1 quotation-item px-2 py-1">
                                    <a class="text-light" target="_blank"
                                        href="/admin/orders/inland_order_notification_new/<% order_notify.id %>/show">
                                        <% order_notify.employee_create.info.fullname + ' - ' + order_notify.brand.name + ' - ' + (order_notify.expired_date | date:'dd/MM/yyyy') %>
                                    </a>
                                    <a class="text-light" href="javascript:void(0)" title="Hủy"
                                        ng-click="form.removeOrderNotify($index)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                                <div class="m-1 quotation-item px-2 py-1">
                                    <a href="javascript:void(0)" class="text-light" title="Thêm luồng"
                                        ng-click="form.chooseOrderNotifyModal()">
                                        <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['order_notification_ids']">
                                <strong><% errors['order_notification_ids'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label>Địa điểm giao hàng</label>
                            <input class="form-control" ng-model="form.delivery_address">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label>Ghi chú</label>
                            <input class="form-control" ng-model="form.note">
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
                        <select class="form-control no-disable" ng-model="form.stock_query"
                            ng-change="updateStock(form)">
                            <option value="">Xem tồn</option>
                            <option ng-repeat="w in form.warehouses" value="<% w.id %>"
                                ng-selected="w.id == form.stock_query">
                                <% w.name %>
                            </option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="card-block">
                <div class="col-md-12 p-b-15 basic-table" style="max-height: calc(100vh - 100px);">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th rowspan="2">STT</th>
                                <th rowspan="2">Hàng hóa</th>
                                <th rowspan="2">Model</th>
                                <th rowspan="2" class="space-normal">Code đặt hàng</th>
                                <th rowspan="2" class="space-normal">ĐVT</th>
                                <th rowspan="2" class="space-normal">Tổng SL</th>
                                <th colspan="3" class="space-normal">Khách hàng</th>
                                <th rowspan="2" class="space-normal" ng-if="form.type == 2 && form.rule_contract_id">Giá mua</th>
                                <th rowspan="2" class="space-normal" ng-if="form.type == 2 && form.rule_contract_id">Thành tiền</th>
                                <th rowspan="2" class="space-normal">SL tối thiểu đặt mua</th>
                                <th rowspan="2" class="space-normal">Tồn bán được</th>
                                <th rowspan="2" class="space-normal">Tồn kho đang về</th>
                            </tr>
                            <tr>
                                <th class="td-width-425">Khách hàng</th>
                                <th class="space-normal">SL duyệt</th>
                                <th class="space-normal">SL đặt hãng <span class="text-danger">(*)</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="(pIndex, product) in form.products track by $index">
                                <td rowspan="<% product.rowspan %>" class="text-center"><% $index + 1 %></td>
                                <td rowspan="<% product.rowspan %>" style="min-width: 300px; max-width: 300px; white-space: normal;">
                                    <div><b><% product.product_name %></b></div>
                                    <div><b>Mã hàng: </b><% product.product.code %></div>
                                    <div><b>Xuất xứ: </b><% product.origin_name || product.product.origin.name %></div>
                                    <div ng-if="!isShow">
                                        <button type="button" class="btn btn-link btn-mini d-block product-note"
                                            ng-click="product.showNote = !product.showNote"
                                            title="<% product.note %>"><i class="fa fa-pencil"></i>
                                            <% product.note || "Ghi chú" %>
                                        </button>
                                        <input class="form-control" type="text" ng-if="product.showNote"
                                            ng-model="product.note" ng-blur="product.showNote = false">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['products.' + $index + '.note']">
                                            <strong><% errors['products.' + $index + '.note'][0] %></strong>
                                        </span>
                                    </div>
                                    <div ng-if="isShow && product.note" class="text-danger">Ghi chú:
                                        <% product.note %></div>
                                </td>
                                <td rowspan="<% product.rowspan %>" class="text-center"><% product.model_name %></td>
                                <td rowspan="<% product.rowspan %>" class="text-center"><% product.all_barcodes %></td>
                                <td rowspan="<% product.rowspan %>">
                                    <span ng-if="!form.is_init"><% product.unit_name %></span>
                                </td>
                                <td rowspan="<% product.rowspan %>" class="text-center">
                                    <span ng-if="product.total_qty > 0"><% product.total_qty %></span>
                                    <span ng-if="product.total_qty == 0" class="text-danger"><b>Hủy</b></span>
                                </td>
                                <td colspan="3" class="p-0"></td>
                                <td rowspan="<% product.rowspan %>" class="text-center" ng-if="form.type == 2 && form.rule_contract_id"><% product.price | number %></td>
                                <td rowspan="<% product.rowspan %>" class="text-center" ng-if="form.type == 2 && form.rule_contract_id"><% product.amount | number %></td>
                                <td rowspan="<% product.rowspan %>" class="text-center"><% product.min_buy_qty || '-' %></td>
                                <td rowspan="<% product.rowspan %>" class="text-center"><% product.in_stock || '-' %></td>
                                <td rowspan="<% product.rowspan %>">-</td>
                            </tr>

                            <tr ng-repeat="(cIndex, c) in product.details">
                                <td class="v-align-middle td-width-425" ng-if="c.type == 1">
                                    <a target="_blank"
                                        href="/admin/orders/inland_order_request_new/<% c.order_request.id %>/show"><% c.order_request.code %></a>
                                    - <% c.order_request.employee_create.info.fullname %> -
                                    <% c.order_request.employee_create.info.department.code %>
                                    <div><b><% c.customer_code || c.customer.code %></b></div>
                                    <div ng-if="form.expand">
                                        <div><b>Tên khách:</b> <% c.customer_name %></div>
                                        <div><b>Ngày cần:</b> <% c.date_needed | toDate | date:'dd/MM/yyyy' %></div>
                                        <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                    </div>

                                    <button type="button" class="btn btn-link btn-mini d-block"
                                        ng-click="c.showNote = !c.showNote" title="<% c.note %>">
                                        <i class="fa fa-pencil"></i> <% c.note || "Ghi chú tạo:" %>
                                    </button>
                                    <input class="form-control" type="text" ng-if="c.showNote" ng-model="c.note"
                                        ng-blur="c.showNote = false">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + pIndex + '.details.' + cIndex + '.note'][0] %></strong>
                                    </span>
                                </td>
                                <td class="v-align-middle" ng-if="c.type == 2">
                                    <a target="_blank"
                                    href="/admin/orders/inland_order_request_new/<% c.order_request.id %>/show"><% c.order_request.code %></a>
                                    - <% c.order_request.employee_create.info.fullname %> -
                                    <% c.order_request.employee_create.info.department.code %>

                                    <div><b>Đặt tồn kho</b></div>
                                </td>
                                <td class="v-align-middle"><% c.qty | number %></td>
                                <td class="v-align-middle">
                                    <input style="width: 80px" type="text" class="form-control" ng-model="c.adjusted_qty" />
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + pIndex + '.details.' + cIndex + '.adjusted_qty'][0] %></strong>
                                    </span>
                                </td>
                            </tr>
                            {{-- <tr ng-repeat-end></tr> --}}
                            <tr>
                                <td class="v-align-middle">
                                    <b>Đặt tồn kho bổ sung</b>
                                </td>
                                <td class="v-align-middle"></td>
                                <td class="v-align-middle">
                                    <input type="text" class="form-control" ng-model="product.addition" />
                                </td>
                            </tr>
                            <tr ng-repeat-end></tr>
                            <tr ng-if="!form.products || !form.products.length">
                                <td colspan="15">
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
<script>
    $(document).on('show.bs.collapse', '.details', function() {
        let index = $(this).data('index');
        $("#details-cell-" + index).removeClass('d-none');
    })

    $(document).on('hidden.bs.collapse', '.details', function() {
        let index = $(this).data('index');
        $("#details-cell-" + index).addClass('d-none');
    })
</script>
