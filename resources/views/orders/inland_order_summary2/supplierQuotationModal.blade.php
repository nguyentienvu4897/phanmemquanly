<div class="modal fade" id="supplierQuotation" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="semi-bold">In yêu cầu báo giá</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nhà cung cấp <span class="text-danger">(*)</span></label>
                    <select class="select2-in-modal form-control" ng-model="form.supplier_id" ng-change="changeSupplier(form)">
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

                <div class="form-group" ng-if="form.export_type == 3 || form.export_type == 4">
                    <label class="form-label">Hợp đồng nguyên tắc</label>
                    <select class="select2-dynamic-modal form-control" ng-model="form.contract_id"
                         >
                        <option value="">Chọn hợp đồng</option>
                        <option ng-repeat="contract in ruleContracts" ng-value="contract.id"
                        >
                            <% contract.code %>
                        </option>
                    </select>
                </div>

                <div class="form-group" ng-if="form.export_type == 3 || form.export_type == 4">
                    <label class="form-label">VAT</label>
                    <input type="number" class="form-control" ng-model="form.vat">
                </div>

                <div class="form-group" ng-if="form.export_type == 3 || form.export_type == 4">
                    <label class="form-label">Địa điểm giao hàng</label>
                    <input type="text" class="form-control" ng-model="form.place">
                </div>

                <div class="form-group" ng-if="form.export_type == 4">
                    <label class="form-label">Số PO</label>
                    <input type="text" class="form-control" ng-model="form.po_number">
                </div>

                <div class="form-group" ng-if="form.export_type == 4">
                    <label class="form-label">Ghi chú</label>
                    <input type="text" class="form-control" ng-model="form.note">
                </div>

                <div class="form-group" ng-if="form.export_type == 3">
                    <label class="form-label">Loại đơn hàng</label>
                    <input type="text" class="form-control" ng-model="form.order_type">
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
                    href="/admin/orders/inland_order_summary2/<% form.id %>/printQuotation?supplier=<% form.supplier_id %>&lang=<% form.lang || 'en' %>&contact_id=<% form.contact_id || '' %>&export_type=<% form.export_type %>&vat=<% form.vat %>&place=<% form.place %>&note=<% form.note %>&po_number=<% form.po_number %>&order_type=<% form.order_type %>&contract_id=<% form.contract_id %>">
                    <i class="fa fa-print"></i>   In
                </a>
                <a class="btn btn-success d-none" target="_blank" id="exportQuotation"
                    href="/admin/orders/inland_order_summary2/<% form.id %>/exportQuotation?supplier=<% form.supplier_id %>&lang=<% form.lang || 'en' %>&contact_id=<% form.contact_id || '' %>&export_type=<% form.export_type %>&vat=<% form.vat %>&place=<% form.place %>&note=<% form.note %>&po_number=<% form.po_number %>&order_type=<% form.order_type %>">
                    <i class="fa fa-print"></i>   Xuất Excel
                </a>
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>   Hủy</button>
            </div>
        </div>
    </div>
</div>
