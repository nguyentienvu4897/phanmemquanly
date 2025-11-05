<style>
    .quotation-area {
        border: 1px dashed green !important;
        border-radius: 4px;
    }

    .quotation-item {
        background-color: #2ecc71 !important;
        color: white;
        border-radius: 4px;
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
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Khách hàng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                    value="<% form.customer_name ? form.customer_code + ' - ' + form.customer_name : '' %>" disabled>
                                <span class="input-group-btn" ng-if="!show">
                                    <button class="btn btn-default" type="button" ng-click="addCustomers()" ng-disabled="mode">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['customer_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Người liên hệ <span style="color: #F00" ng-if="form.customer_type == 2">(*)</span></label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người liên hệ..."
                                       ng-value="form.customer.contact.fullname || form.customer_contact_name" disabled>
                                <span class="input-group-btn" ng-if="!show">
                                    <button class="btn btn-default" type="button" ng-if="!isShow"
                                        ng-disabled="form.customer.customer_type == 'Cá nhân'"
                                        ng-click="addCustomerContact(form.customer_id, form.customer)">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors['customer_contact_name']">
                                <strong><% errors['customer_contact_name'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">SĐT</label>
                            <input class="form-control" type="text"
                                   ng-value="form.customer_contact_phones || form.customer.contact.phones" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ</label>
                            <input class="form-control" type="text"
                                   ng-value="form.customer_address" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Hợp đồng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Hợp đồng"
                                        ng-model="form.firm_contract_code" disabled>
                                <span class="input-group-btn" ng-if="!show">
                                    <button class="btn btn-default" type="button" ng-click="form.firmContractModal()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors['firm_contract_id']">
                                  <strong><% errors['firm_contract_id'][0] %></strong>
                              </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">PYCXH</label>
                            <div class="p-2 form-control d-flex flex-wrap align-items-center">
                                <div ng-if="!form.exportables || !form.exportables.length">Chưa chọn phiếu yêu cầu xuất hàng</div>
                                <div ng-if="form.exportables" ng-repeat="item in form.exportables"
                                    class="m-1 px-2 py-1 btn btn-info">
                                    <a class="text-light" target="_blank" href="/admin/warehouse/product_export_requests/<% item.exportable_id %>/show"><% item.exportable_code %></a>
                                    <a class="text-light" href="javascript:void(0)" title="Hủy" ng-click="form.removeProductExportRequest(item, $index)" ng-if="item.exportable_id && !show">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                                <div class="m-1 px-2 py-1 btn btn-info" ng-if="!show">
                                    <a href="javascript:void(0)" class="text-light" title="Thêm phiếu yêu cầu xuất hàng" ng-click="form.exportableModal()">
                                        <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors['exportables']">
                                  <strong><% errors['exportables'][0] %></strong>
                              </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Thời gian dự kiến</label>
                            <input type="text" class="form-control date" placeholder="Thời gian dự kiến"
                                ng-model="form.date_expected" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors['date_expected']">
                                  <strong><% errors['date_expected'][0] %></strong>
                              </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Địa chỉ lắp đặt</label>
                            <div class="input-group mb-0" ng-if="!show">
                                <select ng-model="form.delivery_place_id" class="select2 form-control" ng-disabled="show || !form.customer || !form.customer.id" ng-change="form.chooseDeliveryPlace(form.delivery_place_id)">
                                    <option value="">Địa chỉ lắp đặt...</option>
                                    <option ng-repeat="place in form.customer.delivery_places" ng-value="place.id" ng-selected="place.id == form.delivery_place_id"><% place.address %></option>
                                </select>
                                <span class="input-group-btn">
                                    <button class="btn btn-white" type="button" ng-disabled="show || !form.customer || !form.customer.id" ng-click="createDeliveryPlaceModal(form.customer, form, 'assembly');">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </span>
                            </div>

                            <input type="text" class="form-control" ng-if="show" placeholder="Địa chỉ lắp đặt..."
                                ng-disabled="show || !form.customer || !form.customer.id"
                                ng-value="form.delivery_place" ng-keydown="$event.preventDefault()" popover-delivery>

                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors['delivery_place'] || errors['delivery_place_id']">
                                <strong><% errors['delivery_place'][0] || errors['delivery_place_id'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
                            <input type="text" class="form-control" placeholder="Ghi chú"
                                ng-model="form.note" ng-disabled="show">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Phòng tiếp nhận xử lý</label>
                            <select class="form-control select2" ng-model="form.department_reception_id" ng-disabled="show">
                                <option value="">Chọn phòng ban</option>
                                <option ng-repeat="d in departments" ng-value="d.id" ng-selected="form.department_reception_id == d.id">
                                    <% d.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors['department_reception_id']">
                                    <strong><% errors['department_reception_id'][0] %></strong>
                                </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Người yêu cầu</label>
                            <input type="text" class="form-control product-name" placeholder="Người yêu cầu"
                                ng-model="form.creator" disabled>
                            <div class='product-attributes d-none'>
                                <div style='max-width: 300px'>
                                    <div class='mb-2'><u><b>Mail:</b></u></div><% form.email_creator %>
                                    <div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div><% form.phone_creator %>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Phòng yêu cầu</label>
                            <input type="text" class="form-control" placeholder="Phòng yêu cầu"
                                ng-model="form.department_creator" disabled>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Danh sách thiết bị cần lắp đặt</h4>
            </div>
            <div class="card-block"  >
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th class="space-normal">STT</th>
                        <th class="space-normal text-center">
                            <div class="border-checkbox-section" title="Đã hoàn thành">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="need_all" ng-model="form.need_all"  ng-disabled="show">
                                    <label class="border-checkbox-label m-0" for="need_all"></label>
                                </div>
                            </div>
                        </th>
                        <th class="space-normal">Tên hàng hóa</th>
                        <th class="space-normal">Model</th>
                        <th class="space-normal">Mã hàng</th>
                        <th class="space-normal">Đơn vị tính</th>
                        <th class="space-normal">SL</th>
                        <th class="space-normal">Thương hiệu</th>
                    </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="product in form.details track by $index">
                            <td class="text-center v-align-middle "><% $index + 1 %></td>
                            <td class="v-align-middle text-center">
                                <div class="border-checkbox-section" title="Đã hoàn thành">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="need<% $index %>" ng-model="product.need" ng-disabled="show">
                                        <label class="border-checkbox-label m-0" for="need<% $index %>"></label>
                                    </div>
                                </div>
                            </td>
                            <td class="v-align-middle"><% product.product_name %></td>
                            <td class="v-align-middle"><% product.model_name %></td>
                            <td class="v-align-middle"><% product.product_code %></td>
                            <td class="v-align-middle"><% product.unit_name %></td>
                            <td class="v-align-middle text-right"><% product.qty | number:0 %></td>
                            <td class="v-align-middle"><% product.brand_name %></td>
                        </tr>

                        <tr ng-if="form.details.length == 0">
                            <td colspan="8">
                                Không có dữ liệu
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card" ng-if='show'>
            <div class="card-header">
                <h4>Ghi chú duyệt <span class="text-danger">(*)</span></h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="form-control" rows="3" ng-model="form.approve_comment"></textarea>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors.approve_comment[0] %></strong>
                    </span>
                </div>
            </div>
        </div>

    </div>
    <div class="col-md-12">
        <div class="text-right">
            <button ng-if="!show" type="button" class="btn btn-success btn-cons" ng-click="submitData(3)"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
            <button ng-if="!show" type="button" class="btn btn-success btn-cons" ng-click="submitData(1)"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu và gửi duyệt
            </button>
            @if(isset($object) && $object->canAssignTask())
            <button type="button" class="btn btn-success btn-cons" ng-click="changeDepartmentApprove()"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Chuyển phòng tiếp nhận
            </button>
            <button type="button" class="btn btn-danger btn-cons" ng-click="unApprove()"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Không duyệt
            </button>
            <a href="{{ route('WrAssignTasks.create') .'?assembly_request_id='.$object->id }}" class="btn btn-primary btn-cons">
                Tạo phiếu giao việc
            </a>
            @endif
            <a href="{{ route('assemblyRequest.index') }}?type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        </div>
    </div>
    <div class="modal fade" id="changeApproverModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Chuyển phòng tiếp nhận xử lý</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label required-label">Phòng tiếp nhận xử lý</label>
                        <select class="form-control select2-in-modal" ng-model="new_department_reception_id" >
                            <option value="">Chọn phòng ban</option>
                            <option ng-repeat="d in departments" ng-value="d.id">
                                <% d.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.new_department_reception_id">
                        <strong><% errors.new_department_reception_id[0] %></strong>
                    </span>
                    </div>
                    {{-- <div class="form-group">
                        <label>Ghi chú <span class="text-danger">(*)</span></label>
                        <textarea class="form-control" ng-model="new_approver.note"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.note">
                        <strong><% errors.note[0] %></strong>
                    </span>
                    </div> --}}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info btn-cons"
                            ng-click="confirmChangeApprover()" ng-disabled="loading.submit">
                        <i ng-if="!loading.submit" class="fa fa-save"></i>
                        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                        Chuyển duyệt
                    </button>
                    <button type="button" class="btn btn-danger btn-cons" data-dismiss="modal">
                        <i class="fa fa-remove"></i> Đóng
                    </button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
</div>
<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>
@include('partials.modals.searchProduct')
@include('partials.modals.searchEmployee')
@include('partials.modals.searchCustomer')
@include('partials.modals.searchContact')
@include('partials.modals.deliveryPlace')

