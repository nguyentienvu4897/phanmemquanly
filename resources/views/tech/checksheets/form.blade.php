<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Các nhóm áp dụng</label>
                            <select class="form-control select2" ng-model="form.groups" multiple>
                                <option ng-repeat="g in form.all_groups" value="<% g.id %>" ng-selected="arrayInclude(form.groups, g.id)">
                                    <% g.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['groups'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['note'][0] %></strong>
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
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th style="min-width: 250px">Nhóm</th>
                                <th style="width: 1000px">Các đầu mục</th>
                                <th class="text-center v-align-middle">
                                    <button class="btn btn-link text-success p-0" type="button"
                                        ng-click="form.addDetail()">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </th>
                            </tr>
                        </thead>
                        <tbody ui-sortable ng-model="form._details">
                            <tr ng-repeat="d in form._details">
                                <td class="v-align-middle text-center"><% $index + 1 %></td>
                                <td class="v-align-middle">
                                    <input class="form-control" ng-model="d.content">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['details.' + $index + '.content'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <div ui-sortable ng-model="d._items">
                                        <div ng-repeat="i in d._items" class="d-flex align-items-center border justify-content-around m-1 px-2 py-1">
                                            -
                                            <div>
                                                <input class="form-control" style="width: 600px" ng-model="i.content">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['details.' + $parent.$index + '.items.' + $index + '.content'][0] %></strong>
                                                </span>
                                            </div>
                                            <div>
                                                <select class="form-control" style="width: 250px" ng-model="i.type">
                                                    <option value="">Chọn loại</option>
                                                    <option ng-repeat="t in i.types" value="<% t.id %>" ng-selected="t.id == i.type">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['details.' + $parent.$index + '.items.' + $index + '.type'][0] %></strong>
                                                </span>
                                            </div>
                                            <button class="btn btn-link text-danger" ng-click="d.removeItem($index)">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['details.' + $index + '.items'][0] %></strong>
                                    </span>
                                    <a href="javascript:void(0)" class="mt-1" ng-click="d.addItem()">
                                        <i class="fa fa-plus"></i> Thêm đầu mục
                                    </a>
                                </td>
                                <td class="text-center v-align-middle">
                                    <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="form.removeDetail($index)">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr ng-if="!form.details.length">
                                <td colspan="4">Chưa có dữ liệu</td>
                            </tr>
                        </tbody>
                    </table>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors['details'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
