<style>
    .employee-area {
        border: 1px dashed green !important;
        border-radius: 4px;
    }

    .employee-item {
        background-color: #2ecc71 !important;
        color: white;
        border-radius: 4px;
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card" style="margin-bottom: 10px">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_at %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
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
                                <div class="document-item" ng-repeat="d in addition_attachments track by $index" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}" ng-if="!show">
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
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['attachments'][0] || errors['attachments.0'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th style="width: 60px">STT</th>
                            <th style="min-width: 350px">Tên dịch vụ
                                <button class="btn btn-link text-primary p-0" type="button" ng-if="!show"
                                        ng-click="form.addDetail()" >
                                    <i class="fa fa-plus"></i>
                                </button>
                            </th>
                            <th>ĐVT</th>
                            <th>Số lượng</th>
                            <th>Giá đề xuất mua trước VAT</th>
                            @if(isset($object) && ($object->canKsApprove() || $object->status == 4))
                            <th>Giá duyệt</th>
                            @endif
                            <th>Thành tiền đề xuất</th>
                            @if(isset($object) && ($object->canKsApprove() || $object->status == 4))
                            <th>Thành tiền duyệt</th>
                            @endif
                            <th>Nhà cung cấp</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tr ng-repeat="(index, detail) in form.details">
                            <td class="text-center">
                                <% $index + 1 %>
                            </td>
                            <td class="td-width-250">
                                <select class="form-control select2-dynamic" ng-model="detail.cost_id" ng-if="!show"  ng-change="detail.changeCost()">
                                    <option value="">Chon dịch vụ</option>
                                    <option ng-repeat="cost in costs" ng-value="cost.id" ng-selected="cost.id == detail.cost_id">
                                        <% cost.name %>
                                    </option>
                                </select>
                                <span ng-if="show"><% detail.cost_name %></span>
                            </td>
                            <td>Gói</td>
                            <td>
                                <input class="form-control text-right" ng-model="detail.qty" ng-disabled="show" />
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['details.'+ index +'.qty'][0] %></strong>
                                </span>
                            </td>
                            <td>
                                <input class="form-control text-right" ng-model="detail.price" @if(!(isset($object) && $object->canSendKsApproveAgain())) ng-disabled="show" @endif />
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['details.'+ index +'.price'][0] %></strong>
                                </span>
                            </td>
                            @if (isset($object) && ($object->canKsApprove() || $object->status == 4))
                            <td>
                                <input class="form-control text-right" ng-model="detail.price_approve" @if ($object->status == 4) disabled @endif />
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['details.'+ index +'.price_approve'][0] %></strong>
                                </span>
                            </td>
                            @endif
                            <td class="text-right"><% detail.amount | number %></td>
                            @if (isset($object) && ($object->canKsApprove() || $object->status == 4))
                            <td class="text-right"><% detail.amount_approve | number %></td>
                            @endif
                            <td class="td-width-300">
                                <select class="form-control select2-dynamic" ng-model="detail.supplier_id" @if(!(isset($object) && $object->canKsApprove())) ng-if="!show" @endif >
                                    <option value="">Chọn nhà cung cấp</option>
                                    <option ng-repeat="supplier in suppliers" ng-value="supplier.id" ng-selected="supplier.id == detail.supplier_id">
                                        <% supplier.name %>
                                    </option>
                                </select>
                                @if(!(isset($object) && $object->canKsApprove()))
                                <span ng-if="show"><% detail.supplier_name %></span>
                                @endif
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['details.'+ index +'.supplier_id'][0] %></strong>
                                </span>
                            </td>

                            <td class="text-center v-align-middle" ng-if="!show">
                                <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="form.removeDetail(index)" >
                                    <i class="fa fa-minus"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <th colspan="8" ng-if="form.details.length == 0">
                                Không có dữ liệu
                            </th>
                        </tr>
                        <tr>
                            <th colspan="4"></th>
                            <th>Thành tiền</td>
                            <th class="text-right"><% form.summary.amount | number %></td>
                            @if (isset($object) && ($object->canKsApprove() || $object->status == 4))
                            <th>Thành tiền duyệt</td>
                            <th class="text-right"><% form.summary.amount_approve | number %></td>
                            @endif
                        </tr>
                        <tr>
                            <th colspan="4"></th>
                            <th>VAT(%)
                                <input class="form-control text-right" ng-model="form.vat_percent" ng-disabled="show" />
                            </td>
                            <th class="text-right"><% form.summary.vat_cost | number %></td>
                            @if (isset($object) && ($object->canKsApprove() || $object->status == 4))
                            <th>VAT</td>
                            <th class="text-right"><% form.summary.vat_cost_approve | number %></td>
                            @endif
                        </tr>
                        <tr>
                            <th colspan="4"></th>
                            <th>Tổng thanh tiền</td>
                            <th class="text-right"><% form.summary.amount_after_vat | number %></td>
                            @if (isset($object) && ($object->canKsApprove() || $object->status == 4))
                            <th>Tổng thanh tiền</td>
                            <th class="text-right"><% form.summary.amount_approve_after_vat | number %></td>
                            @endif
                        </tr>
                    </table>
                </div>
                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['details']">
                    <strong><% errors['details'][0] %></strong>
                </span>
            </div>
        </div>
    </div>

</div>
    @if (isset($object) && ($object->canDepartmentApprove() || $object->canKsApprove()))
    <div class="card">
        <div class="card-header">
            <h4>Ghi chú duyệt</h4>
        </div>
        <div class="card-block">
            <div class="row">
                <div class="col-6">
                    <div class="form-group custom-group">
                        <label>Trưởng phòng duyệt</label>
                        <textarea class="form-control" rows="3" ng-model="form.comment" @if($object->canKsApprove()) disabled @endif></textarea>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['comment'][0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group custom-group">
                        <label>Kiểm soát duyệt</label>
                        <textarea class="form-control" rows="3" ng-model="form.ks_comment" @if($object->canDepartmentApprove()) disabled @endif></textarea>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['ks_comment'][0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="row" ng-if="show">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group custom-group">
                                <label>Trưởng phòng duyệt</label>
                                <textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group custom-group">
                                <label>Kiểm soát duyệt</label>
                                <textarea class="form-control" rows="3" ng-model="form.ks_comment" disabled></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endIf


<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>


