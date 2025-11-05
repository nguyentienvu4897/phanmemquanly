<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4><% form.type_name %></h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#chung"
                        role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('chung')}">
                        <i class="fa fa-exclamation-circle" ng-if="tabHasError('chung')" title="Vui lòng kiểm tra lại mục này"></i> Thông tin chung <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item" ng-if="form.has_delivery">
                        <a class="nav-link" data-toggle="tab" href="#van_chuyen"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('van_chuyen')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('van_chuyen')" title="Vui lòng kiểm tra lại mục này"></i> Vận chuyển <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#boc_xep"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('boc_xep')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('boc_xep')" title="Vui lòng kiểm tra lại mục này"></i> Bốc xếp <span class="text-danger">(*)</span>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="chung">
                        <div class="row">
                            <div class="col-md-3" ng-if="form.type == 18">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Loại xuất</label>
                                    <select class="form-control select2" ng-model="form.type" disabled>
                                        <option value="">Loại yêu cầu</option>
                                        <option ng-repeat="type in types" ng-value="type.id" ng-selected="form.type == type.id">
                                            <% type.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.type[0] %></strong>
                                </span>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="!form.is_export_direct">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label" style="left: 40px;">Chọn phiếu xuất kho</label>
                                    <div class="input-group mb-0">
                                        <span class="input-group-btn">
                                            <button class="btn btn-info" type="button" ng-click="searchWarehouseExport.open()" ng-disabled="form.id">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                        <input type="text" class="form-control" placeholder="Phiếu xuất kho..."
                                            value="<% form.warehouse_export.code %>" disabled>
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button" ng-click="clearParent()" ng-disabled="form.id">
                                                <i class="fa fa-remove"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['warehouse_export_id']">
                                        <strong><% errors['warehouse_export_id'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                        <input class="border-checkbox" type="checkbox" id="xuat_thang" ng-model="form.is_export_direct" disabled>
                                        <label class="border-checkbox-label" for="xuat_thang">Xuất thẳng</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.type == 18 || form.type == 9 || form.type == 10">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Ngày hạch toán</label>
                                    <input class="form-control date" ng-model="form.accounting_date" disabled />
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.accounting_date[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.type == 18">
                                <div class="form-group custom-group">
                                    <label>Tài khoản nợ <span class="text-danger">(*)</span></label>
                                    <select class="select2 form-control"  ng-select2  ng-model="form.account_debt">
                                        <option value="">Tài khoản nợ</option>
                                        <option ng-repeat="ac in accounts_s" ng-value="ac.identify_number" ng-selected="ac.identify_number == form.account_debt"><% ac.name %></option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['account_debt'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.is_export_direct && !form.join_export_request.id">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label" style="left: 40px;">Chọn phiếu yêu cầu xuất hàng</label>
                                    <div class="input-group mb-0">
                                        <span class="input-group-btn">
                                            <button class="btn btn-info" type="button" ng-click="searchProductExportRequest.open()" ng-disabled="form.id">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                        <input type="text" class="form-control" placeholder="Phiếu yêu cầu xuất hàng..."
                                            value="<% form.product_export_request.code %>" disabled>
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button" ng-click="clearParent()" ng-disabled="form.id">
                                                <i class="fa fa-remove"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['product_export_request_id']">
                                        <strong><% errors['product_export_request_id'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.is_export_direct && form.join_export_request.id">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Phiếu yêu cầu xuất ghép</label>
                                    <div class="input-group mb-0">
                                        <div class="form-control"><a href="/admin/warehouse/join_export_requests/<% form.join_export_request.id %>/show"><% form.join_export_request.code %></a></div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['join_export_request_id']">
                                        <strong><% errors['join_export_request_id'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="!form.is_export_direct">
                                <div class="form-group custom-group" >
                                    <label>Thủ kho</label>
                                    <input class="form-control" ng-value="form.warehouse_export.employee_create.info.fullname" disabled>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="!form.is_export_direct">
                                <div class="form-group custom-group">
                                    <label>Kho</label>
                                    <input type="text" class="form-control" ng-model="form.warehouse_export.warehouse.name" disabled>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.type == 4">
                                <div class="form-group custom-group">
                                    <label>Hợp đồng mua</label>
                                    <input type="text" class="form-control" ng-model="form.contract_code" disabled>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.type == 4">
                                <div class="form-group custom-group">
                                    <label>Nhà cung cấp</label>
                                    <input type="text" class="form-control" value="<% form.supplier_code %> - <% form.supplier_name %>" disabled>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.has_contract">
                                <div class="form-group custom-group">
                                    <label>Hợp đồng</label>
                                    <div class="form-control">
                                        <span ng-bind-html="trustAsHtml(form.contract.link || form.firm_contract.link || form.wr_service_contract.link)"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.has_customer && !form.is_export_direct">
                                <div class="form-group custom-group">
                                    <label>Khách hàng</label>
                                    <input type="text" class="form-control" ng-model="form.warehouse_export.customer.fullnames" disabled>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.has_customer && form.is_export_direct">
                                <div class="form-group custom-group">
                                    <label>Khách hàng</label>
                                    <input type="text" class="form-control" ng-model="form.product_export_request.customer.fullnames" disabled>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.has_contract">
                                <div class="form-group custom-group">
                                    <label>NVKD</label>
                                    <input type="text" class="form-control" ng-model="form.employee_create_contract.fullname" disabled>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="!form.is_export_direct">
                                <div class="form-group custom-group">
                                    <label>Người nhận hàng</label>
                                    <input type="text" class="form-control" ng-model="form.warehouse_export.receiver.info.fullname" disabled>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.type == 18">
                                <div class="form-group custom-group">
                                    <label>Tài khoản có <span class="text-danger">(*)</span></label>
                                    <select class="select2 form-control" ng-select2 ng-model="form.account_has">
                                        <option value="">Tài khoản có</option>
                                        <option ng-repeat="ac in accounts_s" ng-value="ac.identify_number" ng-selected="ac.identify_number == form.account_has"><% ac.name %></option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['account_has'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.type == 9 || form.type == 10">
                                <div class="form-group custom-group">
                                    <label>Tài khoản nợ <span class="text-danger">(*)</span></label>
                                    <select class="select2 form-control" ng-select2 ng-model="form.account_debt">
                                        <option value="">Tài khoản nợ</option>
                                        <option ng-repeat="ac in accounts_s" ng-value="ac.identify_number" ng-selected="ac.identify_number == form.account_debt"><% ac.name %></option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['account_debt'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Người yêu cầu</label>
                                    <input type="text" class="form-control" ng-model="form.export_requester" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Phòng ban</label>
                                    <input type="text" class="form-control" ng-model="form.export_request_department" disabled>
                                </div>
                            </div>
                            <div class="col-md-3"  ng-if="form.type == 18">
                                <div class="form-group custom-group">
                                    <label>Mã phí</label>
                                    <div class="input-group mb-0">
                                        <select class="select2 form-control" ng-model="form.cost_debt_id" ng-select2>
                                            <option value="">Chọn mã phí</option>
                                            <option ng-repeat="c in cost_debts" ng-value="c.id" ng-selected="c.id == form.cost_debt_id"><% c.name %></option>
                                        </select>
                                        <span class="input-group-addon" ng-click="addCostDebts()" title="Thêm nhanh"><i class="fa fa-plus" ></i></span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['cost_debt_id'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.type == 18 || form.type == 9 || form.type == 10">
                                <div class="form-group custom-group">
                                    <label>Mã Vụ việc</label>
                                    <div class="input-group mb-0">
                                        <select class="select2 form-control" ng-select2 ng-model="form.work">
                                            <option value="">Chọn vụ việc</option>
                                            <option ng-repeat="w in works" value="<% w.id %>" ng-selected="w.id == form.work"><% w.code %> - <% w.name %></option>
                                        </select>
                                        <span class="input-group-addon" ng-click="addWorks()" title="Thêm nhanh"><i class="fa fa-plus"></i></span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['work'][0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3" ng-if="form.type == 7">
                                <div class="form-group custom-group">
                                    <label class="required-label">Hệ số điều chuyển</label>
                                    <input type="number" step=".001" class="form-control" ng-model="form._branch_transfer_coefficient">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['branch_transfer_coefficient'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.has_contract">
                                <div class="form-group custom-group" >
                                    <label class="form-label">Tỷ giá</label>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control" placeholder="Tỷ giá"
                                               value="1" disabled>
                                        <span class="input-group-btn">
                                            <button class="btn btn-primary" type="button">VND</button>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label>Ghi chú</label>
                                    <input type="text" class="form-control" ng-model="form.note" />
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['note']">
                                        <strong><% errors['note'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6" ng-if="form.type == 18">
                                <div class="form-group custom-group">
                                    <label class="form-label">File đính kèm: </label>
                                    <div class="d-flex">
                                        <div class="document-item" ng-repeat="d in form.documents">
                                            <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                                <i class="fa fa-times"></i>
                                            </a>
                                            <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                            <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                        </div>
                                        <div class="document-item" ng-repeat="d in addition_attachments"
                                            title="<% d.name ? d.name : 'Chọn file' %>"
                                            ng-class="{'error': errors && errors['attachments.' + $index]}">
                                            <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i
                                                    class="fa fa-times"></i></a>
                                            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                                for="document<% $index %>" ng-if="!d.name"></label>
                                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                                for="document<% $index %>" ng-if="d.name"></label>
                                            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                                for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                            <input class="d-none attachments" data-index="<% $index %>" type="file"
                                                accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx" id="document<% $index %>" name="attachments[]">
                                        </div>
                                        <div class="document-item">
                                            <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                            ng-click="addFile()"></a>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                    <strong><% errors['attachments'][0] %></strong>
                                </span>
                                </div>
                            </div>

                        </div>
                        <hr>
                        <div class="row" ng-if="form.type == 1">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <b>Tài khoản nợ: </b>1311
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <b>Tài khoản doanh thu: </b>5111
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <b>Tài khoản kho: </b>1561
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <b>Tài khoản thuế: </b>33311
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <b>Tài khoản giá vốn: </b>632
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <b>Tài khoản chiết khấu: </b>5211
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <b>Tài khoản giảm giá: </b>5213
                                </div>
                            </div>
                        </div>
                        <div class="row" ng-if="form.type == 2">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <b>Tài khoản giá vốn: </b>632
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <b>Tài khoản kho: </b>1561
                                </div>
                            </div>
                        </div>
                        <div class="row" ng-if="form.type == 3">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <b>Tài khoản nợ: </b>157
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <b>Tài khoản kho: </b>1561
                                </div>
                            </div>
                        </div>
                        <div class="row" ng-if="form.type == 4">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <b>Tài khoản nợ: </b>3311
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <b>Tài khoản kho: </b>1561
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <b>Tài khoản kho: </b>1331
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="tab-pane p-0" id="van_chuyen">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label>Số Km dự kiến</label>
                                    <input type="text" class="form-control" ng-value="form.warehouse_export.total_km_expected | number" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label>Số Km chốt</label>
                                    <input type="text" class="form-control" ng-value="form.warehouse_export.total_km_actual | number" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label>Chi phí vận chuyển thực tế</label>
                                    <input type="text" class="form-control" ng-value="form.total_cost_transition | number" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label>Thuế</label>
                                    <input type="text" class="form-control" ng-value="form.delivery_tax | number" disabled>
                                </div>
                            </div>
                            <div class="col-md-4" ng-if="form.delivery_cost">
                                <div class="form-group custom-group">
                                    <label>Chi phí vận chuyển trên hợp đồng </label>
                                    <input type="text" class="form-control" ng-value="form.delivery_cost | my_number" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="required-label">Nhân viên chịu phí </label>
                                    <input type="text" class="form-control" ng-value="form.payer_employee_amount | my_number" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="required-label">Công ty chịu phí </label>
                                    <input type="text" class="form-control" ng-value="form.payer_company_amount | my_number" disabled>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <label><b>Chi tiết</b></label>
                        <div class="border mb-1 p-2" ng-repeat="t in form.trips">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group custom-group">
                                        <label>Chuyến xe </label>
                                        <div class="form-control">
                                            <a href="/admin/warehouse/delivery_trips/<% t.trip.id %>/show" target="_blank">
                                                <% t.trip.name %>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group custom-group">
                                        <label>Nhân viên chịu phí </label>
                                        <input type="text" class="form-control" ng-value="t.payer_employee_amount | my_number" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group custom-group">
                                        <label>Công ty chịu phí </label>
                                        <input type="text" class="form-control" ng-value="t.payer_company_amount | my_number" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="boc_xep">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Loại hình thuê</label>
                                    <select class="select2 form-control arrange-delivery-rent-type" ng-model='form.arrange_delivery.rent_type' ng-change="changeRentType()">
                                        <option value="">Loại hình thuê</option>
                                        <option value="1" ng-selected="form.arrange_delivery.rent_type == 1">Công ty</option>
                                        <option value="2" ng-selected="form.arrange_delivery.rent_type == 2">Thuê ngoài</option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['arrange_delivery.rent_type'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Nhà cung cấp</label>
                                    <select class="select2 form-control arrange-delivery-supplier-id" ng-model="form.arrange_delivery.supplier_id" ng-disabled="form.arrange_delivery.rent_type == 1">
                                        <option value="" >Nhà cung cấp</option>
                                        <option ng-repeat="s in supplies" ng-value="s.id" ng-selected="s.id == form.arrange_delivery.supplier_id">
                                            <% s.code +' '+ s.fullname %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['arrange_delivery.supplier_id'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Loại bốc xếp</label>
                                    <select class="select2 form-control arrange-delivery-arrange-type" ng-model="form.arrange_delivery.arrange_type" ng-change="change(form.arrange_delivery.arrange_type)">
                                        <option value="">Loại bốc xếp</option>
                                        <option ng-repeat="a in arrangeDeliveries" ng-value="a.id" ng-selected="a.id == form.arrange_delivery.arrange_type">
                                            <% a.type_name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['arrange_delivery.arrange_type'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Khối lượng hàng (Tấn)</label>
                                    <input type="text" only-number decimal-upto="2" class="form-control text-right" ng-model="form.arrange_delivery.weight">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['arrange_delivery.weight'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Đơn giá bốc xếp</label>
                                    <input type="text" class="form-control text-right" ng-model="form.arrange_delivery.price" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Số tiền</label>
                                    <input type="text" class="form-control text-right" ng-model="form.arrange_delivery.total_money" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>VAT</label>
                                    <div class="input-group mb-0">
                                        <input class="form-control text-right" type="text" only-number decimal-upto="2" ng-model="form.arrange_delivery.vat">
                                        <span class="input-group-addon">%</span>
                                        <input class="form-control text-right" type="text" value="<% form.arrange_delivery.vat_price %>" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Số tiền sau VAT</label>
                                    <input type="text" class="form-control text-right" ng-model="form.arrange_delivery.after_total_money" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tài khoản nợ <span class="text-danger">(*)</span></label>
                                    <select class="select2 form-control arrange-delivery-account" ng-model="form.arrange_delivery.account">
                                        <option value="">Tài khoản nợ</option>
                                        <option ng-repeat="ac in accounts" ng-value="ac.identify_number" ng-selected="ac.identify_number == form.arrange_delivery.account"><% ac.identify_number +' - '+ ac.name %></option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['arrange_delivery.account'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Mã phí</label>
                                    <div class="input-group mb-0">
                                        <select class="select2 form-control" ng-model="form.arrange_delivery.cost_debt">
                                            <option value="">Chọn mã phí</option>
                                            <option ng-repeat="c in cost_debts" ng-value="c.id" ng-selected="c.id == form.arrange_delivery.cost_debt"><% c.name %></option>
                                        </select>
                                        <span class="input-group-addon" ng-click="addCostDebts()" title="Thêm nhanh"><i class="fa fa-plus" ></i></span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['arrange_delivery.cost_debt'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Vụ việc</label>
                                    <div class="input-group mb-0">
                                        <select class="select2 form-control" ng-model="form.arrange_delivery.work">
                                            <option value="">Chọn vụ việc</option>
                                            <option ng-repeat="w in works" ng-value="w.id" ng-selected="w.id == form.arrange_delivery.work"><% w.name %></option>
                                        </select>
                                        <span class="input-group-addon" ng-click="addWorks()" title="Thêm nhanh"><i class="fa fa-plus"></i></span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['arrange_delivery.work'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="card-header d-flex align-items-center">
                            <h4>Bảng chi tiết người nhận việc</h4>
                        </div>



                        <div class="card-block">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th class="space-normal">STT</th>
                                        <th class="td-width-300">Nhân viên
                                            <span ng-if="!show" class="text-primary cursor-pointer f-14" ng-click="form.chooseEmployee()"><i class="fa fa-plus"></i></span></th>
                                        <th class="space-normal">Số tiền</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="item in form.executors">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="v-align-middle">
                                            <% item.employee_name %>
                                        </td>
                                        <td class="v-align-middle text-right">
                                            <input type="text" class="form-control" ng-model="item.employee_price"/>
                                            <span class="invalid-feedback d-block" role="alert" >
                                                <strong><% errors['executors.' + $index + '.employee_price'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <span ng-if="!show" class="text-danger cursor-pointer f-14" ng-click="form.removeExecutor($index)"><i class="fa fa-remove"></i></span>
                                        </td>
                                    </tr>

                                    <tr ng-if="form.executors.length == 0">
                                        <td colspan="5">
                                            Không có dữ liệu
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['executors'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                           role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                        <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true"
                           ng-class="{'active': form.active_product == $index}" >
                            <% tab.name %>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div ng-if="form.warehouse_export.id || form.product_export_request.id || form.join_export_request.id" class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border table-hover">
                                <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2" class="td-width-150">Tên hàng hóa</th>
                                    <th rowspan="2">Model</th>
                                    <th rowspan="2">Mã hàng hóa</th>
                                    <th rowspan="2">ĐV tính</th>
                                    <th rowspan="2" ng-if="form.is_sale">Giá niêm yết</th>
                                    <th rowspan="2" ng-if="form.showAllocatedPrice">Đơn giá bán</th>
                                    <th rowspan="2" ng-if="form.showAllocatedPrice">Thành tiền bán</th>

                                    <th ng-if="form.type == 4" >VAT</th>

                                    <th rowspan="2" ng-if="form.type == 17">Chiết khấu</th>
                                    <th rowspan="2" ng-if="form.is_sale">Giảm giá</th>
                                    <th rowspan="2" ng-if="form.type == 3">Đơn giá</th>
                                    <th rowspan="2" ng-if="form.type == 3">Thành tiền</th>
                                    <th rowspan="2">SL đề nghị</th>
                                    <th rowspan="2">SL thực xuất</th>
                                    <th rowspan="2" ng-if="!form.is_export_base_unit">ĐV cơ bản</th>
                                    <th rowspan="2" ng-if="!form.is_export_base_unit">SL theo ĐV cơ bản</th>
                                    <th colspan="2" ng-if="!form.is_export_direct && form.type != 9 && form.type != 10">Chi tiết xuất</th>
                                    <th ng-if="form.type == 4">Chi phí</th>
                                    <th rowspan="2" class="td-width-200">Kho kế toán</th>
                                    <th rowspan="2">SL được xuất</th>
                                    <th rowspan="2" class="td-width-100">Số lượng</th>
                                    <th rowspan="2" ng-if="form.type == 9 || form.type == 10" class="td-width-100">Tài khoản có</th>
                                    <th colspan="2" ng-if="!form.is_export_direct && form.type != 9 && form.type != 10">Chi tiết xuất</th>
                                </tr>
                                <tr>
                                    <th ng-if="form.type == 4">%</th>
                                    <th ng-if="!form.is_export_direct && form.type != 9 && form.type != 10">Từ SL tồn kho</th>
                                    <th ng-if="!form.is_export_direct && form.type != 9 && form.type != 10"><% form.type != 12 ? 'Từ SL giữ' : 'Từ SL gửi' %></th>
                                    <th ng-if="!form.is_export_direct && form.type != 9 && form.type != 10">Từ SL tồn kho</th>
                                    <th ng-if="!form.is_export_direct && form.type != 9 && form.type != 10"><% form.type != 12 ? 'Từ SL giữ' : 'Từ SL gửi' %></th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product in form.products" ng-class="{'invalid': product.invalid}">
                                        <td rowspan="<% product.rowSpan %>"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowSpan %>" class="td-width-150"><% product.product_name %></td>
                                        <td rowspan="<% product.rowSpan %>"><% product.model_name %></td>
                                        <td rowspan="<% product.rowSpan %>"><% product.code %></td>
                                        <td rowspan="<% product.rowSpan %>"><% product.unit_name %></td>
                                        <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.is_sale"><% product.price | number:0 %></td>

                                        <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.showAllocatedPrice"><% product.price_after_extra | number:0 %></td>
                                        <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.showAllocatedPrice"><% product.total_amount_after_extra | number:0 %></td>
                                        <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.type == 17"><% product.rebate_price | number:0 %></td>
                                        <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.is_sale"><% (product.discount_price) | number:0 %></td>
                                        <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.type == 3"><% product.price | number:0 %></td>
                                        <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.type == 3"><% product.total_amount | number:0 %></td>

                                        <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.type == 4"><% product.vat_percent | my_number %></td>

                                        <td rowspan="<% product.rowSpan %>" class="text-center"><% product.request_qty | number %></td>
                                        <td rowspan="<% product.rowSpan %>" class="text-center">
                                            <% product.qty | number %>
                                            <div ng-if="product.qty > 0">
                                                <span class="btn-link cursor-pointer" ng-click="product.addAccWarehouse()"><i class="fa fa-plus"></i>Thêm kho</span>
                                            </div>
                                        </td>
                                        <td rowspan="<% product.rowSpan %>" ng-if="!form.is_export_base_unit"><% product.base_unit_name %></td>
                                        <td rowspan="<% product.rowSpan %>" class="text-center" ng-if="!form.is_export_base_unit"><% product.export_qty | number:0 %></td>
                                        <td rowspan="<% product.rowSpan %>" class="text-center" ng-if="!form.is_export_direct && form.type != 9 && form.type != 10"><% product.export_from_stock | number %> <% product.base_unit_name %></td>
                                        <td rowspan="<% product.rowSpan %>" class="text-center" ng-if="!form.is_export_direct && form.type != 9 && form.type != 10">
                                            <span ng-if="form.type != 12">
                                                <% product.export_from_prepick | number %> <% product.base_unit_name %>
                                            </span>
                                            <span ng-if="form.type == 12">
                                                <% product.export_from_hold | number %> <% product.base_unit_name %>
                                            </span>

                                        </td>
                                        <td rowspan="<% product.rowSpan %>" class="text-right" ng-if="form.type == 4"><% product.total_inland_cost | number:0 %></td>
                                        <td rowspan="<% product.rowSpan %>" ng-if="product.acc_warehouses.length == 0">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['lots.' + $index + '.acc_warehouses'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr ng-if="product.acc_warehouses.length > 0 && product.qty > 0" ng-repeat="warehouse in product.acc_warehouses" ng-class="{'invalid' : warehouse.invalid}">
                                        <td class="td-width-200">
                                            <div class="d-flex align-items-center">
                                                <select class="form-control acc-warehouse-<% $index %>" ng-select2 ng-model="warehouse.accounting_warehouse_id" ng-change="warehouse.autoFillAccWarehouse($parent.$parent.$index, $index);warehouse.accountingWarehouseChange()">
                                                    <option value="">Chọn kho kế toán</option>
                                                    <option ng-repeat="w in accounting_warehouses" value="<% w.id %>" ng-selected="w.id == warehouse.accounting_warehouse_id" title="<% w.full_name %>">
                                                        <% w.code %>
                                                    </option>
                                                </select>
                                                <span class="text-danger cursor-pointer ml-1" ng-click="product.removeAccWarehouse($index)"><i class="fa fa-remove"></i></span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['lots.' + $parent.$index + '.acc_warehouses.' + $index + '.accounting_warehouse_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span ng-if="form.is_export_direct"> <% warehouse.in_warehouse | numberOrHyphen %></span>
                                            <span ng-if="!form.is_export_direct"> <% warehouse.in_stock | numberOrHyphen %></span>
                                        </td>
                                        <td class="td-width-100">
                                            <input class="form-control" ng-model="warehouse.qty" ng-change="form.calculatePrepickQty()"/>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['lots.' + $parent.$index + '.acc_warehouses.' + $index + '.qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td ng-if="form.type == 9 || form.type == 10">
                                            <select class="select2 form-control"  ng-select2  ng-model="warehouse.account_has">
                                                <option value="">Tài khoản có</option>
                                                <option ng-repeat="ac in accounts_s" ng-value="ac.identify_number" ng-selected="ac.identify_number == warehouse.account_has"><% ac.name %></option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['lots.' + $parent.$index + '.acc_warehouses.' + $index + '.account_has'][0] %></strong>
                                            </span>
                                        </td>
                                        <td ng-if="!form.is_export_direct && form.type != 9 && form.type != 10"><% warehouse.export_from_stock | number %> <% product.base_unit_name %></td>
                                        <td ng-if="!form.is_export_direct && form.type != 9 && form.type != 10">
                                            <span ng-if="form.type != 12">
                                                <% warehouse.export_from_prepick | number %> <% product.base_unit_name %>
                                            </span>
                                            <span ng-if="form.type == 12">
                                                <% warehouse.export_from_hold | number %> <% product.base_unit_name %>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="(form.vat_percent > 0 || form.vat_percent_inland_cost > 0) && (form.is_sale || form.showAllocatedPrice)">
                                        <td colspan="<% form.is_sale ? 8 : 6 %>" class="text-center"><b>Thành tiền</b></td>
                                        <td class="text-right"><b><% form.sum_amount_after_extra | number:0 %></b></td>
                                        <td colspan="<% !form.is_export_base_unit ? 6 : 4 %>"></td>
                                        <td class="text-right" ng-if="form.type == 4"><b><% form.sum_inland_cost_before_vat | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="(form.vat_percent > 0 || form.vat_percent_inland_cost > 0) && (form.is_sale || form.showAllocatedPrice)">
                                        <td colspan="<% form.is_sale ? 8 : 6 %>" class="text-center"><b>VAT (<% form.vat_percent | number:2 %>%)</b></td>
                                        <td class="text-right"><b><% form.sum_amount_after_extra_vat | number:0 %></b></td>
                                        <td colspan="<% !form.is_export_base_unit ? 6 : 4 %>"></td>
                                        <td class="text-right" ng-if="form.type == 4">
                                            <b>VAT(<% form.vat_percent_inland_cost %>%) &nbsp;&nbsp;&nbsp; <% form.vat_inland_cost | number:0 %></b>
                                        </td>
                                    </tr>
                                    <tr ng-if="form.products.length && (form.is_sale || form.showAllocatedPrice)">
                                        <td colspan="<% form.is_sale ? 8 : 6 %>" class="text-center"><b>Tổng cộng</b></td>
                                        <td class="text-right"><b><% form.sum_amount_after_extra_after_vat | number:0 %></b></td>
                                        <td colspan="<% !form.is_export_base_unit ? 6 : 4 %>"></td>
                                        <td class="text-right" ng-if="form.type == 4"><b><% form.sum_inland_cost_after_vat | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.products.length && form.type == 3">
                                        <td colspan="6" class="text-center"><b>Tổng cộng</b></td>
                                        <td class="text-right"><b><% form.sum_amount | number:0 %></b></td>
                                    </tr>

                                    <tr ng-if="(form.sale_invoice_percent > 0 || form.sale_invoice > 0) && (form.is_sale || form.showAllocatedPrice) && form.type != 17">
                                        <td colspan="<% form.is_sale ? 8 : 6 %>" class="text-center"><b>Giảm giá (<% form.sale_invoice_percent | my_number %>%)</b></td>
                                        <td class="text-right"><b><% (form.sum_amount_after_extra * form.sale_invoice / form.cost_after_commission) | number:0 %></b></td>
                                        <td colspan="<% !form.is_export_base_unit ? 6 : 4 %>"></td>
                                        <td class="text-right" ng-if="form.type == 4"></td>
                                    </tr>
                                    <tr ng-if="form.type == 17 && form.rebate_price > 0">
                                        <td colspan="8" class="text-center"><b>Chiết khấu</b></td>
                                        <td class="text-right"><b><% form.rebate_price | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.type == 17 && form.sale_invoice > 0">
                                        <td colspan="8" class="text-center"><b>Giảm giá</b></td>
                                        <td class="text-right"><b><% form.sale_invoice | number:0 %></b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="tab_product<% $index %>" ng-repeat="tab in form.tabs track by $index">
                        <div ng-if="form.warehouse_export.id || form.product_export_request.id" class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border table-hover">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th style="min-width: 150px">Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>ĐV tính</th>
                                    <th ng-if="form.is_sale">Giá niêm yết</th>
                                    <th ng-if="form.is_sale">Giảm giá</th>
                                    <th ng-if="form.showAllocatedPrice">Đơn giá bán</th>
                                    <th ng-if="form.showAllocatedPrice">Thành tiền bán</th>
                                    <th ng-if="form.type == 3">Đơn giá</th>
                                    <th ng-if="form.type == 3">Thành tiền</th>
                                    <th>SL đề nghị</th>
                                    <th>SL thực xuất</th>
                                    <th ng-if="!form.is_export_base_unit">ĐV cơ bản</th>
                                    <th ng-if="!form.is_export_base_unit">SL theo ĐV cơ bản</th>
                                    <th ng-if="form.type == 4">Chi phí</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="product in tab.products">
                                    <td><% $index + 1 %></td>
                                    <td><% product.contract_product.product_name %></td>
                                    <td><% product.contract_product.model_name %></td>
                                    <td><% product.contract_product.code %></td>
                                    <td><% product.contract_product.unit_name %></td>
                                    <td class="text-right" ng-if="form.is_sale"><% product.contract_product.price | number:0 %></td>
                                    <td class="text-right" ng-if="form.is_sale"><% (product.discount_price) | number:0 %></td>
                                    <td class="text-right" ng-if="form.showAllocatedPrice"><% product.price_after_extra | number:0 %></td>
                                    <td class="text-right" ng-if="form.showAllocatedPrice"><% product.total_amount_after_extra | number:0 %></td>
                                    <td class="text-right" ng-if="form.type == 3"><% product.price | number:0 %></td>
                                    <td class="text-right" ng-if="form.type == 3"><% product.total_amount | number:0 %></td>
                                    <td class="text-center"><% product.request_qty | number %></td>
                                    <td class="text-center"><% product.qty | number %></td>
                                    <td ng-if="!form.is_export_base_unit"><% product.contract_product.base_unit_name %></td>
                                    <td class="text-center" ng-if="!form.is_export_base_unit"><% product.contract_product.export_qty | number %></td>
                                    <td class="text-right" ng-if="form.type == 4"><% product.total_inland_cost | number:0 %></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div ng-if="!form.warehouse_export.id && !form.is_export_direct">Chưa chọn phiếu xuất kho</div>
                <div ng-if="!form.product_export_request.id && form.is_export_direct && form.type != 9">Chưa chọn phiếu yêu cầu xuất hàng</div>
                <div ng-if="!form.join_export_request.id && form.is_export_direct && form.type == 9">Chưa chọn phiếu yêu cầu xuất ghép</div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['lots'][0] %></strong>
                </span>
            </div>
        </div>

        <div class="card" ng-if="form_approve">
            <div class="card-header">
                <h4>Thông tin hạch toán</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    @include('partials.sale.support_accounting.index', ['object_name' => 'form_approve', 'is_preview' => true])
                </div>
            </div>
        </div>
    </div>
</div>
@include('accounting.cost_debts.modal_popup')
@include('accounting.works.modal_popup')
