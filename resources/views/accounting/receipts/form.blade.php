<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>

            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Loại phiếu thu</label>
                            <select class="form-control">
                                <option>Chọn loại phiếu</option>
                                <option selected>Thu khách thanh toánh theo hợp đồng</option>
                                <option>Thu đối tác đặt cọc</option>
                                <option>Thu khác</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Nhóm người nộp</label>
                            <span class="text-danger">(*)</span>
                            <select id="my-select" class="form-control" name="">
                                <option selected>Khách hàng</option>
                                <option>Nhân viên</option>
                                <option>Nhóm khác</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Khách hàng</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                    value="<% form.customer_name || form.customer.fullname %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="addCustomer()"
                                        ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['customer_id']">
                                <strong><% errors['customer_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Hợp đồng</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-dynamic" ng-model="form.contract_id"
                                ng-disabled="form.id || !form.customer">
                                <option value="">Chọn hợp đồng</option>
                                <option ng-repeat="contract in form.customer.contracts" ng-value="contract.id"
                                    ng-selected="form.contract_id == contract.id">
                                    <% contract.code %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['contract_id']">
                                <strong><% errors['contract_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex">
                <h4>Chi tiết phiếu</h4>

            </div>
            <div class="card-block">
                <table class="table no-more-tables table-fixed" ng-if="form.contract && form.contract.payments">
                    <thead>
                    <tr>
                        <th>Lần thanh toán</th>
                        <th>Chi tiết</th>
                        <th>Số tiền thanh toán</th>
                        <th class="text-center" style="width: 75px">
                            <button class="btn btn-link text-info" ng-click="form.addPayment()" ng-disabled="isShow">
                                <i class="fa fa-plus"></i>
                            </button>
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="payment in form.payments">
                            <td>
                                <select class="form-control select2-dynamic" ng-model="payment.payment_id" ng-disabled="isShow">
                                    <option value="" ng-selected="!payment.payment_id">Chọn lần thanh toán</option>
                                    <option ng-repeat="item in form.getRemainPayments(payment.payment_id)" ng-value="item.id"
                                        ng-selected="payment.payment_id == item.id">
                                        Lần <% item.index %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['payments.' + $index + '.payment_id']">
                                    <strong><% errors['payments.' + $index + '.payment_id'][0] %></strong>
                                </span>
                            </td>
                            <td>
                                <div ng-if="payment.payment_id">
                                    <div><b>Số tiền:</b> <% payment.payment_amount | number %></div>
                                    <div ng-if="!isShow">
                                        <div><b>Đã thanh toán:</b> <% payment.payed | number %></div>
                                        <div ng-if="payment.payed < payment.payment_amount"><b>Còn lại:</b>
                                            <% payment.payment_amount - payment.payed | number %></div>
                                        <div ng-if="payment.payed >= payment.payment_amount" class="text-success"><i
                                                class="fa fa-check-circle"></i> Đã hoàn thành</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <input class="form-control" ng-model="payment.amount" type="text"
                                    placeholder="<% payment.payment_amount - payment.payed | number %>"  ng-disabled="isShow">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['payments.' + $index + '.amount']">
                                    <strong><% errors['payments.' + $index + '.amount'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-link text-danger" ng-click="form.removePayment($index)" ng-disabled="isShow">
                                    <i class="fa fa-minus"></i>
                                </button>
                            </td>
                        </tr>
                        <tr ng-if="!form.payments || !form.payments.length">
                            <td colspan="4">
                                Chưa thanh toán
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div ng-if="!form.contract">Chưa chọn hợp đồng</div>
                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['payments']">
                    <strong><% errors['payments'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin phiếu</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <div class="ml-auto"><b>Ngày lập:</b> <% form.created_at %></div>
                </div>
                <div class="form-group">
                    <label class="form-label">Ngày ghi nhận</label>
                    <div class="input-group mb-0">
                        <input class="form-control date" type="text" ng-model="form.payed_time">
                        <span class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </span>
                    </div>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['payed_time']">
                        <strong><% errors['payed_time'][0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label>Hình thức thanh toán</label>
                    <select class="form-control">
                        <option>Chọn hình thức thanh toán</option>
                        <option selected>Chuyển khoản</option>
                        <option>Tiền mặt</option>
                        <option>COD</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Ghi chú</label>
                    <textarea class="form-control" rows="3" ng-model="form.note"></textarea>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['note']">
                        <strong><% errors['note'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
