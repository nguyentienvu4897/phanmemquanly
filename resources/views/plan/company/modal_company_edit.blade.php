<div class="modal fade" id="modal-detail" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" style="min-width: 100%; min-height: 400px;">
            <div class="modal-content">
                <div class="modal-header d-flex">
                    <h4 class="semi-bold">
                        Chi tiết theo khách hàng: <% detail.customer_name %> - <% detail.department_name %>
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="card-block">
                        <div class="table-responsive basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2" class="td-width-350">Nhân viên <span class="text-danger">(*)</span></th>
                                    <th class="space-normal"rowspan="2">DS tiêu chuẩn quyết toán</th>
                                    <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                    <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                                    <th class="space-normal" colspan="3">Tổng cộng</th>
                                </tr>
                                <tr>
                                    <th class="space-normal">SL</th>
                                    <th class="space-normal">DS tiêu chuẩn</th>
                                    <th class="space-normal">SL</th>
                                    <th class="space-normal">DS tiêu chuẩn</th>
                                    <th class="space-normal">SL</th>
                                    <th class="space-normal">DS tiêu chuẩn</th>
                                </tr>
                                <tr>
                                    <th colspan="2">Tổng trước sửa</th>
                                    <th class="text-right"><% detail.b_settlement_standard_value | my_number %></th>
                                    <th class="text-right"><% detail.b_order_quantity | my_number %></th>
                                    <th class="text-right"><% detail.b_standard_sale | my_number %></th>
                                    <th class="text-right"><% detail.b_service_quantity | my_number %></th>
                                    <th class="text-right"><% detail.b_service_standard_sale | my_number %></th>
                                    <th class="text-right"><% detail.b_total_quantity | my_number %></th>
                                    <th class="text-right"><% detail.b_total_standard_sale | my_number %></th>
                                </tr>
                                <tr>
                                    <th colspan="2">Tổng sau sửa</th>
                                    <th class="text-right"><% detail.sum_settlement_standard_value | my_number %></th>
                                    <th class="text-right"><% detail.sum_order_quantity | my_number %></th>
                                    <th class="text-right"><% detail.sum_standard_sale | my_number %></th>
                                    <th class="text-right"><% detail.sum_service_quantity | my_number %></th>
                                    <th class="text-right"><% detail.sum_service_standard_sale | my_number %></th>
                                    <th class="text-right"><% detail.sum_quantity_total | my_number %></th>
                                    <th class="text-right"><% detail.sum_standard_value | my_number %></th>
                                </tr>
                                </thead>
                                <tbody>

                                <tr ng-if="!loading.detail && detail.employees && detail.employees.length" ng-repeat="(ek, e) in detail.employees track by $index">
                                    <td class="text-left v-align-middle head-col-1"><% $index + 1 %></td>
                                    <td class="text-center v-align-middle"><% e.fullname %></td>
                                    <td class="v-align-middle">
                                        <input class="form-control" type="text" allow-decimal="false" maxlength="15" ng-model="e.settlement_standard_value" ng-class="{'is-invalid': errors && errors['employees.' + ek + '.settlement_standard_value'][0]}" ng-disabled="isShow == 'show'">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['employees.' + ek + '.settlement_standard_value'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" type="text" allow-decimal="false" maxlength="15" ng-model="e.order_quantity" ng-class="{'is-invalid': errors && errors['employees.' + ek + '.order_quantity'][0]}" ng-disabled="isShow == 'show'">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['employees.' + ek + '.order_quantity'][0] %></strong>
                                            </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" type="text" allow-decimal="false" maxlength="15" ng-model="e.standard_sale" ng-class="{'is-invalid': errors && errors['employees.' + ek + '.standard_sale'][0]}" ng-disabled="isShow == 'show'">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['employees.' + ek + '.standard_sale'][0] %></strong>
                                            </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" type="text" allow-decimal="false" maxlength="15" ng-model="e.service_quantity" ng-class="{'is-invalid': errors && errors['employees.' + ek + '.service_quantity'][0]}" ng-disabled="isShow == 'show'">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['employees.' + ek + '.service_quantity'][0] %></strong>
                                            </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" type="text" allow-decimal="false" maxlength="15" ng-model="e.service_standard_sale" ng-class="{'is-invalid': errors && errors['employees.' + ek + '.service_standard_sale'][0]}" ng-disabled="isShow == 'show'">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['employees.' + ek + '.service_standard_sale'][0] %></strong>
                                            </span>
                                    </td>
                                    <td class="v-align-middle text-right"><% e.cal_total_quantity | my_number %></td>
                                    <td class="v-align-middle text-right"><% e.cal_total_standard_value | my_number %></td>
                                </tr>
                                <tr ng-if="loading.detail">
                                    <td colspan="8"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.detail && (!detail.employees || !detail.employees.length)">
                                    <td colspan="8">Chưa có dữ liệu</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['employees']">
                            <strong><% errors['employees'][0] %></strong>
                    </span>
                    <p>&nbsp;</p>
                    <div class="text-right">
                        <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="save()">
                            <i ng-if="!loading.submit" class="fa fa-save"></i>
                            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                            Lưu
                        </button>
                        <button type="button" class="btn btn-danger btn-cons" data-dismiss="modal"><i class="fa fa-remove"></i> Hủy</button>
                    </div>
                </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </div>
        <!-- /.modal-dialog -->
    </div>