<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Năm</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.year" ng-change="form.onChange()">
                                <option value="">Chọn năm</option>
                                <option ng-repeat="year in years" ng-value="year.id" ng-selected="year.id == form.year">
                                    <% year.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.year[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">Tình đến ngày</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group">
                                <div class="input-group mb-0">
                                    <input class="form-control" date-form type="text" ng-model="form.to_date" ng-change="form.onChange()">
                                    <span class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </span>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors.to_date[0] %></strong>
                        </span>
                        </div>

                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">Ngày hạch toán</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group">
                                <div class="input-group mb-0">
                                    <input class="form-control" date-form type="text" ng-model="form.date_accounting" disabled>
                                    <span class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </span>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors.date_accounting[0] %></strong>
                        </span>
                        </div>

                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">Phòng ban</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.department_id" ng-change="form.onChange()">
                                <option value="">Chọn phòng ban</option>
                                <option ng-repeat="d in departments" ng-value="d.id" ng-selected="d.id == form.department_id">
                                    <% d.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors.department_id[0] %></strong>
                        </span>
                        </div>

                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">Xuất hóa đơn</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control" ng-model="form.has_invoice" ng-change="form.onChange()">
                                <option value="">Xuất hóa đơn</option>
                                <option value="1" ng-selected="form.has_invoice === 1">Có</option>
                                <option value="0" ng-selected="form.has_invoice === 0">Không</option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.has_invoice[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Ghi chú</label>
                            <input class="form-control" ng-model="form.note">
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
                                        <th class="td-width-300">Mã vụ việc</th>
                                        <th>Tài khoản nợ</th>
                                        <th>Tài khoản có</th>
                                        <th>Số tiền</th>
                                        <th><span class="text-primary" style="cursor: pointer;" ng-click="form.addDetail()"><i class="fa fa-plus"></i></span></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-if="form.details.length > 0" ng-repeat="detail in form.details track by $index">
                                        <td class="text-left v-align-middle"><% $index + 1 %></td>
                                        <td class="v-align-middle td-width-300">
                                            <select class="form-control select2-dynamic" ng-model="detail.work_id" ng-change="detail.calculateDebtMoney()">
                                                <option value="">Chọn mã vụ việc</option>
                                                <option ng-repeat="t in works track by $index" ng-value="t.id" ng-selected="t.id == detail.work_id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.work_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle">3351</td>
                                        <td class="text-left v-align-middle">
                                            <% form.has_invoice == 1 ? 33481 : 33483 %>
                                        </td>
                                        <td class="text-right v-align-middle">
                                            <% detail.debt_money | number:0 %>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.' + $index + '.debt_money'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle" ng-if="$index != 0">
                                            <a href="javascript:void(0)" class="text-danger ml-1" ng-click="form.removeDetail($index)">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr ng-if="form.details.length == 0">
                                        <td>Không có dữ liệu</td>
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
