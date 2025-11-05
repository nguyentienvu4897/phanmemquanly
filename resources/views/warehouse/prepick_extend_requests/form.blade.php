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
                    <div class="col-md-9">
                        <div class="form-group custom-group">
                        <label class="form-label required-label">Ghi chú</label>
                            <textarea class="form-control" ng-model="form.note" style="height: 90px"></textarea>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label>File đính kèm: </label>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments"
                                    title="<% d.name ? d.name : 'Chọn file' %>"
                                    ng-class="{'error': errors && errors['attachments.' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i
                                            class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                        for="document<% $index %>" ng-if="!d.name && !errors['attachments.' + $index]"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                        for="document<% $index %>" ng-if="d.name && !errors['attachments.' + $index]"></label>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name && errors && errors['attachments.' + $index]"  popover-error-file error-content="<% errors['attachments.' + $index][0] %>"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name && errors && errors['attachments.' + $index]"  popover-error-file error-content="<% errors['attachments.' + $index][0] %>"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                        for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file"
                                        accept=".pdf" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item" ng-if="!show">
                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                        ng-click="addFile()"></a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">
                                <div class="border-checkbox-section" title="Cần xuất">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.check_all">
                                        <label class="border-checkbox-label m-0" for="checkAll"></label>
                                    </div>
                                </div>
                            </th>
                            <th rowspan="2">Tên hàng hóa</th>
                            <th rowspan="2">Khách hàng</th>
                            <th rowspan="2" class="w-350">Hợp đồng</th>
                            <th rowspan="2">Đơn vị tính</th>
                            <th colspan="2">Số lượng</th>
                            <th rowspan="2">Ngày bắt đầu giữ</th>
                            <th rowspan="2">Hạn giữ hiện tại</th>
                            <th rowspan="2">Hạn giữ mới <span class="text-danger">(*)</span></th>
                        </tr>
                        <tr>
                            <th class="text-center">Đang giữ</th>
                            <th class="text-center">Cần gia hạn</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="product in form.products" ng-class="{'disabled': !product.need_extend, 'invalid': !product.is_valid}">
                            <td class="v-align-middle text-center"><% $index + 1 %></td>
                            <td class="v-align-middle text-center">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="product<% $index %>" ng-model="product.need_extend">
                                        <label class="border-checkbox-label m-0" for="product<% $index %>"></label>
                                    </div>
                                </div>
                            </td>
                            <td class="v-align-middle td-width-350">
                                <div><% product.product_name %></div>
                                <b>Model: </b><% product.model_name %><br>
                                <b>Mã: </b><% product.code %>
                            </td>
                           <td><% product.customer_code || product.detail.customer.code %> - <% product.customer_name || product.detail.customer.fullname %></td>
                           <td>
                                <div class="input-group mb-0">
                                    <span class="input-group-btn">
                                        <button class="btn btn-info" type="button" ng-click="product.searchContractAll()" >
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                    <input type="text" class="form-control" placeholder="Chọn hợp đồng"
                                        value="<% product.contractable_code %>" disabled>

                                    <span class="input-group-btn">
                                        <button class="btn btn-default" type="button" ng-click="product.clearContract()" ng-disabled="form.id">
                                            <i class="fa fa-remove"></i>
                                        </button>
                                    </span>
                                </div>
                           </td>
                           <td>
                                <select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id">
                                    <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                    <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['products.' + $index + '.unit_id']">
                                    <strong><% errors['products.' + $index + '.unit_id'][0] %></strong>
                                </span>
                           </td>
                           <td class="text-center"><% product.prepick_qty %></td>
                            <td>
                                <input class="form-control short-quantity" type="number" ng-model="product.extend_qty" ng-disabled="!product.need_extend">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['products.' + $index + '.extend_qty'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-center"><% (product.start_date || product.created_at)  | toDate | date:'dd/MM/yyyy' %></td>
                            <td class="text-center"><% product.expire_date | toDate | date:'dd/MM/yyyy' %></td>
                            <td>
                                <input class="form-control date" type="text" ng-model="product.new_expire_date" ng-disabled="!product.need_extend" ng-change="product.chooseDate(product.new_expire_date)">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['products.' + $index + '.new_expire_date'][0] %></strong>
                                </span>
                            </td>
                        </tr>
                        <tr ng-if="form.products.length">
                            <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                            <td class="text-center"><b><% form.sum_prepick %></b></td>
                            <td class="text-center"><b><% form.sum_qty %></b></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr ng-if="!form.products.length && !loading.detail">
                            <td colspan="9">Không có hàng hóa</td>
                        </tr>
                        <tr ng-if="loading.detail">
                            <td colspan="9">
                                <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                            </td>
                        </tr>
                    </tbody>
                </table>
                <span class="invalid-feedback d-block" role="alert"
                    ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
