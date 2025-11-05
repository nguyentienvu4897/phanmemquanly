<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Năm</label>
                            <select class="form-control select2-dynamic year_id" ng-model="form.year" ng-disabled="isShow" ng-change="filterDepartment();">
                                <option value="">Chọn năm</option>
                                <option ng-repeat="y in years" ng-value="y.id" ng-selected="form.year == y.id">
                                    <% y.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['year'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Hãng sản xuất</label>
                            <select class="form-control select2" ng-model="form.manufacture_id" ng-disabled="isShow" ng-change="form.changeForm()">
                                <option value="">Chọn hãng sản xuất</option>
                                <option value="<% d.id %>" ng-repeat="d in manufactures" ng-selected="form.manufacture_id == d.id">
                                    <% d.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['manufacture_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label>File đính kèm: </label>
                            <div class="d-flex flex-wrap">
                                <div class="document-item" ng-repeat="d in form.documents track by $index">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)" ng-if="!isShow">
                                        <i class="fa fa-times"></i>
                                    </a>
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div ng-if="!isShow" class="document-item" ng-repeat="d in addition_attachments track by $index" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg,.zip" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item" ng-if="!isShow">
									<label class="fa fa-plus fa-2x text-secondary cursor-pointer mb-0" for="attachments-chooser"></label>
                                    <input class="d-none" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg,.zip" id="attachments-chooser" multiple>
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
            <div class="card-header d-flex justify-content-between">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="table-responsive basic-table">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2" class="td-width-300">Tên hàng</th>
                                        <th rowspan="2">Mã hàng</th>
                                        <th rowspan="2" style="width: 120px">ĐVT</th>
                                        <th rowspan="2">SL <span class="text-danger">(*)</span></th>
                                        <th rowspan="2">DSTC tối thiểu <span class="text-danger">(*)</span></th>
                                        <th rowspan="2">Hệ số thưởng <span class="text-danger">(*)</span></th>
                                        <th colspan="2">Phòng ban phát triển</th>
                                        <th rowspan="2" ng-if="!isShow">
                                            <a href="javascript:void(0)" class="text-primary ml-1"
                                               ng-click="searchProduct(form.search, form.search)" ng-if="form.manufacture_id">
                                                <i class="fa fa-plus"></i>
                                            </a>
                                        </th>
                                        @if (isset($objects) && $objects->status == 2)
                                        <th rowspan="2">
                                            Hành động
                                        </th>
                                        @endif
                                    </tr>
                                    <tr>
                                        <th class="td-width-300">Tên phòng <span class="text-danger">(*)</span></th>
                                        <th class="space-normal">Quý áp dụng <span class="text-danger">(*)</span></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="detail in form.details">
                                        <td class="v-align-middle"><% $index + 1 %></td>
                                        <td class="v-align-middle td-width-300">
                                            <% detail.product_name %>
                                        </td>
                                        <td class="v-align-middle">
                                            <% detail.product_code %>
                                        </td>
                                        <td class="v-align-middle">
                                            <select class="form-control" ng-model="detail.unit_id">
                                                <option value="">Chọn đơn vị</option>
                                                <option ng-value="u.id" ng-repeat="u in detail.units" ng-selected="u.unit_id == detail.unit_id"><% u.name %></option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle">
                                            <input class="form-control text-right" ng-model="detail.qty" ng-disabled="isShow" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input class="form-control text-right" ng-model="detail.min_revenue" ng-disabled="isShow" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.min_revenue'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input class="form-control text-right" ng-model="detail.coefficient" ng-disabled="isShow" ng-change="detail.autoFillCoefficient($index)" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.coefficient'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle td-width-300">
                                            <select class="form-control select2-dynamic" ng-model="detail.department_id" ng-disabled="isShow" ng-change="detail.autoFillDepartment($index)">
                                                <option value="">Chọn phòng ban</option>
                                                <option ng-value="d.id" ng-repeat="d in departments" ng-selected="detail.department_id == d.id">
                                                    <% d.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.department_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle td-width-200">
                                            <div class="border-checkbox-section mt-1" title="Quý">
                                                <div class="border-checkbox-group border-checkbox-group-primary mx-1 my-1">
                                                    <input class="border-checkbox" type="checkbox" id="quarter_1<% $index %>" ng-model="detail.quarter_1" ng-disabled="isShow" ng-click="detail.autoFill('quarter_1', $index)">
                                                    <label class="border-checkbox-label m-0" for="quarter_1<% $index %>">Quý 1</label>
                                                    <a href="javascript:void(0)" class="text-danger ml-1 cursor-pointer" ng-if="detail.quarter_1 && detail.can_cancel"
                                                        ng-click="detail.cancel(detail.id, 1)">
                                                            <i class="fa fa-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="border-checkbox-section mt-1" title="Quý">
                                                <div class="border-checkbox-group border-checkbox-group-primary mx-1 my-1">
                                                    <input class="border-checkbox" type="checkbox" id="quarter_2<% $index %>" ng-model="detail.quarter_2" ng-disabled="isShow" ng-click="detail.autoFill('quarter_2', $index)">
                                                    <label class="border-checkbox-label m-0" for="quarter_2<% $index %>">Quý 2</label>
                                                    <a href="javascript:void(0)" class="text-danger ml-1 cursor-pointer" ng-if="detail.quarter_2 && detail.can_cancel"
                                                        ng-click="detail.cancel(detail.id, 2)">
                                                            <i class="fa fa-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="border-checkbox-section mt-1" title="Quý">
                                                <div class="border-checkbox-group border-checkbox-group-primary mx-1 my-1">
                                                    <input class="border-checkbox" type="checkbox" id="quarter_3<% $index %>" ng-model="detail.quarter_3" ng-disabled="isShow" ng-click="detail.autoFill('quarter_3', $index)">
                                                    <label class="border-checkbox-label m-0" for="quarter_3<% $index %>">Quý 3</label>
                                                    <a href="javascript:void(0)" class="text-danger ml-1 cursor-pointer" ng-if="detail.quarter_3 && detail.can_cancel"
                                                        ng-click="detail.cancel(detail.id, 3)">
                                                            <i class="fa fa-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="border-checkbox-section mt-1" title="Quý">
                                                <div class="border-checkbox-group border-checkbox-group-primary mx-1 my-1">
                                                    <input class="border-checkbox" type="checkbox" id="quarter_4<% $index %>" ng-model="detail.quarter_4" ng-disabled="isShow" ng-click="detail.autoFill('quarter_4', $index)">
                                                    <label class="border-checkbox-label m-0" for="quarter_4<% $index %>">Quý 4</label>
                                                    <a href="javascript:void(0)" class="text-danger ml-1 cursor-pointer" ng-if="detail.quarter_4 && detail.can_cancel"
                                                        ng-click="detail.cancel(detail.id, 4)">
                                                            <i class="fa fa-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.quarter'][0] %></strong>
                                            </span>
                                        </td>

                                        <td class="text-center v-align-middle" ng-if="!isShow">
                                            <a href="javascript:void(0)" class="text-danger ml-1"
                                               ng-click="form.removeDetail($index)">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                        @if (isset($objects) && $objects->status == 2)
                                        <td class="text-center v-align-middle" >
                                            <div class="btn-group btn-action">
                                                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class = "fa fa-cog"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a href="#"  class="dropdown-item" title="Hủy" ng-click="detail.can_cancel = !detail.can_cancel"><i class="fa fa-angle-right"></i> Hủy quý áp dụng</a>
                                                </div>
                                            </div>
                                        </td>
                                        @endif
                                    </tr>
                                    <tr ng-if="form.details.length == 0">
                                        <td colspan="9">Không có dữ liệu</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.details[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.modals.searchProduct')
<hr>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit" ng-if="!isShow">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>

    <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit" ng-if="!isShow">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu và duyệt
    </button>

    <a href="{{ route('targetDevelopProduct.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Quay lại
    </a>
</div>
