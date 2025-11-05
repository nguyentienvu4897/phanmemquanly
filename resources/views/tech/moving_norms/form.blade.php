<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4>Không theo tuyến đường</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Công ty</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.company_id" ng-disabled="form.id">
                                <option value="">Chọn công ty</option>
                                <option ng-repeat="c in form.companies" value="<% c.id %>" ng-selected="c.id == form.company_id">
                                    <% c.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['company_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Hệ số tính công đi lại</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form._coefficient" type="number">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['coefficient'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Lương công tác ngoại thành</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.suburban_salary">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['suburban_salary'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Hỗ trợ sinh hoạt, đi lại nội bộ</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.move_support">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['move_support'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Hỗ trợ công tác nhân viên không khoán</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.non_contracting_price">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['non_contracting_price'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Hỗ trợ xăng xe (theo km)</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.fuel_support">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['fuel_support'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Hỗ trợ đi chiều thứ 7</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.t7_support">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['t7_support'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Hỗ trợ đi chủ nhật</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.cn_support">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['cn_support'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <hr>
                <b class="form-label mb-2">Hỗ trợ nhà nghỉ:</b>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Có vé (1 người)</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.hotel_support_ticket_1">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['hotel_support_ticket_1'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Không vé (1 người)</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.hotel_support_no_ticket_1">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['hotel_support_no_ticket_1'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Có vé (từ 2 người)</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.hotel_support_ticket_2">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['hotel_support_ticket_2'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Không vé (từ 2 người)</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.hotel_support_no_ticket_2">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['hotel_support_no_ticket_2'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Theo tuyến đường</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive mb-2">
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                            <tr>
                                <th rowspan="2" style="min-width: 200px">Tuyến đường</th>
                                <th rowspan="2">Số km</th>
                                <th colspan="4">Chi tiết</th>
                                <th rowspan="2" class="v-align-middle">
                                    <button class="btn btn-link text-success" ng-click="form.addRoad()">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </th>
                            </tr>
                            <tr>
                                <th>Phương tiện <span class="text-danger">(*)</span></th>
                                <th>Giờ định mức <span class="text-danger">(*)</span></th>
                                <th>Giá vé định mức</th>
                                <th>-</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-if="loading.search">
                                <td colspan="7"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                            </tr>
                            <tr ng-if="!loading.search && form.roads && !form.roads.length">
                                <td colspan="7">Chưa có dữ liệu</td>
                            </tr>
                            <tr ng-if="!loading.search && form.roads && form.roads.length" ng-repeat-start="r in form.roads">
                                <td rowspan="<% r.rowspan %>">
                                    <select class="form-control select2-dynamic" ng-model="r.road_id">
                                        <option value="">Chọn tuyến đường</option>
                                        <option ng-repeat="road in r.available_roads" value="<% road.id %>" ng-selected="road.id == r.road_id">
                                            <% road.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['roads.' + $index + '.road_id'][0] %></strong>
                                    </span>
                                </td>
                                <td class="cost-cell" rowspan="<% r.rowspan %>">
                                    <input type="number" ng-model="r._km" class="form-control">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['roads.' + $index + '.km'][0] %></strong>
                                    </span>
                                </td>
                                <td colspan="4" class="p-0 border-none"></td>
                                <td rowspan="<% r.rowspan %>" class="text-center v-align-middle">
                                    <button class="btn btn-link text-danger" ng-click="form.removeRoad($index)">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr ng-repeat="t in r.transport_types" ng-if="!loading.search">
                                <td>
                                    <select class="form-control select2-dynamic" ng-model="t.transport_type_id">
                                        <option value="">Chọn phương tiện</option>
                                        <option ng-repeat="type in t.available_types" value="<% type.id %>" ng-selected="type.id == t.transport_type_id">
                                            <% type.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['roads.' + $parent.$index + '.transport_types.' + $index + '.transport_type_id'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input type="number" class="form-control" ng-model="t._hour">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['roads.' + $parent.$index + '.transport_types.' + $index + '.hour'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input type="text" class="form-control" ng-model="t.ticket_price">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['roads.' + $parent.$index + '.transport_types.' + $index + '.ticket_price'][0] %></strong>
                                    </span>
                                </td>
                                <td class="text-center v-align-middle">
                                    <button class="btn btn-link text-danger" ng-click="r.removeType($index)">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr ng-if="!loading.search">
                                <td colspan="4">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['roads.' + $index + '.transport_types'][0] %></strong>
                                    </span>
                                    <a href="javascript:void(0)" ng-click="r.addType()">
                                        <i class="fa fa-plus"></i> Thêm kiểu phương tiện
                                    </a>
                                </td>
                            </tr>
                            <tr ng-repeat-end></tr>
                        </tbody>
                    </table>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors['roads'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <a href="{{ route('MovingNorm.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
