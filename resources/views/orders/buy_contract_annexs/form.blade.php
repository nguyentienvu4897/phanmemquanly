<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Chi tiết</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_at %>
                </div>
            </div>
            <div class="card-block">
                <table class="table table-hover table-condensed table-bordered table-head-border">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên hàng hóa</th>
                            <th>Model</th>
                            <th>Code đặt hàng</th>
                            <th>ĐVT</th>
                            <th>SL trên hợp đồng</th>
                            <th>SL sau điều chỉnh</th>
                            <th>Giá thay đổi (<% form.contract.currency %>)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="product in form.products track by $index">
                            <td class="text-center"><% $index + 1 %></td>
                            <td><% product.product_name %></td>
                            <td><% product.model_name %></td>
                            <td><% product.all_barcodes %></td>
                            <td><% product.unit_name %></td>
                            <td class="text-center"><% product.contract_qty | number %></td>
                            <td class="text-center"><% product.total_qty | number %></td>
                            <td class="text-right"><% product.price_change | number %></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="7" class="text-center"><b>Giá trị tăng</b></td>
                            <td class="text-right"><b><% form.sum_addition | number %></b></td>
                        </tr>
                        <tr>
                            <td colspan="7" class="text-center"><b>Giá trị giảm</b></td>
                            <td class="text-right"><b><% -form.sum_reduction | number %></b></td>
                        </tr>
                        <tr>
                            <td colspan="7" class="text-center"><b>Giá trị thay đổi</b></td>
                            <td class="text-right"><b><% (form.sum_addition + form.sum_reduction) | number %></b></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex">
                <h4>Điều khoản thay đổi</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea rows="5" class="form-control" ck-editor ng-model="form.term"></textarea>
                    <span class="invalid-feedback d-block" role="alert"
                        ng-if="errors && errors['term']">
                        <strong><% errors['term'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <label>Điều chỉnh cho hợp đồng</label>
                    <div class="form-control">
                        <a href="/admin/orders/buy_contracts/<% form.contract.id %>/show"><% form.contract.code %></a>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Người duyệt</label>
                    <span class="text-danger">(*)</span>
                    <div class="input-group mb-0">
                        <input type="text" class="form-control" placeholder="Người duyệt..."
                            ng-value="form.approver.info.fullname || form.approver.name" disabled>
                        <span class="input-group-btn">
                            <button class="btn btn-default" type="button"
                                ng-click="searchEmployeeModal('Duyệt đơn hỏi hàng - PO')">
                                <i class="fa fa-search"></i>
                            </button>
                        </span>
                    </div>
                    <span class="invalid-feedback d-block" role="alert"
                        ng-if="errors && errors['approver_id']">
                        <strong><% errors['approver_id'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
