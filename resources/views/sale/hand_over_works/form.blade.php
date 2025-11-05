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
                            <label class="required-label">Ngày bàn giao </label>
                            <input type="text" class="form-control" ng-model="form.date" disabled/>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="required-label">Lý do bàn giao</label>
                            <select class="form-control" ng-model="form.reason" ng-change="form.changeReason()" ng-disabled="show">
                                <option value="">Chọn lý do</option>
                                <option value="<% m.id %>" ng-repeat="m in reasons" ng-selected="m.id == form.reason"><% m.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['reason']">
                                <strong><% errors['reason'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label>Người bàn giao</label>
                            <input type="text" class="form-control" ng-model="form.creator" disabled />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label>Phòng bàn giao</label>
                            <input type="text" class="form-control" ng-model="form.department_creator" disabled />
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="required-label">Diễn giải</label>
                            <textarea type="text" class="form-control" ng-model="form.note" ng-disabled="show"></textarea>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['reason']">
                                <strong><% errors['reason'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="required-label">File đính kèm: </label>
                            <div class="d-flex flex-wrap">
                                <div class="document-item" ng-repeat="d in form.documents track by $index">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)" ng-if="!show">
                                        <i class="fa fa-times"></i>
                                    </a>
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div ng-if="!show" class="document-item" ng-repeat="d in addition_attachments track by $index" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg,.zip" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item" ng-if="!show">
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
            <div class="card-header">
                <h4>Thông tin chi tiết</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12 p-b-15">
                        <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                            <li class="nav-item active">
                                <a class="nav-link" data-toggle="tab" href="#hop_dong_ban" role="tab" aria-expanded="false">Hợp đồng bán hàng</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#hop_dong_mua" role="tab" aria-expanded="true">Hợp đồng mua hàng</a>
                            </li>
                        </ul>
                        <div class="tab-content tab-custom">
                            {{-- hop dong ban hang --}}
                            <div class="tab-pane p-0 active" id="hop_dong_ban" aria-expanded="false" >
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th class="text-center v-align-middle" style="width: 60px">STT</th>
                                        <th class="text-center v-align-middle" style="width: 350px; max-width: 350px">Số hợp đồng</th>
                                        <th class="text-center v-align-middle">Khách hàng</th>
                                        <th class="text-center v-align-middle">Phương án bàn giao <span class="text-danger"></span></th>
                                        <th class="text-center v-align-middle td-width-300">Người tiếp nhận</th>
                                        <th class="text-center v-align-middle">Phòng ban tiếp nhận</th>
                                        <th class="text-center v-align-middle ">Tỷ lệ % chuyển cho Phòng tiếp nhận</th>
                                        <th class="text-center v-align-middle ">Tỷ lệ % chuyển cho nhân viên tiếp nhận</th>
                                        <th class="text-center v-align-middle" ng-if="!show"><span class="text-primary cursor-pointer"><i ng-click="form.addDetail(1)" class="fa fa-plus"></i></span></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat-start="(dIndex, detail) in form.sell_contracts track by $index">
                                        <td class="text-center" rowspan="<% detail.rowspan %>"><% $index + 1 %></b></td>
                                        <td rowspan="<% detail.rowspan %>">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control"
                                                       placeholder="Hợp đồng..."
                                                       ng-model="detail.contractable_code" disabled>
                                                <span class="input-group-btn" ng-if="!show">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="detail.showModalChooseContract(1)">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <button class="btn btn-link text-danger p-0" type="button" ng-if="!show"
                                                ng-click="form.removeDetail(1, dIndex)"  title="xóa dòng">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+dIndex+'.contractable_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="<% detail.rowspan %>">
                                            <% detail.objectable_code %> - <% detail.objectable_name %>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+dIndex+'.objectable_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="<% detail.rowspan %>">
                                            <select class="form-control" ng-model="detail.method" ng-change="detail.autoFillMethod(1, dIndex)" ng-disabled="show">
                                                <option value="" ng-selected="!detail.method">Chọn phương án bàn giao</option>
                                                <option ng-value="m.id" ng-repeat="m in methods" ng-selected="m.id == detail.method"><% m.name %></option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+dIndex+'.method'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr ng-repeat="(eIndex, e) in detail.employees track by $index">
                                        <td class="td-width-300">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control" placeholder="Người tiếp nhận..."
                                                    value="<% e.employee_code %> - <% e.employee_name %>" disabled>
                                                <span class="input-group-btn" ng-if="!show">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="e.chooseEmployee(1, dIndex, eIndex)">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+dIndex+'.employees.'+eIndex+'.receiver_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td><% e.department_receiver_name %></td>
                                        <td>
                                            <input class="form-control text-right" ng-model="e.department_percent" ng-disabled="show" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+dIndex+'.employees.'+eIndex+'.department_percent'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control text-right" ng-model="e.employee_percent" ng-disabled="show" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+dIndex+'.employees.'+eIndex+'.employee_percent'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle" ng-if="!show">
                                            <span class="text-danger"><i class="fa fa-minus" ng-click="detail.removeEmployee(eIndex)"></i></span>
                                        </td>
                                    </tr>
                                    <tr ng-if="!show">
                                        <td colspan="5">
                                            <span class="text-primary cursor-pointer" ng-click="detail.addEmployee()"><i class="fa fa-plus"></i> Thêm người tiếp nhận</span>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+dIndex+'.employees'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="form.sell_contracts.length == 0">
                                        <td colspan="9">Không có dữ liệu</td>
                                    </tr>
                                    </tbody>
                                </table>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['details']">
                                    <strong><% errors['details'][0] %></strong>
                                </span>
                            </div>
                            {{-- hop dong mua hang --}}
                            <div class="tab-pane p-0" id="hop_dong_mua" aria-expanded="true">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th class="text-center v-align-middle" style="width: 60px">STT</th>
                                        <th class="text-center v-align-middle" style="width: 350px; max-width: 350px">Số hợp đồng</th>
                                        <th class="text-center v-align-middle">Nhà cung cấp</th>
                                        <th class="text-center v-align-middle">Phương án bàn giao <span class="text-danger">(*)</span></th>
                                        <th class="text-center v-align-middle td-width-300">Người tiếp nhận</th>
                                        <th class="text-center v-align-middle ">Phòng ban tiếp nhận</th>
                                        <th class="text-center v-align-middle ">Tỷ lệ % chuyển cho Phòng tiếp nhận</th>
                                        <th class="text-center v-align-middle ">Tỷ lệ % chuyển cho nhân viên tiếp nhận</th>
                                        <th class="text-center v-align-middle" ng-if="!show"><span class="text-primary cursor-pointer"><i ng-click="form.addDetail(2)" class="fa fa-plus"></i></span></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat-start="(dIndex, detail) in form.buy_contracts track by $index">
                                        <td class="text-center" rowspan="<% detail.rowspan %>"><% $index + 1 %></b></td>
                                        <td rowspan="<% detail.rowspan %>">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control"
                                                       placeholder="Hợp đồng..."
                                                       ng-model="detail.contractable_code" disabled>
                                                <span class="input-group-btn" ng-if="!show">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="detail.showModalChooseContract(2)">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="form.removeDetail(2, dIndex)"  title="xóa dòng">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+dIndex+'.contractable_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="<% detail.rowspan %>">
                                            <% detail.objectable_code %> - <% detail.objectable_name %>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+dIndex+'.objectable_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="<% detail.rowspan %>">
                                            <select class="form-control" ng-model="detail.method" ng-change="detail.autoFillMethod(2, dIndex)" ng-disabled="show">
                                                <option value="" ng-selected="!detail.method">Chọn phương án bàn giao</option>
                                                <option ng-value="m.id" ng-repeat="m in methods" ng-selected="m.id == detail.method"><% m.name %></option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+dIndex+'.method'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr ng-repeat="(eIndex, e) in detail.employees track by $index">
                                        <td class="td-width-300">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control" placeholder="Người tiếp nhận..."
                                                    value="<% e.employee_code %> - <% e.employee_name %>" disabled>
                                                <span class="input-group-btn" ng-if="!show">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="e.chooseEmployee(2, dIndex, eIndex)">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+dIndex+'.employees.'+eIndex+'.receiver_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td><% e.department_receiver_name %></td>
                                        <td>
                                            <input class="form-control text-right" ng-model="e.department_percent" ng-disabled="show"/>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+dIndex+'.employees.'+eIndex+'.department_percent'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control text-right" ng-model="e.employee_percent" ng-disabled="show" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+dIndex+'.employees.'+eIndex+'.employee_percent'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle" ng-if="!show">
                                            <span class="text-danger"><i class="fa fa-minus" ng-click="detail.removeEmployee(eIndex)"></i></span>
                                        </td>
                                    </tr>
                                    <tr ng-if="!show">
                                        <td colspan="5">
                                            <span class="text-primary cursor-pointer" ng-click="detail.addEmployee()"><i class="fa fa-plus"></i> Thêm người tiếp nhận</span>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="form.buy_contracts.length == 0">
                                        <td colspan="9">Không có dữ liệu</td>
                                    </tr>
                                    </tbody>
                                </table>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['details']">
                                    <strong><% errors['details'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



        </div>

    </div>
</div>
