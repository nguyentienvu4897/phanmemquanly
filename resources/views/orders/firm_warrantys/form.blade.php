<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label" style="left: 40px;">Phiếu yêu cầu</label>
                            <div class="input-group mb-0">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="openFirmWarrantyRequest()" ng-disabled="show || isDisabled">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <div class="form-control">
                                    <a class="p-0" href="/admin/orders/firm_warranty_requests/<% form.firm_warranty_request_id %>/show" target="_blank">
                                        <% form.firm_warranty_request_code %>
                                    </a>
                                </div>


                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="form.clearRequest()" ng-disabled="show || isDisabled">
                                        <i class="fa fa-remove"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['firm_warranty_request_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Nhà cung cấp</label>
                            <select class="form-control select2-dynamic" ng-model="form.supplier_id" ng-disabled="show">
                                <option value="">Chọn nhà cung cấp</option>
                                <option ng-repeat="m in suppliers" ng-value="m.id" ng-selected="form.supplier_id == m.id">
                                    <% m.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['supplier_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Thương hiệu</label>
                            <select class="form-control select2-dynamic" ng-model="form.brand_id" disabled>
                                <option value="">Chọn thương hiệu</option>
                                <option ng-repeat="m in brands" ng-value="m.id" ng-selected="form.brand_id == m.id">
                                    <% m.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['brand_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Hãng sản xuất</label>
                            <select class="form-control select2-dynamic" ng-model="form.manufacture_id" ng-change="form.changeForm(); getDeputy();" disabled>
                                <option value="">Chọn hãng sản xuất</option>
                                <option ng-repeat="m in manufactures" ng-value="m.id" ng-selected="form.manufacture_id == m.id">
                                    <% m.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['manufacture_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Người nhận đơn</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người nhận đơn hàng..."
                                    ng-value="form.approver_request.info.fullname || form.approver_request.name" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['approver_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Người mua hàng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người mua hàng..."
                                    ng-value="form.buyer.info.fullname" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Người yêu cầu</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người yêu cầu..."
                                    ng-value="form.creator" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Phòng yêu cầu</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Phòng yêu cầu..."
                                    ng-value="form.department_creator" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text" ng-model="form.note" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Nội dung thư</label>
                            <textarea class="form-control" type="text" ng-model="form.content" ng-disabled="show"></textarea>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['content']">
                                <strong><% errors['content'][0] %></strong>
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="card">

            <div class="card-block">
                <div class="table-responsive basic-table">
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th class="td-width-300">Hàng hóa cần bảo hành <span class="text-danger">(*)</span></th>
                            <th class="td-width-150">Số serial</th>
                            <th class="td-width-350">Nội dung cần bảo hành <span class="text-danger">(*)</span></th>
                            <th class="td-width-350">Khách hàng</th>
                            <th class="td-width-350">Hợp đồng</th>
                            <th class="space-normal">File đính kèm</th>
                            <th class="td-width-100">Hàng tồn trong kho</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="(pIndex, product) in form.products">
                                <td><% $index + 1 %></td>
                                <td class="td-width-300">
                                    <div><b><% product.product_name %></b></div>
                                    <div><b>Tên TA:</b> <% (product.product.english_name || product.english_name) | stringOrHyphen %></div>
                                    <div><b>Model: </b> <% product.model.name || product.model_name %></div>
                                    <div><b>Code đặt hàng: </b><% product.all_barcodes | stringOrHyphen %></div>
                                    <div><b>Mã hàng: </b><% product.code || product.product_code %></div>
                                    <div><b>ĐVT: </b><% product.unit_name %></div>
                                    <div ng-if="product.product_note">
                                        <b>Ghi chú hàng hóa:</b> <% product.product_note %>
                                    </div>
                                    <button type="button" class="btn btn-link btn-mini d-block"
                                        ng-click="product.showNote = !product.showNote" title="<% product.note %>" ng-disabled="show">
                                        <i class="fa fa-pencil"></i> <% product.note || "Ghi chú" %>
                                    </button>
                                    <input class="form-control" type="text" ng-if="product.showNote"
                                        ng-model="product.note" ng-blur="product.showNote = false">

                                </td>

                                <td class="d-flex justify-content-between">
                                    <input class="td-width-150 form-control" ng-model="product.serial" ng-disabled="show" />
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + pIndex + '.serial'][0] %></strong>
                                    </span>
                                </td>
                                <td class="text-right td-width-350">
                                    <textarea class="form-control" rows="3" ng-model="product.content" ng-disabled="show"></textarea>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + pIndex + '.content'][0] %></strong>
                                    </span>
                                </td>

                                <td class="text-right">
                                    <div class="input-group mb-0">
                                        <span class="input-group-btn">
                                            <button class="btn btn-info" type="button" ng-click="setCurrent(product);addCustomers()" ng-disabled="show">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                        <input type="text" class="form-control" placeholder="Khách hàng"
                                            value="<% product.customer_code %> - <% product.customer_name %>" disabled>

                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button" ng-click="product.clearCustomer()" ng-disabled="show">
                                                <i class="fa fa-remove"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + pIndex + '.customer_id'][0] %></strong>
                                    </span>
                                </td>
                                <td class="td-width-350">
                                    <div class="input-group mb-0">
                                        <span class="input-group-btn">
                                            <button class="btn btn-info" type="button" ng-click="product.searchContractAll()" ng-disabled="show" >
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                        <input type="text" class="form-control" placeholder="Chọn hợp đồng"
                                            value="<% product.contractable_code %>" disabled>

                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button" ng-click="product.clearContract()" ng-disabled="show">
                                                <i class="fa fa-remove"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <div ng-if="product.handover_date" class="mt-2"><b>Ngày bàn giao: </b><% product.handover_date | toDate | date:'dd/MM/yyyy' %></div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + pIndex + '.contractable_id'][0] %></strong>
                                    </span>
                                </td>
                                <td class="td-width-125">
                                    <div ng-repeat="(dIndex, d) in product.documents track by $index">
                                        <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o"></a>
                                        <a href="<% d %>" target="_blank" class="mt-1" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="border-checkbox-section" title="hàng tồn trong kho">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="in_stock" ng-model="product.in_stock" ng-disabled="show">
                                            <label class="border-checkbox-label m-0" for="in_stock"></label>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th></th>
                                <th class="text-left">Bảo hành bằng hàng
                                    <button class="btn btn-link text-success p-0" style="font-size: 18px;" type="button" title="Chọn hàng hóa" ng-if="!show"
                                        ng-click="form.type_add='item';setCurrent(product);searchProduct(form.search, form.search);" ng-disabled="!form.brand_id">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </th>
                                <th>SL</th>
                            </tr>
                            <tr ng-repeat="(iIndex, item) in product.items">
                                <td></td>
                                <td class="td-width-350">
                                    <% item.product_code %> - <% item.product_name %>
                                    <button class="btn btn-link text-danger p-0" type="button" ng-if="!show"
                                        ng-click="product.removeItem(iIndex)" title="xóa dòng">
                                        <i class="fa fa-minus"></i>
                                    </button>

                                </th>
                                <td>
                                    <input class="form-control text-left" ng-model="item.qty" ng-disabled="show"/>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + pIndex + '.items.' + iIndex +'.qty'][0] %></strong>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th></th>
                                <th class="text-left">Bảo hành bằng tiền
                                    <button class="btn btn-link text-success p-0" style="font-size: 18px;" type="button" title="Thêm chi phí"
                                        ng-click="product.addCost()" ng-if="!show">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </th>
                                <th>Tên TA</th>
                                <th>Giá trị đề xuất (VND)</th>
                                <th ng-if="product.is_foreign">
                                    <div class="d-flex align-items-center">
                                        <span class="mr-3">Giá trị đề xuất</span>
                                        <select class="form-control" ng-model="product.currency_id" ng-disabled="show">
                                            <option value="">Chọn loại tiền</option>
                                            <option ng-repeat="c in currencies" value="<% c.id %>" ng-selected="product.currency_id == c.id">
                                                <% c.name %>
                                            </option>
                                        </select>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + pIndex +'.currency_id'][0] %></strong>
                                    </span>
                                </th>
                            </tr>
                            <tr ng-repeat="(cIndex, cost) in product.costs">
                                <td></td>
                                <td class="td-width-350">
                                    <input class="form-control" ng-model="cost.cost_name" ng-disabled="show"/>
                                    <button class="btn btn-link text-danger p-0" type="button" ng-if="!show"
                                        ng-click="product.removeCost(cIndex)" title="xóa dòng">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + pIndex + '.costs.' + cIndex +'.cost_name'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control" ng-model="cost.english_name" ng-disabled="show"/>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + pIndex + '.costs.' + cIndex +'.english_name'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control text-right" ng-model="cost.amount" ng-disabled="show"/>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + pIndex + '.costs.' + cIndex +'.amount'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control text-right" ng-model="cost.amount_foreign" ng-disabled="show"/>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + pIndex + '.costs.' + cIndex +'.amount_foreign'][0] %></strong>
                                    </span>
                                </td>
                            </tr>
                            <tr ng-repeat-end></tr>

                            <tr ng-if="!form.products || !form.products.length">
                                <td colspan="8">
                                    Chưa có hàng hóa
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
<div class="card" ng-if="form.approver_comment">
    <div class="card-header">
        <h4>Ghi chú duyệt</h4>
    </div>
    <div class="card-block">
        <textarea class="form-control" rows="3" ng-model="form.approver_comment" disabled></textarea>
    </div>
</div>



@include('partials.classes.sale.DeliveryPlace')
@include('partials.modals.searchCustomer')
@include('partials.modals.searchEmployee')
@include('partials.modals.searchProduct')
<hr>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(1)" ng-if="!show">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(2)" ng-if="!show">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Xác nhận đã gửi NCC
    </button>
    @if (isset($object) && $object->canApprove())
    <a class="btn btn-success btn-cons" href="{{ route('firmWarrantyConfirm.create') }}?firm_warranty_id={{$object->id}}" target="_blank">
        Lập xác nhận bảo hành
    </a>
    @endif
    <a href="{{ route('firmWarranty.index') }}?type=all" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Quay lại
    </a>
</div>
