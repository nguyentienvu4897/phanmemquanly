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
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Nhà cung cấp</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.supplier_id" ng-disabled="! form.price_list_valid_id" ng-change="getSupplier()">
                                <option value="">Chọn NCC</option>
                                <option ng-repeat="s in form.suppliers" ng-value="s.id" ng-selected="s.id == form.supplier_id">
                                    <% s.fullname %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.supplier_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Số km tính cước vượt trội</label>
                            <span class="text-danger">(*)</span>
                            <input type="number" class="form-control" ng-model="form.min_extra_km">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.min_extra_km[0] %></strong>
                            </span>
                        </div>
                    </div>
{{--                    <div class="col-md-4">--}}
{{--                        <div class="form-group">--}}
{{--                            <label class="form-label">Kho xuất phát</label>--}}
{{--                            <span class="text-danger">(*)</span>--}}
{{--                            <select class="form-control select2" ng-model="form.warehouses" multiple ng-disabled="! form.price_list_valid_id">--}}
{{--                                <option ng-repeat="w in form.all_warehouses" ng-value="w.id" ng-selected="arrayInclude(form.warehouses, w.id)">--}}
{{--                                    <% w.name %>--}}
{{--                                </option>--}}
{{--                            </select>--}}
{{--                            <span class="invalid-feedback d-block" role="alert">--}}
{{--                                <strong><% errors.warehouses[0] %></strong>--}}
{{--                            </span>--}}
{{--                        </div>--}}
{{--                    </div>--}}

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Chọn bảng giá hiệu lực</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.price_list_valid_id" ng-change="changePriceListValid(form.price_list_valid_id)" ng-disabled="mode == 'edit'">
                                <option value="">Bảng giá hiệu lực</option>
                                <option ng-repeat="l in priceListValid track by $index" ng-value="l.id"
                                        ng-selected="l.id == form.price_list_valid_id">
                                    <% l.code %>
                                </option>
                            </select>

                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.price_list_valid_id[0] %></strong>
                            </span>
                        </div>
                    </div>

                </div>
                <div class="row" ng-if="form.supplier.type == 1">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">CMT</label>
                            <span class="text-danger">(*)</span>
                            <input type="text" class="form-control" ng-model="form.identity_card_number">
                            <span class="invalid-feedback d-block" role="alert">
								<strong><% errors.identity_card_number[0] %></strong>
							</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Ngày cấp</label>
                            <span class="text-danger">(*)</span>
                            <input type="text" date-form class="form-control" ng-model="form.identity_card_date">
                            <span class="invalid-feedback d-block" role="alert">
								<strong><% errors.identity_card_date[0] %></strong>
							</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Nơi cấp</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-dynamic" ng-model="form.identity_card_place">
                                <option value="">Nơi cấp</option>
                                <option ng-repeat="p in form.provinces" value="<% p.id %>" ng-selected="p.id == form.identity_card_place">
                                    <% p.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
								<strong><% errors.identity_card_place[0] %></strong>
							</span>
                        </div>
                    </div>
                </div>
                <div class="row" ng-if="form.supplier.type == 2">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">MST</label>
                            <span class="text-danger">(*)</span>
                            <input type="text" class="form-control" ng-model="form.tax_code">
                            <span class="invalid-feedback d-block" role="alert">
								<strong><% errors.tax_code[0] %></strong>
							</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Người đại diện</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-dynamic" ng-model="form.deputy_id">
                                <option value="">Chọn người đại diện</option>
                                <option ng-repeat="deputy in form.supplier.deputies"
                                        ng-value="deputy.id"
                                        ng-selected="form.deputy_id == deputy.id">
                                    <% deputy.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
								<strong><% errors['deputy_id'][0] %></strong>
							</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Chức vụ</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" type="text" ng-value="form.deputy_role" disabled>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['deputy_role'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Tài khoản công ty</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.company_account_id">
                                <option value="">Chọn tài khoản</option>
                                <option ng-repeat="acc in form.accounts" value="<% acc.id %>" ng-selected="form.company_account_id == acc.id">
                                    <% acc.account_number %> tại <% acc.bank_name %> chi nhánh <% acc.bank_branch %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
								<strong><% errors['company_account_id'][0] %></strong>
							</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.note[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <hr>
                        <div class="form-group">
                            <label>File đính kèm (PDF) </label>
                            <span class="text-danger">(*)</span>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                    <a href="<% d %>" target="blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments"
                                     title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item">
                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary" ng-click="addFile()"></a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit || ! form.price_list_valid_id">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit || ! form.price_list_valid_id">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Gửi
    </button>
    <a href="{{ route('deliveryContract.all') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
