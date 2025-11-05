<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Quyết toán hợp đồng</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#tab1" role="tab"
                           aria-expanded="true">Thông tin chung</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab2" role="tab"
                           aria-expanded="false">Thông tin quyết toán
                        </a>
                    </li>
                    <li class="nav-item" ng-repeat="(iIndex, info) in form.settlement_tabs">
                        <a class="nav-link" data-toggle="tab" href="#tab_pl_<% iIndex %>" role="tab"
                           aria-expanded="false"> <% info.contract_code %>
                        </a>
                    </li>
                    <li class="nav-item" ng-if="form.accounting && form.accounting.length">
                        <a class="nav-link" data-toggle="tab" href="#hach_toan" role="tab" aria-expanded="false">
                            Hạch toán
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="tab1">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Chọn hợp đồng/đơn hàng</label>
                                    <span class="text-danger">(*)</span>
                                    <div class="input-group margin-bottom-10">
                                        <span class="input-group-btn">
                                            <button class="btn btn-info" type="button" ng-click="searchAllContract.open()"
                                                    ng-disabled="form.mode == 'show' || form.id">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                        <input type="text" class="form-control" placeholder="Hợp đồng..."
                                               value="<% form.contract_code || form.contractable.code  %>" disabled>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['contractable_id'][0] %></strong>
                                    </span>
                                </div>
                                <div class="form-group" ng-if="form.product_export_request_code || form.borrow_sell_request_code || form.showSearchProductExportRequest">
                                    <label class="form-label">Phiếu YCXH</label>
                                    <div class="input-group margin-bottom-10">
                                        <span class="input-group-btn">
                                            <button class="btn btn-info" type="button" disabled>
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                        <input type="text" class="form-control" placeholder="Phiếu YCXH"
                                               value="<% form.product_export_request_code || form.borrow_sell_request_code %>" disabled>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['product_export_request_id'][0] %></strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <b>Khách hàng: </b><% (form.customer_code || form.customer.code) + '-' + form.customer_name || '_____' %>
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

                                <div class="form-group">
                                    <label>File đính kèm <span class="text-danger" ng-if="form.type == 1">(*)</span>: </label>
                                    @include('partials.upload_files.v2.form', ['object_name' => 'form', 'field_name' => 'attachments', 'validate_name' => 'attachments', 'accept_delete' => false])
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.attachments">
                                        <strong><% errors.attachments[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="">Doanh thu thực xuất</label>
                                    <input type="text" class="form-control" disabled
                                           ng-value="form.actual_revenue | number:0">
                                </div>
                                <div class="form-group custom-group">
                                    <label class="">Số tiền thực thu</label>
                                    <input type="text" class="form-control" disabled
                                           ng-value="form.actual_amount | number:0">
                                </div>
                                <div class="form-group custom-group">
                                    <label class="">Doanh số tiêu chuẩn</label>
                                    <input type="text" class="form-control" disabled
                                           ng-value="form.settlement_info.commission_sale | number:0">
                                </div>
                                <div class="form-group custom-group">
                                    <label>Ngày bàn giao nghiệm thu</label>
                                    <input type="text" class="form-control" disabled
                                           date-form ng-model="form.handover_date">
                                </div>
                                <div class="form-group custom-group">
                                    <label>Ngày thanh toán cuối cùng</label>
                                    <input type="text" class="form-control" disabled
                                           date-form ng-model="form.latest_payment_date">
                                </div>
                                <div class="form-group custom-group">
                                    <label>Số ngày thanh toán</label>
                                    <input type="text" class="form-control" disabled
                                           ng-model="form.days_overdue">
                                </div>
                                <div class="form-group custom-group">
                                    <label>Ghi chú</label>
                                    <textarea type="text" class="form-control ng-pristine ng-valid ng-touched"
                                              ng-disabled="form.mode == 'show'"
                                              ng-model="form.note"></textarea>
                                </div>

                                <div class="form-group custom-group" ng-if="form.reject_note">
                                    <label>Ghi chú từ chối</label>
                                    <textarea type="text" class="form-control ng-pristine ng-valid ng-touched"
                                              disabled
                                              ng-model="form.reject_note"></textarea>
                                </div>
                            </div>
                            <div class="col-md-5">
                                @if($object->status >= 4 && \Auth::user()->can('Kế toán duyệt quyết toán hợp đồng'))
                                    <div class="form-group custom-group">
                                        <label class="">Thuế TNCN tạm tính thu thêm</label>
                                        <input type="text" class="form-control"
                                               ng-model="form.tndn_extra" @if($object->status != 4) disabled @endif>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['tndn_extra'][0] %></strong>
                                        </span>
                                    </div>

                                    <div class="form-group custom-group">
                                        <label class="">Ngày hạch toán</label>
                                        <input type="text" class="form-control"
                                               date-form ng-model="form.date_accounting" max-today="true">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['date_accounting'][0] %></strong>
                                        </span>
                                    </div>

                                    <div class="form-group custom-group">
                                        <label class="">Hình thức hạch toán</label>
                                        <select class="form-control" ng-model="form.tndn_extra_option"  @if($object->status != 4) disabled @endif>
                                            <option value="">Chọn 1 hình thức hạch toán</option>
                                            <option value="1">Thưởng thực hiện hợp đồng</option>
                                            <option value="2">Thưởng năng suất tháng</option>
                                            <option value="3">Thưởng năng suất quý</option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['tndn_extra_option'][0] %></strong>
                                        </span>
                                    </div>
                                @endif
                                @if($object->canDepartmentApprove())
                                <div class="form-group" ng-if="[2, 3, 4].indexOf(form.status) !== -1">
                                    <div class="border-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="calculate_interest"
                                                   ng-disabled="form.disabled_calculate_interest"
                                                   ng-change="getDataForSettlementContract()"
                                                   ng-checked="form.calculate_interest == 1"
                                                   ng-model="form.calculate_interest">
                                            <label class="border-checkbox-label m-0" for="calculate_interest">Tính lãi
                                                và hưởng hoa hồng tăng 1 bậc</label>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <div ng-if="form.calculate_interest">
                                    <div class="form-group custom-group">
                                        <label>Lãi suất (%)</label>
                                        <input type="text" class="form-control" only-number decimal-upto="2"
                                               ng-change="form.updateAmountInterest()"
                                               ng-model="form.interest_rate">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['interest_rate'][0] %></strong>
                                        </span>
                                    </div>
                                    <div class="form-group custom-group">
                                        <label>Hạn thanh toán</label>
                                        <input type="text" class="form-control" disabled
                                               date-form ng-model="form.payment_due_date">
                                    </div>
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                        <tr>
                                            <th class="v-align-middle">Ngày thanh toán</th>
                                            <th class="v-align-middle">Số tiền</th>
                                            <th class="v-align-middle">Số tiền tính lãi</th>
                                            <th class="v-align-middle">Số ngày tính lãi</th>
                                            <th class="v-align-middle">Lãi suất (%)</th>
                                            <th class="v-align-middle">Số tiền lãi</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="d in form.days_calculate_interest track by $index">
                                            <td class="text-center"><% d.date %></td>
                                            <td class="text-right"><% d.value | number:0 %></td>
                                            <td class="text-right"><% d.debt_amount | number:0 %></td>
                                            <td class="text-right"><% d.diff_days | number:0 %></td>
                                            <td class="text-right">
                                                <% form.interest_rate | my_number %>
                                            </td>
                                            <td class="text-right">
                                                <% (d.diff_days * d.debt_amount * (form.interest_rate / 365 / 100)) | number:0
                                                %>
                                            </td>
                                        </tr>
                                        </tbody>
                                        <tfoot>
                                        <tr>
                                            <td class="text-center" colspan="5">Số tiền lãi NVKD phải trả</td>
                                            <td class="text-right text-bold"><% form._amount_interest | number:0 %></td>
                                        </tr>
                                        </tfoot>
                                    </table>

                                </div>
                                @if (($object->canChooseCustomerSupport1() || $object->canChooseCustomerSupport2()) && ($object->status == 4 || $object->status == 5))
                                <label class="form-label">Khách hàng hạch toán phối hợp công ty <span class="text-danger">(*)</span></label>
                                @if ($object->canChooseCustomerSupport1())
                                    <div class="form-group custom-group" ng-if="form.status == 4">
                                        <label for=""><% form.support_accounting.departments_support[0].objectable_name %></label>
                                        <select class="form-control select2-customers" ng-model="form.support_customer_1">
                                            <option value="">Chọn khách hàng</option>
                                        </select>
                                    </div>
                                    <div class="form-group" ng-if="form.support_customer_1 && form.status == 5">
                                        <b><% form.support_accounting.departments_support[0].objectable_name %>: </b><% form.support_customer_1.fullname || '_____' %>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['support_customer_1'][0] %></strong>
                                    </span>
                                @endif
                                @if ($object->canChooseCustomerSupport2())
                                    <div class="form-group custom-group" ng-if="form.status == 4">
                                        <label for=""><% form.support_accounting.departments_support[1].objectable_name %></label>
                                        <select class="form-control select2-customers" ng-model="form.support_customer_2">
                                            <option value="">Chọn khách hàng</option>
                                        </select>
                                    </div>
                                    <div class="form-group" ng-if="form.support_customer_2 && form.status == 5">
                                        <b><% form.support_accounting.departments_support[1].objectable_name %>: </b><% form.support_customer_2.fullname || '_____' %>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['support_customer_2'][0] %></strong>
                                    </span>
                                @endif
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="tab2">
                        @include('sale.settlement_contract.partials.settlement_info')
                    </div>
                    <div class="tab-pane p-0" ng-repeat="(iIndex, info) in form.settlement_tabs" id="tab_pl_<% iIndex %>">
                        @include('sale.settlement_contract.partials.settlement_info',
                        [
                            'index' => 'iIndex',
                            'support' => 'info.support_accounting',
                            'settlement' => 'info.settlement_info',
                            'export' => 'info.export_info',
                            'annex' => 'info.annex_info',
                            'diff' => 'info.diff_info'
                        ])
                    </div>
                    <div class="tab-pane p-0" id="hach_toan" ng-if="form.accounting && form.accounting.length">
                        <table class="table table-bordered table-striped">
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
                                    <span ng-if="a.supplier_id"><% a.supplier.code %></span>
                                    <span ng-if="a.obj_department_id"><% a.obj_department.code %></span>
                                </td>
                                <td class="text-left v-align-middle">
                                    <span ng-if="a.customer_id"><% a.customer.fullname %></span>
                                    <span ng-if="a.employee_id"><% a.employee.info.fullname %></span>
                                    <span ng-if="a.product_id"><% a.product.name %></span>
                                    <span ng-if="a.supplier_id"><% a.supplier.fullname %></span>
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
                </div>
            </div>
        </div>

        <div class="card" >
            @if ($object->canDepartmentApprove())
                <div class="card">
                    <div class="card-header">
                        <h4>Ghi chú duyệt</h4>
                    </div>
                    <div class="card-block">
                        <div class="form-group">
                            <textarea class="form-control" rows="3" ng-model="form.approver_comment"></textarea>
                            <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.approver_comment[0] %></strong>
                                    </span>
                        </div>
                    </div>
                </div>
            @else
                <div class="card" ng-if="form.approver_comment">
                    <div class="card-header">
                        <h4>Ghi chú duyệt</h4>
                    </div>
                    <div class="card-block">
                        <div class="form-group">
                            <textarea class="form-control" rows="3" ng-model="form.approver_comment" disabled></textarea>
                        </div>
                    </div>
                </div>
            @endIf
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Lịch sử duyệt</h4>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th>Tài khoản</th>
                        <th>Nội dung</th>
                        <th>Hành động</th>
                        <th>Thời gian</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat="l in form.log_approves">
                        <td>
                            <% l.employee_create.info.department.code %> - <%l.employee_create.info.fullname %>
                        </td>
                        <td>
                            <% l.note %>
                        </td>
                        <td>
                            <% l.type %>
                        </td>
                        <td>
                            <% l.created_date %>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <br>
        </div>

        <div class="text-right">
            @if(!isset($data) || $data['status'] == 1 || $data['status'] == 6)
                <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-if="form.mode != 'show'"
                        ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Lưu
                </button>
                <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-if="form.mode != 'show'"
                        ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Lưu & Gửi Duyệt
                </button>
            @elseif($object->canDepartmentApprove())
                <button type="button" class="btn btn-danger btn-cons" ng-click="reject()"
                        ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-ban"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Không duyệt
                </button>
                @if($data['status'] == 2)
                    <button type="button" class="btn btn-info btn-cons" ng-if="form.calculate_interest"
                            ng-click="searchEmployeeModal()" ng-disabled="loading.submit">
                        <i ng-if="!loading.submit" class="fa fa-save"></i>
                        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                        Chuyển duyệt BGĐ
                    </button>
                    <button type="button" class="btn btn-success btn-cons" ng-if="!form.calculate_interest"
                            ng-click="approve(4)" ng-disabled="loading.submit">
                        <i ng-if="!loading.submit" class="fa fa-save"></i>
                        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                        Duyệt
                    </button>
                @elseif($data['status'] == 3)
                    <button type="button" class="btn btn-success btn-cons"
                            ng-click="approve(4)" ng-disabled="loading.submit">
                        <i ng-if="!loading.submit" class="fa fa-save"></i>
                        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                        Duyệt
                    </button>
                @elseif($data['status'] == 4)
                    <button type="button" class="btn btn-success btn-cons"
                            ng-click="approve(5)" ng-disabled="loading.submit">
                        <i ng-if="!loading.submit" class="fa fa-save"></i>
                        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                        Duyệt
                    </button>
                @endif
            @endif
            <a href="{{ route('settlementContract.index') }}?type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
    </div>
</div>
