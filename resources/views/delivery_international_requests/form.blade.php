<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="tab-content tab-custom">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label ng-class="{'required-label': !form.invoice2_id }">Hợp đồng nhập khẩu</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Số hợp đồng..."
                                        ng-model="form.buy_contract2_code" disabled>
                                    <span class="input-group-btn">
                                        <button class="btn btn-default" type="button"
                                            ng-click="form.buyContract2Modal()">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.buy_contract2_id[0] %></strong>
                            </span>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label ng-class="{'required-label': !form.buy_contract2_code }">Invoice</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Invoice..."
                                        ng-model="form.invoice2_code" disabled>
                                    <span class="input-group-btn">
                                        <button class="btn btn-default" type="button" ng-click="form.invoice2Modal()">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['invoice2_id'][0] %></strong>
                            </span>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Cảng xuất</label>
                                <select class="form-control select2-dynamic" ng-model="form.start_port_id">
                                    <option ng-repeat="sp in form.start_ports" ng-value="sp.id"
                                        ng-selected="form.start_port_id == sp.id">
                                        <% sp.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" >
                                    <strong><% errors['start_port_id'][0] %></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Cảng nhập</label>
                                <select class="form-control select2-dynamic" ng-model="form.end_port_id">
                                    <option ng-repeat="s in ports" value="<% s.id %>" ng-selected="s.id == form.end_port_id">
                                        <% s.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" >
                                    <strong><% errors['end_port_id'][0] %></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Thời gian giao</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Thời gian giao..."
                                        ng-model="form.delivery_time">
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.delivery_time[0] %></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Điều khoản giao hàng</label>
                                <select class="form-control select2" ng-model="form.delivery_condition_id">
                                    <option value="">Điều kiện giao hàng</option>
                                    <option ng-repeat="s in form.delivery_conditions" value="<% s.id %>" ng-selected="s.id == form.delivery_condition_id">
                                        <% s.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" >
                                    <strong><% errors['delivery_conditions'][0] %></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Địa chỉ lấy hàng</label>
                                <select class="form-control select2" ng-model="form.address">
                                    <option value="">Địa chỉ</option>
                                    <option ng-repeat="s in form.addresses" value="<% s.address %>" ng-selected="s.address == form.address">
                                        <% s.address %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" >
                                    <strong><% errors['address'][0] %></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Phương thức giao</label>
                                <select class="form-control select2-dynamic" ng-model="form.method">
                                    <option ng-repeat="m in shipping_methods" ng-value="m.id"
                                        ng-selected="form.method == m.id">
                                        <% m.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" >
                                    <strong><% errors['order_shipping_id'][0] %></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Hạn báo giá</label>
                                <div class="form-group">
                                    <input class="form-control date" ng-model="form.date_deadline"
                                        placeholder="Chọn ngày...">
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.date_deadline[0] %></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Ghi chú</label>
                                <input type="text" class="form-control" ng-model="form.note" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="table-responsive basic-table">
                                <table class="table table-condensed table-bordered table-head-border table-hover">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Quy cách vận chuyển <span class="text-danger">(*)</span></th>
                                            <th>Số lượng <span class="text-danger">(*)</span></th>
                                            <th>Đơn vị</th>
                                            <th>Ghi chú</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="v-align-middle"><b>I</b></td>
                                            <td colspan="4" class="v-align-middle"><b>Nguyên cont</b>
                                            <span class="btn-link cursor-pointer" ng-click="form.addCont()"><i class="fa fa-plus"></i></span>
                                            </td>
                                        </tr>
                                        <tr ng-repeat="(ck, c) in form.cont">
                                            <td class="v-align-middle"><% ck + 1 %></td>
                                            <td class="v-align-middle">
                                                <div class="d-flex align-items-center">
                                                    <div class="input-group mb-0">
                                                        <select class="form-control select2-dynamic" ng-model="c.cont_delivery" ng-change="c.changeDelivery(delivery_specifications)">
                                                            <option ng-repeat="co in delivery_specifications" ng-value="co.id"
                                                                ng-selected="c.cont_delivery == co.id">
                                                                <% co.name %>
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <span class="text-danger cursor-pointer ml-1" ng-click="form.removeCont(ck)"><i class="fa fa-remove"></i></span>
                                                </div>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['cont.' + ck + '.delivery_specification_id'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" only-number ng-model="c.qty">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['cont.' + ck + '.quantity'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                                <input class="form-control" ng-model="c.unit_name" disabled>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" ng-model="c.note">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['cont.' + ck + '.note'][0] %></strong>
                                                </span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td class="v-align-middle"><b>II</b></td>
                                            <td colspan="4" class="v-align-middle"><b>Hàng rời, lẻ</b>
                                            <span class="btn-link cursor-pointer" ng-click="form.addSeparate()"><i class="fa fa-plus"></i></span>
                                            </td>
                                        </tr>
                                        <tr ng-repeat="(sk, s) in form.separate">
                                            <td class="v-align-middle"><% sk + 1 %></td>
                                            <td class="v-align-middle">
                                                <div class="d-flex align-items-center">
                                                    <div class="input-group mb-0">
                                                        <select class="form-control select2-dynamic" ng-model="s.cont_delivery"(delivery_specifications)">
                                                            <option ng-repeat="co in delivery_specifications" ng-value="co.id"
                                                                ng-selected="s.cont_delivery == co.id">
                                                                <% co.name %>
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <span class="text-danger cursor-pointer ml-1" ng-click="form.removeSeparate(sk)"><i class="fa fa-remove"></i></span>
                                                </div>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['separate.' + sk + '.delivery_specification_id'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" only-number ng-model="s.qty">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['separate.' + sk + '.quantity'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                                <input class="form-control" ng-model="s.unit_name" disabled>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" ng-model="s.note">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['separate.' + sk + '.note'][0] %></strong>
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <span ng-if="errors['cont'][0] && errors['separate'][0]" class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['separate'][0] %></strong>
                                </span>
                                <span ng-if="!(errors['cont'][0] && errors['separate'][0])" class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['separate'][0] %></strong>
                                    <strong><% errors['cont'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
