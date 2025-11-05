<style>

    .icon-remove-column {
        position: absolute;
        top: -3px;
        right: 2px;
        cursor: pointer;
    }

    .form-tag .tags {
        border-radius: 5px;
    }

    .form-tag .tags .tag-list li {
        /* background-color: #e4e4e4;
        background: none; */
        background: -webkit-linear-gradient(top, #e4e4e4 0, #e4e4e4 47%, #e4e4e4 100%)
    }
</style>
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
                    <div class="col-md-3" ng-if="form.id">
                        <div class="form-group custom-group">
                            <label>Mã phiếu</label>
                            <input class="form-control" ng-model="form.code" disabled/>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Loại chi</label>
                            <select class="form-control" ng-model="form.type" ng-change="form.changeForm()">
                                <option value="">Chọn loại chi</option>
                                <option ng-repeat="l in types track by $index" ng-value="l.id"
                                        ng-selected="l.id == form.type">
                                    <% l.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.type[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Hình thức thanh toán</label>
                            <select class="form-control" ng-model="form.type_payment" ng-change="form.changeForm()">
                                <option value="">Chọn hình thức thanh toán</option>
                                <option ng-repeat="l in type_payments track by $index" ng-value="l.id"
                                        ng-selected="l.id == form.type_payment">
                                    <% l.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.type_payment[0] %></strong>
                            </span>
                        </div>
                    </div>


                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Loại tiền</label>
                                    <select class="form-control" ng-model="form.type_money_id">
                                        <option value="">Loại tiền</option>
                                        <option ng-repeat="t in type_moneys track by $index" ng-value="t.id"
                                                ng-selected="t.id == form.type_money_id">
                                            <% t.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.type_money_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Tỷ giá</label>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control" placeholder="Tỷ giá"
                                               ng-model="form.exchange_rate" ng-disabled="form.type_money_id == 1">
                                        <span class="input-group-btn">
                                            <button class="btn btn-primary" type="button">VND</button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.exchange_rate[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="form.type_delivery && form.type_payment">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Đến ngày</label>
                            <input class="form-control date" ng-model="form.to_date">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['to_date'][0] %></strong>
                                </span>
                        </div>
                    </div>
                    <div class="col-md-3" >
                        <div class="form-group custom-group">
                            <label class="form-label">Người tạo</label>
                            <input type="text" class="form-control" disabled ng-model="form.created_by_name"/>
                        </div>
                    </div>
                    <div class="col-md-3" >
                        <div class="form-group custom-group">
                            <label class="form-label">Phòng ban</label>
                            <input type="text" class="form-control" disabled ng-model="form.department_name"/>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Lý do chi</label>
                            <input type="text" class="form-control" ng-model="form.reason" />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.reason[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.type == 10">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Loại đối tượng</label>
                            <select class="form-control" ng-model="form.type_object" ng-change="form.changeForm()">
                                <option value="">Chọn loại đối tượng</option>
                                <option ng-value="1" ng-selected="form.type_object == 1">Khách hàng</option>
                                <option ng-value="2" ng-selected="form.type_object == 2">Nhân viên</option>
                                <option ng-value="3" ng-selected="form.type_object == 3">Nhà cung cấp</option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.type_object[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.type_customer_transfer">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Khách hàng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                       value="<% form.customer_code %> - <% form.customer_name %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                            ng-click="chooseCustomer.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="form.type_employee_transfer">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Nhân viên</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Nhân viên..."
                                       value="<% form.employee_code %> - <% form.employee_name %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                            ng-click="chooseEmployee.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="form.type_supplier_transfer || form.type_delivery">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Nhà cung cấp</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Nhà cung cấp..."
                                       value="<% form.supplier_code %> - <% form.supplier_name %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                            ng-click="chooseSupplier.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.supplier_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.type_supplier_transfer_foreign">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Phí</label>
                            <select class="form-control" ng-model="form.cost">
                                <option value="">Chọn phí</option>
                                <option value="" ng-repeat="t in costs track by $index" ng-value="t.id" ng-selected="t.id == form.cost">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.cost[0] %></strong>
                            </span>
                        </div>
                    </div>
                    {{-- <div class="col-md-3" ng-if="form.type == 1">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Kiểu hợp đồng</label>
                            <select class="form-control" ng-model="form.has_contract" ng-change="form.changeForm()">
                                <option ng-value="1" ng-selected="form.has_contract == 1">Có hợp đồng</option>
                                <option ng-value="0" ng-selected="form.has_contract == 0">Không có hợp đồng</option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.has_contract[0] %></strong>
                            </span>
                        </div>
                    </div> --}}

                </div>
                <div class="row" ng-if="form.type_supplier_transfer_foreign">
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Ngân hàng</label>
                                    <select class="form-control" ng-model="form.bank_id" ng-change="form.changeBank()">
                                        <option value="">Chọn ngân hàng</option>
                                        <option ng-repeat="t in form.banks track by $index" value="<% t.id %>"
                                                ng-selected="t.id == form.bank_id">
                                            <% t.account_name %> - <% t.account_number %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.bank_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        {{-- thông tin tài khoản ngân hàng --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Số tài khoản: </b><% form.account_number || '____'  %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.account_number[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Tài khoản: </b><% form.account_name || '____'  %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.account_name[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Tên ngân hàng: </b><% form.bank_name || '____' %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.bank_name[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Swift Code: </b><% form.swift_code || '____' %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.swift_code[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">IBAN Number: </b><% form.iban_number || '____' %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.iban_number[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Địa chỉ: </b><% form.bank_address || '____' %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.bank_address[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Ngân hàng trung gian</label>
                                    <select class="form-control" ng-model="form.mid_bank_id" ng-change="form.changeMidBank()">
                                        <option value="">Chọn ngân hàng</option>
                                        <option ng-repeat="t in form.mid_banks track by $index" value="<% t.id %>"
                                                ng-selected="t.id == form.mid_bank_id">
                                            <% t.account_name %> - <% t.account_number %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.mid_bank_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        {{-- thông tin tài khoản ngân hàng trung gian --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Số tài khoản: </b><% form.mid_account_number || '____'  %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.mid_account_number[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Tài khoản: </b><% form.mid_account_name || '____'  %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.mid_account_name[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Tên ngân hàng: </b><% form.mid_bank_name || '____' %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.mid_bank_name[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Swift Code: </b><% form.mid_swift_code || '____' %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.mid_swift_code[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">IBAN Number: </b><% form.mid_iban_number || '____' %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.mid_iban_number[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Địa chỉ: </b><% form.mid_bank_address || '____' %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.mid_bank_address[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row" ng-if="form.type_supplier_transfer_inland || form.type_customer_transfer || form.type_employee_transfer || form.type_employee_has_contract_transfer || form.type_delivery_transfer">
                    <div class="col-md-12" >
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Số tài khoản: </b><% form.account_number || '____'  %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.account_number[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Tên tài khoản: </b><% form.account_name || '____' %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.account_name[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Tên ngân hàng: </b><% form.bank_name || '____' %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.bank_name[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Chi nhánh: </b><% form.bank_branch || '____' %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.bank_branch[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <b class="form-label">Thành phố: </b><% form.bank_province_name || '____' %>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.bank_province_name[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label>File đính kèm: <span ng-if="form.type == 1" class="text-danger">(*)</span></label>
                            <div class="d-flex flex-wrap">
                                <div class="document-item" ng-repeat="d in form.documents track by $index">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments track by $index" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg,.zip" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item">
                                    <label class="fa fa-plus fa-2x text-secondary cursor-pointer mb-0" for="attachments-chooser"></label>
                                    <input class="d-none" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg,.zip" id="attachments-chooser" multiple>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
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
                <button class="btn btn-success" ng-if="form.type_delivery" ng-click="getDetails()">Lấy dữ liệu</button>
            </div>
            <div class="card-block" ng-if="form.type_payment && form.type">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="table-responsive basic-table">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2" style="width: 60px">STT</th>
                                        <th rowspan="2" ng-if="form.type_delivery">
                                            <div class="border-checkbox-section" title="Check">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.check_all">
                                                    <label class="border-checkbox-label m-0" for="checkAll"></label>
                                                </div>
                                            </div>
                                        </th>
                                        <th rowspan="2" ng-if="form.type_delivery">Số chuyến xe</th>
                                        <th rowspan="2" ng-if="form.type_delivery">Hạch toán</th>
                                        <th rowspan="2" ng-if="form.type_delivery">Tổng cước</th>
                                        <th rowspan="2" ng-if="form.type_delivery">Đã thanh toán</th>

                                        <th rowspan="2" ng-if="form.type_customer_cash">Khách hàng</th>
                                        <th rowspan="2" ng-if="form.type_employee_cash">Nhân viên</th>
                                        <th rowspan="2" ng-if="form.type_supplier_cash">Nhà cung cấp</th>
                                        <th rowspan="2" ng-if="form.type == 3">
                                            Vụ việc <span class="text-danger">*</span>
                                        </th>
                                        <th rowspan="2" ng-if="form.type_supplier_has_contract || form.type_customer_has_contract || form.type_employee_has_contract">
                                            <span ng-if="form.type_supplier_has_contract">Số hợp đồng nhập mua</span>
                                            <span ng-if="form.type_customer_has_contract || form.type_employee_has_contract">Số đơn hàng/Hợp đồng</span>
                                        </th>

                                        <th rowspan="2" ng-if="form.type_has_debt">
                                            <span ng-if="form.type == 1">Số tiền còn nợ</span>
                                            <span ng-if="form.type == 2">Công nợ còn lại</span>
                                            <span ng-if="form.type == 3">Số dư còn nợ</span>
                                            <span ng-if="form.type == 6 || form.type == 12">Số tiền còn lại</span>
                                        </th>

                                        <th colspan="<% form.is_foreign ? '2' : '' %>">
                                            Số tiền đề nghị chi <span class="text-danger">*</span>
                                        </th>
                                        <th rowspan="2" ng-if="!form.type_delivery">Ghi chú</th>
                                        <th rowspan="2" ng-if="!form.type_not_action">
                                            <span class="text-primary" style="cursor: pointer;" ng-click="form.addDetail()">
                                                <i class="fa fa-plus"></i>
                                            </span>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th ng-if="form.is_foreign">
                                            <% form.type_money_name %>
                                        </th>
                                        <th>VND</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="detail in form.details">
                                        <td class="text-left v-align-middle"><% $index + 1 %></td>

                                        <td class="v-align-middle text-center" ng-if="form.type_delivery">
                                            <div class="border-checkbox-section">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="detail.need_payment"
                                                    >
                                                    <label class="border-checkbox-label m-0" for="detail<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>

                                        <td ng-if="form.type_delivery">
                                            <span ng-bind-html="trustAsHtml(detail.link_delivery_trip)"></span>
                                        </td>
                                        <td ng-if="form.type_delivery" ng-click="showDeliveryTrip(detail)" class="cursor-pointer" title="xem chi tiết hạch toán"><% detail.other_delivery_trip_accounting_code ||  detail.delivery_trip_accounting_code%></td>
                                        <td ng-if="form.type_delivery" class="text-right"><% (detail.total_cost_transition) | my_number %></td>
                                        <td ng-if="form.type_delivery" class="text-right"><% detail.money_payed %></td>


                                        <td class="text-left v-align-middle" ng-if="form.type_customer_cash">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                                       value="<% detail.customer_code %> - <% detail.customer_name %>" disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="detail.chooseCustomer()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.customer_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type_employee_cash">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control" placeholder="Nhân viên..."
                                                       value="<% detail.employee_code %> - <% detail.employee_name %>" disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="detail.chooseEmployee()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.employee_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type_supplier_cash">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control" placeholder="Nhà cung cấp..."
                                                       value="<% detail.supplier_code %> - <% detail.supplier_name %>" disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="detail.chooseSupplier()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.supplier_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type == 3">
                                            <select class="form-control" ng-model="detail.work_id" ng-change="detail.clearData(['work_id'])">
                                                <option value="">Chọn vụ việc</option>
                                                <option value="1" ng-selected="detail.work_id == 1">Thưởng NVKD</option>
                                                <option value="2" ng-selected="detail.work_id == 2">Doanh số vượt trội</option>
                                            </select>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type_supplier_has_contract">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control"
                                                       placeholder="Hợp đồng..."
                                                       ng-model="detail.contract_code" disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="detail.showModalChooseContractImport()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.contractable_id'][0] %></strong>
                                            </span>

                                        </td>
                                        <td class="text-left v-align-middle" ng-if="form.type_customer_has_contract || form.type_employee_has_contract">
                                            <div class="d-flex">
                                                <div class="border-checkbox-section" ng-if="(form.type == 2 || form.type == 3) && detail.contract_type == 3">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="detail.is_payment_begin" ng-change="detail.changeTypePaymentBegin()">
                                                        <label class="border-checkbox-label m-0" for="detail<% $index %>">Chi đầu kỳ</label>
                                                    </div>
                                                </div>
                                                <div class="input-group mb-0">
                                                    <input type="text" class="form-control"
                                                           placeholder="Hợp đồng..."
                                                           ng-model="detail.contract_code" disabled>
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button"
                                                                ng-click="detail.showModalChooseContract()">
                                                            <i class="fa fa-search"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>

                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.contractable_id'][0] %></strong>
                                            </span>
                                            <table class="table table-bordered no-more-tables table-head-border" ng-if="(form.type == 2 || form.type == 3) && detail.contract_type == 3 && !detail.is_payment_begin">
                                                <thead>
                                                <tr>
                                                    <th>Số phiếu</th>
                                                    <th>Công nợ còn lại</th>
                                                    <th>Số tiền</th>
                                                    <th class="text-center v-align-middle">
                                                        <span class="text-primary" style="cursor: pointer;"
                                                              ng-click="detail.addProductExportRequest()"><i class="fa fa-plus"></i></span>
                                                    </th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr ng-repeat="bill in detail.product_export_requests">
                                                    <td class="text-left v-align-middle" style="width: 200px">

                                                        <div class="input-group mb-0">
                                                            <input type="text" class="form-control"
                                                                   placeholder="Phiếu YCXH..." ng-model="bill.product_export_request_code" disabled>
                                                            <span class="input-group-btn">
                                                            <button class="btn btn-default" type="button" ng-click="bill.showModalProductExportRequest()">
                                                                <i class="fa fa-search"></i>
                                                            </button>
                                                        </span>
                                                        </div>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['details.'+ $parent.$index +'.product_export_requests.'+$index+'.product_export_request_id'][0] %></strong>
                                                        </span>
                                                    </td>
                                                    <td class="text-right v-align-middle"><% bill.can_payment_money %></td>
                                                    <td class="v-align-middle">
                                                        <input type="text" class="form-control text-right" ng-model="bill.allocated_value" ng-disabled="bill.parent._payment_money_request == 0"/>
                                                        <span class="d-block text-primary text-right" ng-if="form.type_money_id && form.type_money_id != 1">
                                                            <% bill.allocated_value_exchange %> VND
                                                        </span>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['details.'+ $parent.$index +'.product_export_requests.'+$index+'.allocated_value'][0] %></strong>
                                                        </span>
                                                    </td>
                                                    <td class="text-center v-align-middle">
                                                        <span class="text-danger" style="cursor: pointer;" ng-click="detail.removeProductExportRequest($index)"><i class="fa fa-trash"></i></span>
                                                    </td>
                                                </tr>
                                                <tr ng-if="detail.product_export_requests.length == 0">
                                                    <td colspan="3">Không có dữ liệu</td>
                                                </tr>
                                                </tbody>
                                            </table>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.product_export_requests'][0] %></strong>
                                            </span>
                                        </td>

                                        <td class="text-right v-align-middle" ng-if="form.type_has_debt"><% detail.payment_money %></td>
                                        <td class="text-right v-align-middle">
                                            <input type="text" class="form-control text-right"
                                                   ng-model="detail.payment_money_request"/>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.payment_money_request'][0]  %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle"
                                            ng-if="form.is_foreign">
                                            <% detail.payment_money_request_exchange %>
                                        </td>
                                        <td class="v-align-middle" ng-if="!form.type_delivery">
                                            <input class="form-control" ng-model="detail.note" />
                                        </td>
                                        <td class="text-center v-align-middle" ng-if="!form.type_not_action">
                                            <a href="javascript:void(0)" class="text-danger ml-1"
                                               ng-click="form.removeDetail($index)">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr ng-if="form.type && form.type == 12">
                                        <td colspan="4" class="text-bold text-center">Tổng cộng</td>
                                        <td class="text-bold text-right"><% form.count_total_cost_transition  | number %></td>
                                        <td class="text-bold text-right"><% form.count_money_payed  | number %></td>
                                        <td class="text-bold text-right"><% form.total_payment_money | number %></td>
                                        <td class="text-bold text-right"><% form.total_payment_money_request | number %></td>
                                    </tr>
                                    <tr ng-if="form.type && (form.type == 1 || form.type == 2 || form.type == 6)">
                                        <td colspan="3" class="text-bold text-center" ng-if="form.type_payment == 1 && (form.type == 1 || form.type == 2)">Tổng cộng</td>
                                        <td colspan="2" class="text-bold text-center" ng-if="form.type == 6 || form.type_payment != 1 && (form.type == 1 || form.type == 2)">Tổng cộng</td>
                                        <td class="text-bold text-right"><% form.total_details.total_payment_money | number %></td>
                                        <td class="text-bold text-right"><% form.total_details.total_payment_money_request | number %></td>
                                        <td class="text-bold text-right" ng-if="form.is_foreign"><% form.total_details.total_payment_money_request_exchange | number %></td>
                                        <td class="text-bold text-right"></td>
                                        <td class="text-bold text-right"></td>
                                    </tr>
                                    <tr ng-if="form.details.length == 0">
                                        <td colspan="10">Không có dữ liệu</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.details[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-block" ng-if="!form.type || !form.type_payment">
                Chưa chọn loại thanh toán và hình thức thanh toán
            </div>
        </div>
    </div>
</div>
