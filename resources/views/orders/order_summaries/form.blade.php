<style>
    tr.expand, tr.expand + tr {
        background-color: #dcf7d9;
    }
</style>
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
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Thương hiệu</label>
                            <input class="form-control" ng-value="form.brand.name" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            Tổng hợp từ các yêu cầu
                            <div class="form-control">
                                <span ng-repeat="req in form.notification.requests" class="mr-2">
                                    <a target="_blank" href="/admin/orders/order_requests/<% req.id %>/show"><% req.code %></a>
                                </span>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Người duyệt</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người duyệt..."
                                    ng-value="form.first_approver.info.fullname || form.first_approver.name" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                        ng-click="searchEmployeeModal('Duyệt đơn hỏi hàng - PO')">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['first_approver_id']">
                                <strong><% errors['first_approver_id'][0] %></strong>
                            </span>
                        </div>
                    </div> -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Người tiếp nhận <span class="text-danger">(*)</span></label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người tiếp nhận..."
                                    ng-value="form.approver.info.fullname || form.approver.name" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchEmployeeModal()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.approver_id">
                                <strong><% errors.approver_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Ghi chú</label>
                            <input class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.note">
                                <strong><% errors.note[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header d-flex">
                <h4>Chi tiết</h4>
                <div style="width:180px" class="ml-auto mr-2">
                    <select class="form-control no-disable" ng-model="form.stock_query" ng-change="updateStock(form)">
                        <option value="">Xem tồn</option>
                        <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="w.id == form.stock_query">
                            <% w.name %>
                        </option>
                    </select>
                </div>
            </div>
            <div class="card-block">
                <table class="table table-condensed table-bordered table-head-border">
                    <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Tên hàng hóa</th>
                            <th rowspan="2">Model</th>
                            <th rowspan="2">Code đặt hàng</th>
                            <th rowspan="2">ĐVT</th>
                            <th rowspan="2">SL tồn</th>
                            <th rowspan="2">SL đặt</th>
                            <th rowspan="2">SL bổ sung</th>
                            <th rowspan="2">SL giảm</th>
                            <th colspan="3" style="width: 500px">Chi tiết</th>
                            <th rowspan="2">Tổng cộng</th>
                        </tr>
                        <tr>
                            <th>Yêu cầu</th>
                            <th>SL yêu cầu</th>
                            <th>Giảm</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat-start="product in form.products track by $index">
                            <td rowspan="<% product.rowspan %>" class="text-center"><% $index + 1 %></td>
                            <td rowspan="<% product.rowspan %>">
                                <span ng-if="!form.is_init"><% product.product_name %></span>
                                <div ng-if="form.is_init">
                                    <button ng-if="!product.english_name && !product.update_product" class="btn btn-link p-0 text-danger"
                                        ng-click="product.update_product = !product.update_product">
                                        <% product.product_name %>
                                    </button>
                                    <input class="form-control" ng-model="product.update_english_name"
                                        ng-if="!product.english_name && product.update_product"
                                        placeholder="Tên hàng tiếng Anh" ng-blur="updateEnglishProduct(product)">
                                    <span ng-if="product.english_name"><% product.product_name %></span>
                                </div>
                                <div ng-if="!isShow">
                                    <button type="button" class="btn btn-link btn-mini d-block product-note"
                                        ng-click="product.showNote = !product.showNote" title="<% product.note %>"><i
                                            class="fa fa-pencil"></i> <% product.note || "Ghi chú" %>
                                    </button>
                                    <input class="form-control" type="text" ng-if="product.showNote"
                                        ng-model="product.note" ng-blur="product.showNote = false">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['products.' + $index + '.note']">
                                        <strong><% errors['products.' + $index + '.note'][0] %></strong>
                                    </span>
                                </div>
                                <div ng-if="isShow && product.note" class="text-danger">Ghi chú: <% product.note %></div>
                            </td>
                            <td rowspan="<% product.rowspan %>"><% product.model_name %></td>
                            <td rowspan="<% product.rowspan %>"><% product.all_barcodes %></td>
                            <td rowspan="<% product.rowspan %>">
                                <span ng-if="!form.is_init"><% product.unit_name %></span>
                                <div ng-if="form.is_init">
                                    <button ng-if="!product.english_unit_name && !product.update_unit" class="btn btn-link p-0 text-danger"
                                        ng-click="product.update_unit = !product.update_unit">
                                        <% product.unit_name %>
                                    </button>
                                    <input class="form-control" ng-model="product.update_english_unit_name"
                                        ng-if="!product.english_unit_name && product.update_unit"
                                        placeholder="Tên đơn vị tiếng Anh" ng-blur="updateEnglishUnit(product)">
                                    <span ng-if="product.english_unit_name"><% product.unit_name %></span>
                                </div>
                            </td>
                            <td rowspan="<% product.rowspan %>" class="text-center"><% product.in_stock || '-' %></td>
                            <td rowspan="<% product.rowspan %>" class="text-center"><% product.qty | number %></td>
                            <td rowspan="<% product.rowspan %>">
                                <input class="form-control short-quantity" ng-model="product.addition">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.addition']">
                                    <strong><% errors['products.' + $index + '.addition'][0] %></strong>
                                </span>
                            </td>
                            <td rowspan="<% product.rowspan %>" class="text-center"><% product.sum_reduction %></td>
                            <td class="p-0"></td>
                            <td class="p-0"></td>
                            <td class="p-0"></td>
                            <td rowspan="<% product.rowspan %>" class="text-center">
                                <span ng-if="product.total_qty > 0"><% product.total_qty %></span>
                                <span ng-if="product.total_qty == 0" class="text-danger"><b>Hủy</b></span>
                                <span class="invalid-feedback d-block" ng-if="product.total_qty < 0">
                                    <b>Giảm quá giới hạn</b>
                                </span>
                            </td>
                        </tr>
                        <tr ng-repeat-start="d in product.details" ng-class="{'expand': d.expand}">
                            <td>
                                <a target="_blank" href="/admin/orders/order_requests/<% d.order_request.id %>/show"><% d.order_request.code %></a>
                                - <% d.order_request.employee_create.info.fullname %> - <% d.order_request.employee_create.info.department.code %>
                            </td>
                            <td class="text-center"><% d.qty %></td>
                            <td>
                                <% d.reduction %>
                                <a data-toggle="collapse" href="#details-<% $parent.$index %>-<% $index %>" role="button"
                                    aria-expanded="false" title="Chi tiết" ng-click="d.expand = !d.expand">
                                    <i class="fa fa-info-circle"></i>
                                </a>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $parent.$index + '.requests.' + $index + '.reduction']">
                                    <strong><% errors['products.' + $parent.$parent.$index + '.requests.' + $index + '.reduction'][0] %></strong>
                                </span>
                            </td>
                        </tr>
                        <tr ng-repeat-end>
                            <td colspan="3" id="details-cell-<% $parent.$index %>-<% $index %>" class="d-none">
                                <div id="details-<% $parent.$index %>-<% $index %>"
                                    data-index="<% $parent.$index %>-<% $index %>" class="details collapse">
                                    <div ng-repeat="c in d.customers" class="d-flex align-items-center border-bottom py-1">
                                        <div class="w-75"><b><% c.customer_name %></b> cần <b><% c.qty | number %></b></div>
                                        <div class="ml-auto">
                                            Giảm:
                                            <input class="form-control d-inline-block short-quantity" ng-model="c.reduction">
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr ng-repeat-end></tr>
                        <tr ng-if="!form.products || !form.products.length">
                            <td colspan="13">
                                Chưa có hàng hóa
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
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
