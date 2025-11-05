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
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Chọn hợp đồng/đơn hàng</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchAllContract.open()"
                                            ng-disabled="form.mode == 'show'">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Hợp đồng..."
                                       value="<% form.contractable.code || form.contract_code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['contractable_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <b>Khách hàng: </b><% form.customer_name || '_____' %>
                        </div>
                        <div class="form-group">
                            <b>CMT/MST: </b><% form.identity_card_number || '_____' %>
                        </div>
                        <div class="form-group">
                            <b>Số điện thoại: </b><% form.customer_mobile || '_____' %>
                        </div>
                        <div class="form-group">
                            <b>Địa chỉ: </b><% form.customer_address || '_____' %>
                        </div>
                        <div class="form-group">
                            <b>Nhân viên kinh doanh: </b><% form.employee_name || '_____' %>
                        </div>
                        <div class="form-group">
                            <b>Phòng ban: </b><% form.department_name || '_____' %>
                        </div>
                        <h5 ng-if="form.accounting.length">Thông tin hạch toán</h5>
                        <table class="table table-bordered table-striped" ng-if="form.accounting.length">
                            <thead>
                            <tr>
                                <th class="v-align-middle">Tên tài khoản</th>
                                <th class="v-align-middle">Số tài khoản</th>
                                <th class="v-align-middle">Nợ</th>
                                <th class="v-align-middle">Có</th>
                                <th class="v-align-middle">Mã đối tượng</th>
                                <th class="v-align-middle">Tên đối tượng</th>
                                <th class="v-align-middle">Mã vụ việc</th>
                                <th class="v-align-middle">Tên vụ việc</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="a in form.accounting track by $index">
                                <td class="text-left"><% a.account.name %></td>
                                <td class="text-left"><% a.account.identify_number %></td>
                                <td class="text-right v-align-middle">
                                    <% a.type == 1 ? (a.money_value_exchange | number:0.0 - 0) : '' %>
                                </td>
                                <td class="text-right v-align-middle">
                                    <% a.type == 2 ? (a.money_value_exchange | number:0.0 - 0) : '' %>
                                </td>

                                <td class="text-left v-align-middle">
                                    <span ng-if="a.customer_id"><% a.customer.code %></span>
                                    <span ng-if="a.employee_id"><% a.employee.info.code %></span>
                                    <span ng-if="a.product_id"><% a.product.code %></span>
                                </td>
                                <td class="text-left v-align-middle">
                                    <span ng-if="a.customer_id"><% a.customer.fullname %></span>
                                    <span ng-if="a.employee_id"><% a.employee.info.fullname %></span>
                                    <span ng-if="a.product_id"><% a.product.name %></span>
                                    <span ng-if="a.obj_department_id"><% a.obj_department.name %></span>
                                    <span ng-if="a.obj_part_id"><% a.obj_part.name %></span>
                                </td>
                                <td class="text-left v-align-middle">
                                    <span ng-if="a.work_id"><% a.work.code %></span>
                                </td>
                                <td class="text-left v-align-middle">
                                    <span ng-if="a.work_id"><% a.work.name %></span>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-hover table-condensed table-bordered table-head-border">
                            <tbody>
                            <tr>
                                <td>Tổng giá trị HĐ</td>
                                <td class="text-right"><% form.payed_cost | number:0 %></td>
                            </tr>
                            <tr>
                                <td>Tổng đã thực hiện</td>
                                <td class="text-right"><% form.total_amount_processed | number:0 %></td>
                            </tr>
                            <tr>
                                <td>Tổng đã thanh toán</td>
                                <td class="text-right"><% form.total_amount_paid | number:0 %></td>
                            </tr>
                            <tr>
                                <td>Phạt vi phạm bên mua</td>
                                <td class="text-right">
                                    <input class="form-control text-right" ng-disabled="form.mode == 'show'"
                                           ng-model="form.amount_purchaser_fine" type="text">
                                </td>
                            </tr>
                            <tr>
                                <td>Phạt vi phạm bên bán</td>
                                <td class="text-right">
                                    <input class="form-control text-right" ng-disabled="form.mode == 'show'"
                                           ng-model="form.amount_seller_fine" type="text">
                                </td>
                            </tr>
                            <tr>
                                <td>Tổng còn phải thanh toán</td>
                                <td class="text-right"><% form.amount_left_to_pay | number:0 %></td>
                            </tr>
                            </tbody>
                        </table>
                        <div class="form-group">
                            <label>Ghi chú</label>
                            <textarea type="text" class="form-control ng-pristine ng-valid ng-touched"
                                      ng-model="form.note"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card" ng-if="form.mode != 'show'">
            <div class="card-header">
                <h4>Mẫu in</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Loại mẫu in
                                <span class="text-danger">(*)</span>
                            </label>
                            <select class="form-control select2"
                                    ng-disabled="form.mode == 'show'"
                                    ng-model="form.print_template_id">
                                <option ng-value="''" ng-selected="!form.print_template_id">Chọn mẫu in
                                </option>
                                <option ng-repeat="print_template in form.print_templates"
                                        ng-value="print_template.id"
                                        ng-selected="form.print_template_id == print_template.id">
                                    <% print_template.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['print_template_id']">
                                <strong><% errors['print_template_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Mẫu in
                                <span class="text-danger">(*)</span>
                            </label>
                            <textarea rows="3" ng-model="form.print_template" ck-editor-print ng-disabled="form.mode == 'show'"></textarea>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['print_template']">
                                        <strong><% errors['print_template'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" ng-if="form.comment">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
                </div>
            </div>
        </div>

        <div class="text-right">
            @if(isset($data['id']))
            <a href="{{ route('liquidationRecord.print', $data['id']) }}" target="_blank" class="btn btn-primary btn-cons">
                <i class="fa fa-print"></i> In
            </a>
            @endif
            @if(isset($data) && \Auth::user()->can('Duyệt biên bản thanh lý hợp đồng') && $data['status'] == 2)
                <a href="#denyRequest" data-toggle="modal" class="btn btn-danger btn-cons">
                    <i class="fa fa-times"></i> Không duyệt
                </a>

                <button type="button" class="btn btn-success btn-cons" ng-click="approve(3)">
                    <i class="fa fa-check"></i> Duyệt
                </button>
            @elseif(!isset($data) || ($data['status'] != 2 && $data['status'] != 3))
                <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)"
                        ng-disabled="loading.submit" ng-if="form.mode != 'show'">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Lưu
                </button>
                <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)"
                        ng-disabled="loading.submit" ng-if="form.mode != 'show'">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Lưu & Gửi
                </button>
            @endif
            <a href="{{ route('serviceExportRequest.index') }}?type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
    </div>
</div>
