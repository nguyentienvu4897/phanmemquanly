<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chi tiết</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#tabthietke" role="tab">Thiết kế</a>
                        <div class="slide"></div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tabsanxuat" role="tab">Sản xuất</a>
                        <div class="slide"></div>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane px-0 py-3 active" id="tabthietke">
                        <div class="row">
                        <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Yêu cầu thiết kế</label>
                                    <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                        <div ng-if="!design.zt_principle_order_id">Chưa chọn yêu cầu thiết kế</div>
                                        <div ng-if="design.zt_principle_order_id"
                                            class="m-1 quotation-item px-2 py-1">
                                            <a class="text-light" target="_blank" href="/admin/sale/zt-design-requirements/<% design.id %>"><% design.code %></a>
                                            <a class="text-light" href="javascript:void(0)" title="Hủy" ng-click="design.removeFirmContract()" ng-if="!form.isEdit">
                                                <i class="fa fa-times"></i>
                                            </a>
                                        </div>
                                        <div class="m-1 quotation-item px-2 py-1" ng-if="!design.zt_principle_order_id">
                                            <a href="javascript:void(0)" class="text-light" title="Thêm YCTK" ng-click="chooseFirmContractModal.open()">
                                                <i class="fa fa-plus"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['zt_principle_order_id']">
                                        <strong><% errors['zt_principle_order_id'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Đơn hàng nguyên tắc</label>
                                    <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                        <div ng-if="!design.zt_principle_order_id">Đơn hàng nguyên tắc</div>
                                        <div ng-if="design.zt_principle_order_id"
                                            class="m-1 quotation-item px-2 py-1">
                                            <a class="text-light" target="_blank" href="/admin/sale/zt-principle-orders/<% design.zt_principle_order_id %>"><% design.zt_principle_order_code %></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Nhân viên kinh doanh</label>
                                    <input class="form-control" ng-model="design.sales_employee_name" type="text" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">CTV</label>
                                    <input class="form-control" ng-model="design.sales_employee_ctv_name" type="text" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Ngày đặt hàng</label>
                                    <div class="input-group mb-0">
                                        <input class="form-control" date-form type="text" ng-model="design.patient_order_date" disabled>
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.patient_order_date" disabled>
                                        <strong><% errors.patient_order_date[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Tên bệnh nhân</label>
                                    <input class="form-control" type="text" ng-model="design.patient_name" disabled>
                                    <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['patient_name']">
                                        <strong><% errors['patient_name'][0] %></strong>
                                    </span>
                                </div>
                            </div> 
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="form-radio mt-2">
                                        <div class="radio radio-inline radio-inverse">
                                            <label>
                                                <input type="radio" ng-model="design.patient_gender" value="1" disabled>
                                                <i class="helper"></i>Nam
                                            </label>
                                        </div>
                                        <div class="radio radio-inline radio-inverse">
                                            <label>
                                                <input type="radio" ng-model="design.patient_gender" value="0" disabled>
                                                <i class="helper"></i>Nữ
                                            </label>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['patient_gender']">
                                        <strong><% errors['patient_gender'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Điện thoại</label>
                                    <input class="form-control" value="<% design.patient_mobile %>"
                                            type="text"
                                            disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Ngày trả hàng</label>
                                    <div class="input-group mb-0">
                                        <input class="form-control" date-form type="text" ng-model="design.patient_delivery_date" disabled>
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.patient_delivery_date">
                                        <strong><% errors.patient_delivery_date[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Tên bác sỹ</label>
                                    <input class="form-control" value="<% design.docter_name %>"
                                            type="text"
                                            disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">SĐT</label>
                                    <input class="form-control" value="<% design.docter_phone %>"
                                            type="text"
                                            disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Tên phòng khám</label>
                                    <input class="form-control" value="<% design.clinic_name %>"
                                            type="text"
                                            disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Địa chỉ</label>
                                    <input class="form-control" value="<% design.clinic_address %>"
                                            type="text"
                                            disabled>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Tiểu sử bệnh</label>
                                    <div class="row">
                                        <div class="col-md-2 border-checkbox-section mb-2" ng-repeat="s in medicalHistorys track by $index">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="medical<% $index %>"
                                                    name="medicals[]" ng-value="s.id" ng-click="toggleScope($event)" ng-checked="arrayInclude(design.medicals, s.id)" disabled>
                                                    <label class="border-checkbox-label m-0" for="medical<% $index %>"><% s.name %></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group custom-group">
                                    <label class="form-label">Ghi chú</label>
                                    <span class="text-danger"></span>
                                    <div class="input-group mb-0">
                                        <input class="form-control" type="text" ng-model="design.patient_note">
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.patient_note">
                                        <strong><% errors.patient_note[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group custom-group">
                                    <label>File đính kèm: </label>
                                    <div class="d-flex">
                                        <div class="document-item" ng-repeat="d in design.documents">
                                            <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                            <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                        </div>
                                        <div class="document-item" ng-repeat="d in addition_attachments" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                            <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name && !errors['attachments.' + $index]"></label>
                                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name && !errors['attachments.' + $index]"></label>
                                            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name && errors && errors['attachments.' + $index]"  popover-error-file error-content="<% errors['attachments.' + $index][0] %>"></label>
                                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name && errors && errors['attachments.' + $index]"  popover-error-file error-content="<% errors['attachments.' + $index][0] %>"></label>
                                            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                            <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg" id="document<% $index %>" name="attachments[]">
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                        <strong><% errors['attachments'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th style="min-width: 250px">Tên hàng hóa</th>
                                            <th>Mã hàng hoá</th>
                                            <th>Đơn vị tính</th>
                                            <th>Số lượng</th>
                                            <th>Răng cần làm</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            <tr ng-repeat="p in design.info_final_products track by $index">
                                                <td><% $index + 1 %></td>
                                                <td><% p.product_name %></td>
                                                <td><% p.code %></td>
                                                <td><% p.unit_name %></td>
                                                <td class="text-right v-align-middle"><% p.quantity | number:0 %></td>
                                                <td><% p.position %></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-12 mb-2">
                                <h6>Vị trí răng cần làm</h6>
                                <table class="table informationOrder" id="informationOrder" ng-mouseup="handleMouseUp()">
                                    <tr>
                                        <td colspan="8" style="border-right: 2px solid black !important"><b>Cung I</b></td>
                                        <td colspan="8"><b>Cung II</b></td>
                                    </tr>
                                    <tr class="zt-border-bottom">
                                        <td ng-repeat="(d, data) in design.archListI track by $index"
                                        ng-class="{'zt-border-right': data.id == 8}"
                                        data-id="<% data.id %>"
                                        style="<%data.isSelected%>"
                                        > 
                                        <span style="cursor: pointer;"  ng-class="{'font-weight-bold1': data.product_id && !data.isSelected}"><% data.number %></span></td>
                                    </tr>
                                    <tr>
                                        <td ng-repeat="(d, data) in design.archListII track by $index" 
                                            ng-class="{'zt-border-right': data.id == 24}"
                                            data-id="<% data.id %>"
                                            style="<%data.isSelected%>"
                                            > <span style="cursor: pointer;"  ng-class="{'font-weight-bold1': data.product_id && !data.isSelected}"><% data.number %></span></td>
                                    </tr>
                                    <tr>
                                        <td colspan="8" style="border-right: 2px solid black !important"><b>Cung IV</b></td>
                                        <td colspan="8"><b>Cung III</b></td>
                                    </tr>
                                </table>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label">Màu răng</label>
                                            <select class="form-control tooth_color_id" ng-model="design.tooth_color_id" disabled >
                                                <option value="">Chọn màu</option>
                                                <option value="<% c.id %>" ng-repeat="c in codeColors" ng-selected="c.id == design.tooth_color_id">
                                                    <% c.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['tooth_color_id'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label">Chỉ dẫn màu</label>
                                            <input class="form-control" ng-model="design.color_guide" type="text" disabled>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['color_guide'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label">Màu cùi răng</label>
                                            <select class="form-control tooth_color_id" ng-model="design.tooth_pulp_color_id" disabled>
                                                <option value="">Chọn màu</option>
                                                <option value="<% c.id %>" ng-repeat="c in codeColors" ng-selected="c.id == design.tooth_pulp_color_id">
                                                    <% c.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['tooth_pulp_color_id'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label">Màu lợi giả</label>
                                            <select class="form-control tooth_color_id" ng-model="design.fake_gum_color_id" disabled>
                                                <option value="">Chọn màu</option>
                                                <option value="<% c.id %>" ng-repeat="c in codeColors" ng-selected="c.id == design.fake_gum_color_id">
                                                    <% c.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['fake_gum_color_id'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mb-12">
                                <h6>Thiết kế gầm nhịp</h6>
                                <div class="row">
                                    <div class="col-md-2 border-checkbox-section mb-2" ng-repeat="s in roars track by $index">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="roar<% $index %>"
                                                name="roars[]" ng-value="s.id" ng-click="toggleRoars($event)" ng-checked="arrayInclude(design.roars, s.id)" disabled>
                                                <label class="border-checkbox-label1 m-0" for="roar<% $index %>"> <img  src="/images/<% s.img %>"></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mb-12">
                                <h6>Chi tiết với răng thẩm mỹ</h6>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Dáng răng mong muốn</label>
                                            <input class="form-control" ng-model="design.desired_dental" type="text" disabled>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['desired_dental'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">Màu</label>
                                            <select class="form-control tooth_color_id" ng-model="design.color_id" disabled>
                                                <option value="">Chọn màu</option>
                                                <option value="<% c.id %>" ng-repeat="c in codeColors" ng-selected="c.id == design.color_id">
                                                    <% c.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['color_id'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label">&nbsp;</label>
                                            <div class="form-radio mt-2">
                                                <div class="radio radio-inline radio-inverse">
                                                    <label>
                                                        <input type="radio" ng-model="design.open_biting" value="1" disabled>
                                                        <i class="helper"></i>Rìa cắn trong mở
                                                    </label>
                                                </div>
                                                <div class="radio radio-inline radio-inverse">
                                                    <label>
                                                        <input type="radio" ng-model="design.open_biting" value="0" disabled>
                                                        <i class="helper"></i> Rìa cắn trong suốt
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </divs>
                </div>
                <div class="tab-pane px-0 py-3" id="tabsanxuat">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Nhà cung cấp</label>
                                <select class="form-control select2-supplier-all" ng-model="form.supplier_id"
                                        ng-disabled="editId" ng-change="clearSupplierData()">
                                    <option value="">Chọn nhà cung cấp</option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"  ng-if="errors['supplier_id']">
                                    <strong><% errors['supplier_id'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Thời gian đặt</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control datetime"
                                        ng-model="form.set_time">
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.set_time[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Nhận mẫu thử</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control datetime"
                                        ng-model="form.sample_received">
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.sample_received[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Nhận hoàn thiện</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control datetime"
                                        ng-model="form.completed_received">
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.completed_received[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Yêu cầu</label>
                                <input type="text" class="form-control"
                                    ng-model="form.request">
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="(errors && errors['request'])">
                                    <strong><% errors['request'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th style="min-width: 250px">Tên hàng hóa</th>
                                        <th>Mã hàng hoá</th>
                                        <th>Đơn vị tính</th>
                                        <th>Số lượng</th>
                                        <th class="space-normal td-width-150">Đơn giá mua <span class="text-danger">(*)</span> </th>
                                        <th class="space-normal">Thành tiền </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.products track by $index">
                                            <td><% $index + 1 %></td>
                                            <td><% product.product_name %></td>
                                            <td><% product.code %></td>
                                            <td><% product.unit_name %></td>
                                            <td class="text-right v-align-middle"><% product.quantity | number:0 %></td>
                                            <td rowspan="<% product.rowspan %>" class="text-center v-align-middle">
                                                <input type="text" class="form-control" ng-model="product.price"/>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $index + '.price'][0] %></strong>
                                                </span>
                                            </td>
                                            <td><% product.total_amount | my_number %></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
<hr>

<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(1)"
            ng-disabled="loading.submit" ng-if="!form.isShow">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(2)"
            ng-disabled="loading.submit" ng-if="!form.isShow">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & duyệt
    </button>


    <a href="{{ route('zt.manufactureRequirement.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>


