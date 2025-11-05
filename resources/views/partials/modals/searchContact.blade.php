<div class="modal fade" id="searchContact" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content modal-content-large">
            <div class="modal-header">
                <h4 id="myModalLabel" class="semi-bold">Tìm kiếm người liên hệ</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <div class="row mb-2">
                    <div class="col-md-3">
                        <input class="form-control" placeholder="Số điện thoại người liên hệ" type="text"
                            ng-model="searchContact.phone" ng-keyup="$event.keyCode === 13 && submitSearchContact()">
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-primary h-100" ng-click="submitSearchContact()">
                            <i class="fa fa-search"></i>
                        </button>
                        <button type="button" class="btn btn-info h-100" ng-click="showContactForm(searchContact.customer_id)">
                            <i class="fa fa-plus"></i> Thêm mới
                        </button>
                    </div>
                </div>
                <div class="collapse border mb-2 p-2" id="contact-form">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Họ tên <span class="text-danger">(*)</span></label>
                                <input class="form-control" ng-class="{'is-invalid': contact_errors && contact_errors.fullname}" type="text" ng-model="contactToAdd.fullname">
                                <span class="invalid-feedback d-block" role="alert" ng-if="contact_errors && contact_errors.fullname">
                                    <strong><% contact_errors.fullname[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">CMT</label>
                                <input class="form-control" ng-class="{'is-invalid': contact_errors && contact_errors.identity_card_number}" type="text" ng-model="contactToAdd.identity_card_number">
                                <span class="invalid-feedback d-block" role="alert" ng-if="contact_errors && contact_errors.identity_card_number">
                                    <strong><% contact_errors.identity_card_number[0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input class="form-control" ng-class="{'is-invalid': contact_errors && contact_errors.email}" type="text" ng-model="contactToAdd.email">
                                <span class="invalid-feedback d-block" role="alert" ng-if="contact_errors && contact_errors.email">
                                    <strong><% contact_errors.email[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Chức vụ <span class="text-danger">(*)</span></label>
                                <input class="form-control" ng-class="{'is-invalid': contact_errors && contact_errors.role}" type="text" ng-model="contactToAdd.role">
                                <span class="invalid-feedback d-block" role="alert" ng-if="contact_errors && contact_errors.role">
                                    <strong><% contact_errors.role[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Sinh nhật</label>
                                <input class="form-control date-model date" ng-class="{'is-invalid': contact_errors && contact_errors.date_of_birth}" type="text" data-model="contactToAdd.date_of_birth">
                                <span class="invalid-feedback d-block" role="alert" ng-if="contact_errors && contact_errors.date_of_birth">
                                    <strong><% contact_errors.date_of_birth[0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <label class="form-label">Số điện thoại <span class="text-danger">(*)</span></label>
                    <span class="invalid-feedback d-block" role="alert" ng-if="contact_errors && contact_errors.phones">
                        <strong><% contact_errors.phones[0] %></strong>
                    </span>
                    <div class="row">
                        <div class="col-md-4" ng-repeat="phone in contactToAdd.phones track by $index">
                            <div class="form-group">
                                <div class="input-group mb-0">
                                    <input class="form-control telephone-input" ng-class="{'is-invalid': contact_errors && contact_errors['phones.' + $index]}" type="text" ng-model="contactToAdd.phones[$index]">
                                    <span class="input-group-btn">
                                        <button class="btn btn-addon text-danger" type="button" ng-click="removePhone(contactToAdd, $index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert" >
                                    <strong><% contact_errors['phones.' + $index][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <button type="button" class="btn btn-primary mb-2" title="Thêm số điện thoại" ng-click="addPhone(contactToAdd)">
                                <i class="fa fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Số tài khoản cá nhân</label>
                                <input class="form-control" ng-class="{'is-invalid': contact_errors && contact_errors.account_number}" type="text" ng-model="contactToAdd.account_number">
                                <span class="invalid-feedback d-block" role="alert" ng-if="contact_errors && contact_errors.account_number">
                                    <strong><% contact_errors.account_number[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Chủ tài khoản</label>
                                <input class="form-control uppercase" ng-class="{'is-invalid': contact_errors && contact_errors.account_name}" type="text" ng-model="contactToAdd.account_name">
                                <span class="invalid-feedback d-block" role="alert" ng-if="contact_errors && contact_errors.account_name">
                                    <strong><% contact_errors.account_name[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Ngân hàng</label>
                                <input class="form-control uppercase" ng-class="{'is-invalid': contact_errors && contact_errors.bank_name}" type="text" ng-model="contactToAdd.bank_name">
                                <span class="invalid-feedback d-block" role="alert" ng-if="contact_errors && contact_errors.bank_name">
                                    <strong><% contact_errors.bank_name[0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Tỉnh/Thành phố</label>
                                <select class="select2-modal-search-contact form-control" ng-class="{'is-invalid': contact_errors && contact_errors.bank_province_id}" ng-model="contactToAdd.bank_province_id">
                                    <option value="" ng-selected="!contactToAdd.bank_province_id">Chọn tỉnh/thành phố</option>
                                    <option ng-repeat="province in VNProvinces" ng-value="province.id" ng-selected="contactToAdd.bank_province_id == province.id">
                                        <% province.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="contact_errors && contact_errors.bank_province_id">
                                    <strong><% contact_errors.bank_province_id[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Chi nhánh</label>
                                <input class="form-control" ng-class="{'is-invalid': contact_errors && contact_errors.bank_branch}" type="text" ng-model="contactToAdd.bank_branch">
                                <span class="invalid-feedback d-block" role="alert" ng-if="contact_errors && contact_errors.bank_branch">
                                    <strong><% contact_errors.bank_branch[0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <button type="button" class="btn btn-success btn-cons" ng-click="submitContact()" ng-disabled="loadingSubmitContact">
                            <i ng-if="!loadingSubmitContact" class="fa fa-save"></i>
                            <i ng-if="loadingSubmitContact" class="fa fa-spin fa-spinner"></i>
                            Lưu
                        </button>
                        <a data-toggle="collapse" href="#contac-form" class="btn btn-danger btn-cons">
                            <i class="fa fa-remove"></i> Hủy
                        </a>
                    </div>
                </div>
                <table class="table table-bordered no-more-tables table-head-border hover">
                    <thead>
                        <tr>
                            <th class="text-center v-align-middle">STT</th>
                            <th class="text-center v-align-middle">Tên</th>
                            <th class="text-center v-align-middle">Số điện thoại</th>
                            <th class="text-center v-align-middle">Chức vụ</th>
                        </tr>
                    </thead>
                    <tbody id="accordion">
                        <tr ng-if="loadingContact">
                            <td colspan="4">
                                <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                            </td>
                        </tr>
                        <tr ng-if="!loadingContact && (!contacts || !contacts.length)">
                            <td colspan="4">
                                Không có dữ liệu
                            </td>
                        </tr>
                        <tr ng-if="!loadingContact && contacts && contacts.length" class="cursor-pointer"
                            ng-repeat-start="contact in contacts track by $index" ng-click="chooseContact(contact)" ng-attr-title="<% (contact.registers && contact.registers.length) ? 'Đã có người đăng ký' : '' %>">
                            <td class="text-center"><% $index + 1 %></td>
                            <td>
                                <div><% contact.fullname %></div>
                                <a ng-if="contact.created_by == {{ Auth::user()->id }} && (!contact.registers || !contact.registers.length)" href="javascript:void(0)" title="Sửa người liên hệ" ng-click="editContact(contact); $event.stopPropagation()">
                                    <small><i>Sửa người liên hệ</i></small>
                                </a>
                                <small ng-if="contact.registers && contact.registers.length" class="text-danger"><i>Đã được đăng ký</i></small>
                            </td>
                            <td><% contact.phones %></td>
                            <td><% contact.role %></td>
                        </tr>
                        <tr ng-repeat-end id="edit-contact-row<% contact.id %>" class="d-none">
                            <td colspan="4">
                                <div class="edit-contact" id="edit-contact<% contact.id %>" data-index="<% contact.id %>" data-parent="#accordion" class="collapse">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">Họ tên <span class="text-danger">(*)</span></label>
                                                <input class="form-control" ng-class="{'is-invalid': edit_contact_errors[contact.id] && edit_contact_errors[contact.id].fullname}" type="text" ng-model="contact.copy.fullname">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="edit_contact_errors[contact.id] && edit_contact_errors[contact.id].fullname">
                                                    <strong><% edit_contact_errors[contact.id].fullname[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">CMT</label>
                                                <input class="form-control" ng-class="{'is-invalid': edit_contact_errors[contact.id] && edit_contact_errors[contact.id].identity_card_number}" type="text" ng-model="contact.copy.identity_card_number">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="edit_contact_errors[contact.id] && edit_contact_errors[contact.id].identity_card_number">
                                                    <strong><% edit_contact_errors[contact.id].identity_card_number[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Email</label>
                                                <input class="form-control" ng-class="{'is-invalid': edit_contact_errors[contact.id] && edit_contact_errors[contact.id].email}" type="text" ng-model="contact.copy.email">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="edit_contact_errors[contact.id] && edit_contact_errors[contact.id].email">
                                                    <strong><% edit_contact_errors[contact.id].email[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Chức vụ <span class="text-danger">(*)</span></label>
                                                <input class="form-control" ng-class="{'is-invalid': edit_contact_errors[contact.id] && edit_contact_errors[contact.id].role}" type="text" ng-model="contact.copy.role">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="edit_contact_errors[contact.id] && edit_contact_errors[contact.id].role">
                                                    <strong><% edit_contact_errors[contact.id].role[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Sinh nhật</label>
                                                <input class="form-control date-model date" ng-class="{'is-invalid': edit_contact_errors[contact.id] && edit_contact_errors[contact.id].date_of_birth}" type="text" data-model="contact.copy.date_of_birth">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="edit_contact_errors[contact.id] && edit_contact_errors[contact.id].date_of_birth">
                                                    <strong><% edit_contact_errors[contact.id].date_of_birth[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <label class="form-label">Số điện thoại <span class="text-danger">(*)</span></label>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="edit_contact_errors[contact.id] && edit_contact_errors[contact.id].phones">
                                        <strong><% edit_contact_errors[contact.id].phones[0] %></strong>
                                    </span>
                                    <div class="row">
                                        <div class="col-md-4" ng-repeat="phone in contact.copy.phones track by $index">
                                            <div class="form-group">
                                                <div class="input-group mb-0">
                                                    <input class="form-control telephone-input" ng-class="{'is-invalid': edit_contact_errors[contact.id] && edit_contact_errors[contact.id]['phones.' + $index]}" type="text" ng-model="contact.copy.phones[$index]">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-addon text-danger" type="button" ng-click="removePhone(contact.copy, $index)">
                                                            <i class="fa fa-minus"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                                <span class="invalid-feedback d-block" role="alert" >
                                                    <strong><% edit_contact_errors[contact.id]['phones.' + $index][0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <button type="button" class="btn btn-primary mb-2" title="Thêm số điện thoại" ng-click="addPhone(contact.copy)">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Số tài khoản cá nhân</label>
                                                <input class="form-control" ng-class="{'is-invalid': edit_contact_errors[contact.id] && edit_contact_errors[contact.id].account_number}" type="text" ng-model="contact.copy.account_number">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="edit_contact_errors[contact.id] && edit_contact_errors[contact.id].account_number">
                                                    <strong><% edit_contact_errors[contact.id].account_number[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Chủ tài khoản</label>
                                                <input class="form-control uppercase" ng-class="{'is-invalid': edit_contact_errors[contact.id] && edit_contact_errors[contact.id].account_name}" type="text" ng-model="contact.copy.account_name">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="edit_contact_errors[contact.id] && edit_contact_errors[contact.id].account_name">
                                                    <strong><% edit_contact_errors[contact.id].account_name[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Ngân hàng</label>
                                                <input class="form-control uppercase" ng-class="{'is-invalid': edit_contact_errors[contact.id] && edit_contact_errors[contact.id].bank_name}" type="text" ng-model="contact.copy.bank_name">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="edit_contact_errors[contact.id] && edit_contact_errors[contact.id].bank_name">
                                                    <strong><% edit_contact_errors[contact.id].bank_name[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">Tỉnh/Thành phố</label>
                                                <select class="select2-modal-search-contact form-control" ng-class="{'is-invalid': edit_contact_errors[contact.id] && edit_contact_errors[contact.id].bank_province_id}" ng-model="contact.copy.bank_province_id">
                                                    <option value="" ng-selected="!contact.copy.bank_province_id">Chọn tỉnh/thành phố</option>
                                                    <option ng-repeat="province in VNProvinces" ng-value="province.id" ng-selected="contact.copy.bank_province_id == province.id">
                                                        <% province.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert" ng-if="edit_contact_errors[contact.id] && edit_contact_errors[contact.id].bank_province_id">
                                                    <strong><% edit_contact_errors[contact.id].bank_province_id[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">Chi nhánh</label>
                                                <input class="form-control" ng-class="{'is-invalid': edit_contact_errors[contact.id] && edit_contact_errors[contact.id].bank_branch}" type="text" ng-model="contact.copy.bank_branch">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="edit_contact_errors[contact.id] && edit_contact_errors[contact.id].bank_branch">
                                                    <strong><% contact_errors.bank_branch[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <button type="button" class="btn btn-success btn-cons" ng-click="submitEditContact(contact.copy)" ng-disabled="loadingEditContact[contact.id]">
                                            <i ng-if="!loadingEditContact[contact.id]" class="fa fa-save"></i>
                                            <i ng-if="loadingEditContact[contact.id]" class="fa fa-spin fa-spinner"></i>
                                            Lưu
                                        </button>
                                        <a data-toggle="collapse" href="#edit-contact<% contact.id %>" class="btn btn-danger btn-cons mb-0">
                                            <i class="fa fa-remove"></i> Hủy
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
