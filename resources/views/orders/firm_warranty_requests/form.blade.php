<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Thương hiệu</label>
                            <select class="form-control select2-dynamic" ng-model="form.brand_id" ng-change="form.changeForm()" ng-disabled="show">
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
                            <label class="form-label required-label">Hãng sản xuất</label>
                            <select class="form-control select2-dynamic" ng-model="form.manufacture_id" ng-change="form.changeForm(); getDeputy();" ng-disabled="show">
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
                            <label class="form-label required-label">Công ty</label>
                            <select class="form-control select2-dynamic" ng-model="form.send_company_id" ng-change="getDeputy();" ng-disabled="show">
                                <option value="">Chọn công ty</option>
                                <option ng-repeat="m in companies" ng-value="m.id" ng-selected="form.send_company_id == m.id">
                                    <% m.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['send_company_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Người nhận đơn</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người nhận đơn hàng..."
                                    ng-value="form.approver.info.fullname || form.approver.name" disabled>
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
                            <label class="form-label">Người yêu cầu</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người yêu cầu..."
                                    ng-value="form.creator" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Phòng yêu cầu</label>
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
                            <th class="td-width-300">Hàng hóa cần bảo hành <span class="text-danger">(*)</span>
                                <button class="btn btn-link text-success p-0" style="font-size: 18px;" type="button" title="Chọn hàng hóa"
                                    ng-if="!show" ng-click="form.type_add='product';searchProduct(form.search, form.search)" ng-disabled="!form.brand_id">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </th>
                            <th class="td-width-150">Số serial </th>
                            <th class="td-width-350">Nội dung cần bảo hành <span class="text-danger">(*)</span></th>
                            <th class="td-width-100">Hàng tồn trong kho</th>
                            <th class="td-width-350">Khách hàng</th>
                            <th class="td-width-350">Hợp đồng</th>
                            <th class="td-width-125">File đính kèm</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="(pIndex, product) in form.products">
                                <td><% $index + 1 %></td>
                                <td class="td-width-300">
                                    <div><b><% product.product_name %></b></div>
                                    <div><b>Model: </b> <% product.model.name || product.model_name %></div>
                                    <div><b>Code đặt hàng: </b><% product.all_barcodes %></div>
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
                                    <button class="btn btn-link text-danger p-0" type="button" ng-if="!show"
                                        ng-click="form.removeProduct($index)" ng-disabled="!form.brand_id" title="xóa dòng">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </td>
                                <td>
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
                                <td class="text-center">
                                    <div class="border-checkbox-section" title="hàng tồn trong kho">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="in_stock<% pIndex %>" ng-model="product.in_stock" ng-disabled="show">
                                            <label class="border-checkbox-label m-0" for="in_stock<% pIndex %>"></label>
                                        </div>
                                    </div>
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
                                <td>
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
                                        <a href="javascript:void(0)" class="text-danger" ng-click="product.deleteFile(dIndex)" ng-if="!show">
                                            <i class="fa fa-times"></i>
                                        </a>
                                        <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o"></a>
                                        <a href="<% d %>" target="_blank" class="mt-1" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                    </div>
                                    <div  ng-repeat="(dIndex, d) in product.addition_attachments track by $index" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                        <a href="javascript:void(0)" class="text-danger" ng-click="product.removeFile(dIndex)"><i class="fa fa-times"></i></a>
                                        <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% pIndex %><% dIndex %>"><% d.name ? d.name : 'Chọn file' %></label>
                                        <input class="d-none attachments" data-pindex="<% pIndex %>"  data-dindex="<% dIndex %>"  type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg,.zip,.mp4,.avi,.mov,.wmv" id="document<% pIndex %><% dIndex %>" name="attachments[]">
                                    </div>
                                    <div ng-if="!show">
                                        <label class="text-primary cursor-pointer mb-0" for="attachments-chooser<% pIndex %>" ><i class="fa fa-plus"></i> Chọn file</label>
                                        <input class="d-none chooser" data-index="<% pIndex %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg,.zip,.mp4,.avi,.mov,.wmv" id="attachments-chooser<% pIndex %>" multiple >
                                    </div>

                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + pIndex + '.attachment'][0] %></strong>
                                    </span>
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
                                    <input class="form-control text-right" ng-model="item.qty" ng-disabled="show"/>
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
                                <th>Giá trị</th>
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
                                    <input class="form-control text-right" ng-model="cost.amount" ng-disabled="show"/>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + pIndex + '.costs.' + cIndex +'.amount'][0] %></strong>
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
@if (isset($object) && $object->canApprove())
<div class="card">
    <div class="card-header">
        <h4>Ghi chú duyệt</h4>
    </div>
    <div class="card-block">
        <div class="form-group">
            <textarea class="text-editor form-control" rows="3" ng-model="form.approver_comment">
            </textarea>
            <span class="invalid-feedback d-block" role="alert">
                <strong><% errors['approver_comment'][0] %></strong>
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
        <textarea class="form-control" rows="3" ng-model="form.approver_comment" disabled></textarea>
    </div>
</div>
@endif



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
        Lưu & Gửi
    </button>
    @if (isset($object) && $object->canApprove())
    <button type="button" class="btn btn-danger btn-cons" ng-disabled="loading.submit" ng-click="unApprove(5)">
        <i ng-if="!loading.submit" class="fa fa-remove"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Không duyệt
    </button>
    <a class="btn btn-success btn-cons" href="{{ route('firmWarranty.create') }}?firm_warranty_request_id={{$object->id}}" target="_blank">
        Lập thư yêu cầu
    </a>
    @endif
    <a href="{{ route('firmWarrantyRequest.index') }}?type=all" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Quay lại
    </a>
</div>
