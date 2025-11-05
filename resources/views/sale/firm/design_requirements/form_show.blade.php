<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin khách hàng</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Đơn hàng nguyên tắc</label>
                            <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                <div ng-if="!form.zt_principle_order_id">Chưa chọn ĐHNT</div>
                                <div ng-if="form.zt_principle_order_id"
                                    class="m-1 quotation-item px-2 py-1">
                                    <a class="text-light" target="_blank" href="/admin/sale/zt-principle-orders/<% form.zt_principle_order_id %>"><% form.zt_principle_order_code %></a>
                                    <a class="text-light" href="javascript:void(0)" title="Hủy" ng-click="form.removeFirmContract()" ng-if="!form.isShow">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                                <div class="m-1 quotation-item px-2 py-1" ng-if="!form.zt_principle_order_id">
                                    <a href="javascript:void(0)" class="text-light" title="Thêm ĐNHT" ng-click="chooseFirmContractModal.open()">
                                        <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['zt_principle_order_id']">
                                <strong><% errors['zt_principle_order_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Nhân viên kinh doanh</label>
                            <input class="form-control" ng-model="form.sales_employee_name" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">CTV</label>
                            <input class="form-control" ng-model="form.sales_employee_ctv_name" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Ngày đặt hàng</label>
                            <div class="input-group mb-0">
                                <input class="form-control" date-form type="text" ng-model="form.patient_order_date" disabled>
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
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Tên bệnh nhân</label>
                            <input class="form-control" type="text" ng-model="form.patient_name" disabled>
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['patient_name']">
                                <strong><% errors['patient_name'][0] %></strong>
                            </span>
                        </div>
                    </div> 
                    <div class="col-md-3">
                        <div class="form-group">
                            <div class="form-radio mt-2">
                                <div class="radio radio-inline radio-inverse">
                                    <label>
                                        <input type="radio" ng-model="form.patient_gender" value="1" disabled>
                                        <i class="helper"></i>Nam
                                    </label>
                                </div>
                                <div class="radio radio-inline radio-inverse">
                                    <label>
                                        <input type="radio" ng-model="form.patient_gender" value="0" disabled>
                                        <i class="helper"></i>Nữ
                                    </label>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['patient_gender']">
                                <strong><% errors['patient_gender'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Điện thoại</label>
                            <input class="form-control" value="<% form.patient_mobile %>"
                                    type="text"
                                    disabled>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày trả hàng</label>
                            <div class="input-group mb-0">
                                <input class="form-control" date-form type="text" ng-model="form.patient_delivery_date" disabled>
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
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Tên bác sỹ</label>
                            <input class="form-control" value="<% form.docter_name %>"
                                    type="text"
                                    disabled>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">SĐT</label>
                            <input class="form-control" value="<% form.docter_phone %>"
                                    type="text"
                                    disabled>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Tên phòng khám</label>
                            <input class="form-control" value="<% form.clinic_name %>"
                                    type="text"
                                    disabled>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ</label>
                            <input class="form-control" value="<% form.clinic_address %>"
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
                                            name="medicals[]" ng-value="s.id" ng-click="toggleScope($event)" ng-checked="arrayInclude(form.medicals, s.id)" disabled>
                                            <label class="border-checkbox-label m-0" for="medical<% $index %>"><% s.name %></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <span class="text-danger"></span>
                            <div class="input-group mb-0">
                                <input class="form-control" type="text" ng-model="form.patient_note" disabled>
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
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)" ng-if="!form.isShow">
                                        <i class="fa fa-times"></i>
                                    </a>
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
                                <div class="document-item" ng-if="!form.isShow">
                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                       ng-click="addFile()"></a>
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
                                    <tr ng-repeat="p in form.info_final_products track by $index">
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
                                <td ng-repeat="(d, data) in form.archListI track by $index"
                                ng-class="{'zt-border-right': data.id == 8}"
                                data-id="<% data.id %>"
                                style="<%data.isSelected%>"
                                > 
                                <span style="cursor: pointer;"  ng-class="{'font-weight-bold1': data.product_id && !data.isSelected}"><% data.number %></span></td>
                            </tr>
                            <tr>
                                <td ng-repeat="(d, data) in form.archListII track by $index" 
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
                                    <select class="form-control tooth_color_id" ng-model="form.tooth_color_id" disabled >
                                        <option value="">Chọn màu</option>
                                        <option value="<% c.id %>" ng-repeat="c in codeColors" ng-selected="c.id == form.tooth_color_id">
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
                                    <input class="form-control" ng-model="form.color_guide" type="text" disabled>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['color_guide'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Màu cùi răng</label>
                                    <select class="form-control tooth_color_id" ng-model="form.tooth_pulp_color_id" disabled>
                                        <option value="">Chọn màu</option>
                                        <option value="<% c.id %>" ng-repeat="c in codeColors" ng-selected="c.id == form.tooth_pulp_color_id">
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
                                    <select class="form-control tooth_color_id" ng-model="form.fake_gum_color_id" disabled>
                                        <option value="">Chọn màu</option>
                                        <option value="<% c.id %>" ng-repeat="c in codeColors" ng-selected="c.id == form.fake_gum_color_id">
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
                                        name="roars[]" ng-value="s.id" ng-click="toggleRoars($event)" ng-checked="arrayInclude(form.roars, s.id)" disabled>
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
                                    <input class="form-control" ng-model="form.desired_dental" type="text" disabled>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['desired_dental'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Màu</label>
                                    <select class="form-control tooth_color_id" ng-model="form.color_id" disabled>
                                        <option value="">Chọn màu</option>
                                        <option value="<% c.id %>" ng-repeat="c in codeColors" ng-selected="c.id == form.color_id">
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
                                                <input type="radio" ng-model="form.open_biting" value="1" disabled>
                                                <i class="helper"></i>Rìa cắn trong mở
                                            </label>
                                        </div>
                                        <div class="radio radio-inline radio-inverse">
                                            <label>
                                                <input type="radio" ng-model="form.open_biting" value="0" disabled>
                                                <i class="helper"></i> Rìa cắn trong suốt
                                            </label>
                                        </div>
                                    </div>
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

@if ($object->canRejection())
    <div class="card">
        <div class="card-header">
            <h4>Lý do từ chối</h4>
        </div>
        <div class="card-block">
            <div class="form-group">
                <textarea class="form-control" rows="3" ng-model="form.approved_comment" disabled></textarea>
                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.approved_comment">
                    <strong><% errors.approved_comment[0] %></strong>
                </span>
            </div>
        </div>
    </div>
@endif
<div class="text-right">
    @if ($object->designConfirm())
        <a href="{{ route('zt.designRequirement.confirm', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Xác nhận thiết kế
        </a>
    @endif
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
        Lưu & gửi
    </button>

    @if ($object->status == 5)
        <a href="{{ route('zt.principleOrder.print', $object->zt_principle_order_id) }}" target="_blank" class="btn btn-primary btn-cons">
            <i class="fa fa-print"></i> In
        </a>
    @endif
    <a href="{{ route('zt.designRequirement.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
