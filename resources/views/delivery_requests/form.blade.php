<style>

    .icon-remove-column {
        position: absolute;
        top: -3px;
        right: 2px;
        cursor: pointer;
    }

    .form-tag .tags {
        border-radius: 5px;
    }

    .form-tag .tags .tag-list li {
        /* background-color: #e4e4e4;
        background: none; */
        background: -webkit-linear-gradient(top, #e4e4e4 0, #e4e4e4 47%, #e4e4e4 100%)
    }
    .border-none tr td{
        border: none;
        padding: 0 5px;
    }
    .v-table th, v-table td {
        min-width: 200px;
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
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#van_chuyen" role="tab" aria-expanded="false">
                            Vận chuyển
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#boc_xep" role="tab" aria-expanded="false">
                            Bốc xếp
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="van_chuyen">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <div class="input-group mb-0">
                                        <label class="required-label">Chọn đơn hàng/Hợp đồng</label>
                                        <div class="input-group mb-0">
                                            <input type="text" class="form-control" placeholder="Chọn Đơn hàng/Hợp đồng..."
                                                   ng-model="form.contractable_code" disabled>
                                            <span class="input-group-btn">
                                        <button class="btn btn-default" type="button"
                                                ng-click="form.chooseAllContract()">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                             <strong><% errors.contractable_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <div class="input-group mb-0">
                                        <label class="required-label">Chọn phiếu YCXH/YCNH</label>
                                        <div class="input-group mb-0">
                                            <input type="text" class="form-control" placeholder="Chọn phiếu YCXH/YCNH..."
                                                   ng-model="form.objectable_code" disabled>
                                            <span class="input-group-btn">
                                        <button class="btn btn-default" type="button"
                                                ng-click="form.chooseAllBillRequest()">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                             <strong><% errors.objectable_id[0] %></strong>
                                    </span>
                                </div>


                            </div>

                            <div class="col-md-6" ng-if="form.id">
                                <div class="form-group custom-group">
                                    <label>Mã phiếu</label>
                                    <input class="form-control" ng-model="form.code" disabled/>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Khách hàng</label>
                                    <input class="form-control" disabled ng-model="form.customer_name"/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Người liên hệ</label>
                                    <input class="form-control" disabled ng-model="form.customer_contact_name"/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Số ĐT người liên hệ</label>
                                    <input class="form-control" disabled ng-model="form.customer_contact_phone"/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Địa điểm giao hàng</label>
                                    <input class="form-control" disabled ng-model="form.delivery_place"/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Thời gian vận chuyển</label>
                                    <input class="form-control timePicker" ng-model="form.delivery_date"/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Ghi chú</label>
                                    <textarea class="form-control" ng-model="form.note"></textarea>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.note[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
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
                                                   for="document<% $index %>" ng-if="!d.name"></label>
                                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                                   for="document<% $index %>" ng-if="d.name"></label>
                                            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                                   for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                            <input class="d-none attachments" data-index="<% $index %>" type="file"
                                                   accept=".pdf,.xlsx,.xls,.jpeg,.png" id="document<% $index %>" name="attachments[]">
                                        </div>
                                        <div class="document-item">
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
                    <div class="tab-pane p-0" id="boc_xep">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label>Tổng số kiện</label>
                                    <input class="form-control" ng-model="form.sum_box" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label>Phương thức bốc xếp</label>
                                    <input class="form-control" ng-model="form.carry_method" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label>Địa điểm bốc xếp</label>
                                    <input class="form-control" ng-model="form.carry_place" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label>Thời gian bốc xếp</label>
                                    <input class="form-control timePicker" ng-model="form.carry_date" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Tên hàng</th>
                                        <th>Model</th>
                                        <th>Mã hàng hóa</th>
                                        <th>ĐVT</th>
                                        <th>Số lượng</th>
                                        <th>Số kiện</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="detail in form.details track by $index">
                                        <td class="text-left v-align-middle"><% $index + 1 %></td>
                                        <td class="text-left v-align-middle"><% detail.product_name %></td>
                                        <td class="text-left v-align-middle"><% detail.model_name %></td>
                                        <td class="text-left v-align-middle"><% detail.code %></td>
                                        <td class="text-left v-align-middle"><% detail.unit_name %></td>
                                        <td class="text-left v-align-middle"><% detail.qty %></td>
                                        <td class="text-left v-align-middle">
                                            <input type="number" class="form-control" ng-model="detail.box_number">
                                        </td>
                                    </tr>
                                    <tr ng-if="form.details.length == 0">
                                        <td colspan="7">Không có dữ liệu</td>
                                    </tr>
                                    </tbody>
                                </table>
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
</div>
