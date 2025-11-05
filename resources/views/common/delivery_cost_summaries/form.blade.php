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
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.note[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>File đính kèm (PDF): </label>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                    <a href="<% d %>" target="blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>">
                                        <% getFileName(d) %>
                                    </a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>">
                                        <% d.name ? d.name : 'Chọn file' %>
                                    </label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item">
                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary" ng-click="addFile()"></a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                <strong>
                    <% errors['attachments'][0] %>
                </strong>
            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="card" ng-if="form.id">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item" ng-repeat="q in form.quotations">
                        <a class="nav-link h-100 d-flex align-items-center" data-toggle="tab" ng-click="form.active = $index"
                            href="#quotation<% $index %>" role="tab" ng-class="{'active': form.active == $index}">
                            <span><% q.supplier_name %></span>
                            <button class="btn btn-link text-danger" ng-click="removeQuotation($index, q)">
                                <i class="fa fa-times"></i>
                            </button>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0" ng-repeat="q in form.quotations" id="quotation<% $index %>" ng-class="{'active': form.active == $index}">
                        <div class="form-group" ng-if="q.attachment">
                            <label>File báo giá</label>
                            <a ng-href="<% q.attachment.path %>"><% q.attachment.name %></a>
                        </div>
                        <div class="table-responsive w-100">
                            <table class="table table-bordered no-more-tables table-hover table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2">Tuyến đường</th>
                                        <th rowspan="2">Số km</th>
                                        <th ng-repeat="v in q.vehicles" colspan="<% v.payloads.length %>">
                                            <% v.vehicle_category.name%>
                                        </th>
                                        <th></th>
                                    </tr>
                                    <tr>
                                        <th ng-repeat="p in q.payloads">
                                            <% p.vehicle_payload.name %>
                                        </th>
                                        <th></th>
                                    </tr>
                                    <tr>
                                        <th>Giá cước vượt trội</th>
                                        <th>-</th>
                                        <th ng-repeat="p in q.payloads" class="text-right">
                                            <span><% p.extra_price %></span>
                                        </th>
                                        <td colspan="text-left" style="width: 40px">
                                            <button class="btn btn-link text-primary" ng-click="showEditExtraPrice($index, q)">
                                                <i class="fa fa-pencil text-primary"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="r in q.roads">
                                        <td>
                                            <% r.road.name %>
                                        </td>
                                        <td class="text-center">
                                            <% r.km %>
                                        </td>
                                        <td ng-repeat="p in q.payloads" class="text-right">
                                            <span><% p.roads[$parent.$index].cost %></span>
                                        </td>
                                        <td  style="width: 40px">
                                            <button class="btn btn-link text-primary" ng-click="showEditRoad(r, $index, q)">
                                                <i class="fa fa-pencil text-primary"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['quotations'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit" ng-if="form.id">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Gửi
    </button>
    <a href="{{ route('DeliveryCostSummary.index') }}?type=all" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
