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
                            <label class="form-label required-label">Người liên hệ</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người liên hệ..."
                                       ng-value="form.customer.contact.fullname || form.customer_contact_name" disabled>
                                <span class="input-group-btn">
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
                            <label class="form-label">Hợp đồng</label>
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
                            <input class="form-control" type="text"
                                    ng-disabled="!form.customer.id || show"
                                    ng-value="form.delivery_place" ng-keydown="$event.preventDefault()" popover-delivery>
                                <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors['delivery_place']">
                                    <strong><% errors['delivery_place'][0] %></strong>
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
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Danh sách cần giao việc</h4>
                <button class="btn btn-primary" ng-if="!form.firm_contract_id && !show" ng-click="form.openService()">Thêm dịch vụ</button>
            </div>
            <div class="card-block"  >
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th class="space-normal">STT</th>
                        <th class="space-normal text-center">
                            <div class="border-checkbox-section" title="Đã hoàn thành">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="need_all" ng-model="form.need_all">
                                    <label class="border-checkbox-label m-0" for="need_all"></label>
                                </div>
                            </div>
                        </th>
                        <th class="space-normal">Dịch vụ đi kèm<menu></menu></th>
                    </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="product in form.details track by $index">
                            <td class="text-center v-align-middle "><% $index + 1 %></td>
                            <td class="v-align-middle text-center">
                                <div class="border-checkbox-section" title="Đã hoàn thành">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="need<% $index %>" ng-model="product.need">
                                        <label class="border-checkbox-label m-0" for="need<% $index %>"></label>
                                    </div>
                                </div>
                            </td>
                            <td class="v-align-middle"><% product.cost_name %></td>
                            <td class="v-align-middle text-center cursor-pointer" ng-if="!form.firm_contract_id">
                                <i class="fa fa-remove text-danger" ng-click="form.removeDetail($index)"></i>
                            </td>
                        </tr>
                        <tr ng-if="form.details.length == 0">
                            <td colspan="2">
                                Không có dữ liệu
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        @if(isset($object) && $object->canAssignTask())
        <div class="card">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="text-editor form-control" rows="3" ng-model="form.comment">
                    </textarea>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors['comment'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>
        @else
        <div class="card" ng-if="form.comment">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="text-editor form-control" rows="3" ng-model="form.comment" disabled>
                    </textarea>
                </div>
            </div>
        </div>
        @endIf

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
            <a href="{{ route('WrAssignTasks.create') .'?assign_other_request_id='.$object->id }}" class="btn btn-primary btn-cons">
                Tạo phiếu giao việc
            </a>
            <button type="button" class="btn btn-danger btn-cons" ng-click="reject()"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Không duyệt
            </button>
            @endif
            <a href="{{ route('assignOtherRequest.index') }}?type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>

        </div>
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

