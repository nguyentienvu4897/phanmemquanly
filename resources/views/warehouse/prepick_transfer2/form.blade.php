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
					<div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Người nhận</label>
                            <select class="form-control select2" ng-model="form.to_employee_id">
                                <option value="">Chọn người nhận</option>
                                <option ng-repeat="w in form.employees" value="<% w.id %>" ng-selected="form.to_employee_id == w.id">
                                    <% w.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['to_employee_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
					<div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Khách hàng nhận</label>
                            <select class="form-control select2-customers" ng-model="form.to_customer_id">
                                <option value="" >Chọn khách hàng</option>
                                {{-- <option ng-repeat="c in customers" ng-value="c.id" ng-selected="form.to_customer_id == c.id"><% c.name %></option> --}}
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['to_customer_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
					<div class="col-md-6">
                        <div class="form-group custom-group">
                        	<label class="form-label required-label">Hạn giữ</label>
                            <input type="text" class="form-control date" ng-model="form.expire_date">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['expire_date'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                        	<label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>File đính kèm:</label>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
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
                                <div class="document-item">
                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary" ng-click="addFile()"></a>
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
                            <th rowspan="2">Tên hàng</th>
							<th rowspan="2">Mã hàng</th>
                            <th rowspan="2">Đơn vị tính</th>
							<th rowspan="2">Từ xuất giữ</th>
                            <th colspan="2">Số lượng</th>
							<th rowspan="2">Hợp đồng</th>
							<th rowspan="2">
								<button class="btn btn-link text-success p-0" type="button"
                                    ng-click="searchProduct(getOptions())">
                                    <i class="fa fa-plus"></i>
                                </button>
							</th>
                        </tr>
                        <tr>
                            <th>Đang giữ</th>
                            <th>Chuyển</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="product in form.products">
                            <td class="text-center"><% $index + 1 %></td>
                            <td><% product.product_name || product.product.product_name %></td>
							<td><% product.code || product.product.code %></td>
                            <td><% product.unit_name %></td>
                            <td>
								<div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Từ xuất giữ..."
                                        value="<% product.prepick_detail_name %>"
                                        disabled>
                                    <span class="input-group-btn">
                                        <button class="btn btn-default" ng-disabled="!product.can_choose_prepick"
                                            type="button" ng-click="choosePrepickDetail(product)">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['products.' + $index + '.from_prepick_detail_id'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-center"><% product.prepick_detail.qty | number %></td>
							<td class="cost-cell">
								<input type="number" step="1" class="form-control" ng-model="product.qty">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                </span>
                            </td>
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
							<td class="text-center v-align-middle">
								<button class="btn btn-link text-danger p-0" type="button"
									ng-click="form.removeProduct($index)">
									<i class="fa fa-minus"></i>
								</button>
							</td>
                        </tr>
                        <tr ng-if="!form.products.length">
                            <td colspan="8">Không có hàng hóa</td>
                        </tr>
                    </tbody>
                </table>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
@include('partials.modals.searchProduct')
@include('partials.modals.searchPrepickDetail')
<hr>
<div class="text-right">
	<button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
		<i ng-if="!loading.submit" class="fa fa-save"></i>
		<i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
		Gửi
	</button>
	<a href="{{ route('PrepickTransfer2.index') }}?type=all" class="btn btn-danger btn-cons">
		<i class="fa fa-remove"></i> Hủy
	</a>
</div>
