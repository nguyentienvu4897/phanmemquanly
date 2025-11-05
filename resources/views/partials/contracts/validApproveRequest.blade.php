<div ng-controller="ValidDate">
    <div class="modal fade" id="validApprove" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 ng-if="!place.id" class="semi-bold">Gửi duyệt hiệu lực</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="validApproveRequest">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Người ký hợp đồng</label>
                                    <input class="form-control" type="text" ng-value="form.customer_name" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Số điện thoại</label>
                                    <input class="form-control" type="text" ng-value="form.phone" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Ngày hiệu lực</label>
                                    <div class="input-group mb-0">
                                        <input class="form-control date" type="text" ng-model="form.valid_date" name="valid_date">
                                        <span class="input-group-addon">
											<i class="fa fa-calendar"></i>
										</span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['valid_date']">
										<strong><% errors['valid_date'][0] %></strong>
									</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">File đính kèm (PDF)</label>
                                    <input class="form-control" type="file" accept=".pdf" id="valid_approve_document" name="valid_approve_document">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['valid_approve_document']">
										<strong><% errors['valid_approve_document'][0] %></strong>
									</span>
                                </div>
                            </div>
{{--                            <div class="col-md-6">--}}
{{--                                <div class="form-group custom-group">--}}
{{--                                    <label class="form-label">Gửi duyệt</label>--}}
{{--                                    <div class="input-group mb-0">--}}
{{--                                        <input type="text" class="form-control"--}}
{{--                                               placeholder="Người duyệt hợp đồng..."--}}
{{--                                               value="<% form.approver.name || form.approver.fullname %>" disabled>--}}
{{--                                        <span class="input-group-btn">--}}
{{--                                            <button class="btn btn-default" type="button"--}}
{{--                                                    ng-click="searchEmployeeModal()">--}}
{{--                                                <i class="fa fa-search"></i>--}}
{{--                                            </button>--}}
{{--                                        </span>--}}
{{--                                    </div>--}}
{{--                                    <span class="invalid-feedback d-block" role="alert"--}}
{{--                                          ng-if="errors && errors['approver_id']">--}}
{{--                                        <strong><% errors['approver_id'][0] %></strong>--}}
{{--                                    </span>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="col-md-6">--}}
{{--                                <div class="form-group custom-group" ng-if="form.approver && form.approver.id">--}}
{{--                                    <label class="form-label required-label">Chức vụ</label>--}}
{{--                                    <select class="form-control select2-dynamic-modal" ng-model="form.approver_role_id">--}}
{{--                                        <option value="">Chọn chức vụ</option>--}}
{{--                                        <option ng-repeat="role in form.approver.roles" ng-value="role.id" ng-selected="form.approver_role_id == role.id">--}}
{{--                                            <% role.display_name %>--}}
{{--                                        </option>--}}
{{--                                    </select>--}}
{{--                                    <span class="invalid-feedback d-block" role="alert"--}}
{{--                                          ng-if="errors && errors['approver_role_id']">--}}
{{--                                        <strong><% errors['approver_role_id'][0] %></strong>--}}
{{--                                    </span>--}}
{{--                                </div>--}}
{{--                            </div>--}}
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label"><b>Người liên hệ</b></label>
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Tên</th>
                                            <th>Số điện thoại</th>
                                            <th>
                                                <button class="btn btn-link text-success p-0" ng-click="form.addContact()">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="c in form.contacts">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td>
                                                <input class="form-control" ng-model="c.name">
                                                <span class="invalid-feedback d-block" role="alert">
														<strong><% errors['contacts.' + $index + '.name'][0] %></strong>
													</span>
                                            </td>
                                            <td>
                                                <input class="form-control" ng-model="c.phone">
                                                <span class="invalid-feedback d-block" role="alert">
														<strong><% errors['contacts.' + $index + '.phone'][0] %></strong>
													</span>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-link text-danger p-0" ng-click="form.removeContact($index)">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.contacts.length">
                                            <td colspan="4">Chưa có dữ liệu</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                    <span class="invalid-feedback d-block" role="alert">
										<strong><% errors['contacts'][0] %></strong>
									</span>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <b>1. Khảo sát thiết kế mặt bằng</b>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Số buổi</label>
                                    <input class="form-control" type="text" ng-model="form.ground_design_time_amount">
                                    <span class="invalid-feedback d-block" role="alert">
										<strong><% errors['ground_design_time_amount'][0] %></strong>
									</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Thời gian dự kiến</label>
                                    <div class="input-group mb-0">
                                        <input class="form-control" type="text" date-form ng-model="form.ground_design_date">
                                        <span class="input-group-addon">
											<i class="fa fa-calendar"></i>
										</span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
										<strong><% errors['ground_design_date'][0] %></strong>
									</span>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <b>2. Giám sát thi công nền móng</b>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Số buổi</label>
                                    <input class="form-control" type="text" ng-model="form.construction_supervision_time_amount">
                                    <span class="invalid-feedback d-block" role="alert">
										<strong><% errors['construction_supervision_time_amount'][0] %></strong>
									</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Thời gian dự kiến</label>
                                    <div class="input-group mb-0">
                                        <input class="form-control" type="text" date-form ng-model="form.construction_supervision_date">
                                        <span class="input-group-addon">
											<i class="fa fa-calendar"></i>
										</span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
										<strong><% errors['construction_supervision_date'][0] %></strong>
									</span>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <b>3. Lắp đặt</b>
                            </div>
                            <div class="col-md-6 d-flex align-items-center">
                                <div class="form-group mt-3">
                                    <div class="border-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="need_install" ng-model="form.need_install">
                                            <label class="border-checkbox-label m-0" for="need_install">Cần lắp đặt</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group" ng-if="form.need_install">
                                    <label class="form-label required-label">Thời gian dự kiến</label>
                                    <div class="input-group mb-0">
                                        <input class="form-control" type="text" date-form ng-model="form.expect_install_date" name="expect_install_date">
                                        <span class="input-group-addon">
											<i class="fa fa-calendar"></i>
										</span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
										<strong><% errors['expect_install_date'][0] %></strong>
									</span>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group custom-group">
                                    <label class="form-label">Ghi chú</label>
                                    <input class="form-control" ng-model="form.valid_note">
                                    <span class="invalid-feedback d-block" role="alert">
										<strong><% errors['valid_note'][0] %></strong>
									</span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-body" ng-if="loading.info">
                    <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success btn-cons"
                            ng-click="submit()" ng-disabled="loading.submit">
                        <i ng-if="!loading.submit" class="fa fa-save"></i>
                        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                        Duyệt
                    </button>
                    <a data-dismiss="modal" href="javascript:void()" class="btn btn-danger btn-cons">
                        <i class="fa fa-remove"></i> Hủy
                    </a>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    @include('partials.modals.searchEmployee')
</div>


