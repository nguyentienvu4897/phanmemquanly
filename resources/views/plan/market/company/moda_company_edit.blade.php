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
                    <table class="table table-condensed table-bordered table-head-border table-hover">
                        <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2" class="td-width-350">Nhân viên <span class="text-danger">(*)</span></th>
                            <th colspan="2" class="space-normal">Báo giá hàng hóa</th>
                            <th colspan="2" class="space-normal">Báo giá dịch vụ</th>
                            <th colspan="2" class="space-normal">Tổng cộng</th>
                        </tr>
                        <tr>
                            <th class="td-width-200">SL</th>
                            <th class="td-width-200">Giá Trị</th>
                            <th class="td-width-200">SL</th>
                            <th class="td-width-200">Giá Trị</th>
                            <th class="td-width-200">SL</th>
                            <th class="td-width-200">Giá Trị</th>
                        </tr>
                        <tr>
                            <th colspan="2">Tổng trước sửa</th>
                            <th class="text-right"><% detail.b_product_order_quantity | my_number %></th>
                            <th class="text-right"><% detail.b_product_order_quantity_value | my_number %></th>
                            <th class="text-right"><% detail.b_service_order_quantity | my_number %></th>
                            <th class="text-right"><% detail.b_service_order_quantity_value | my_number %></th>
                            <th class="text-right"><% detail.b_total_order_quantity | my_number %></th>
                            <th class="text-right"><% detail.b_total_order_quantity_value | my_number %></th>
                        </tr>
                        <tr>
                            <th colspan="2">Tổng sau sửa</th>
                            <th class="text-right"><% detail.sum_product_order_quantity | my_number %></th>
                            <th class="text-right"><% detail.sum_product_order_quantity_value | my_number %></th>
                            <th class="text-right"><% detail.sum_service_order_quantity | my_number %></th>
                            <th class="text-right"><% detail.sum_service_order_quantity_value | my_number %></th>
                            <th class="text-right"><% detail.sum_quantity_total | my_number %></th>
                            <th class="text-right"><% detail.sum_quantity_value_total | my_number %></th>
                        </tr>
                        </thead>
                        <tbody>

                        <tr ng-if="!loading.detail && detail.employees && detail.employees.length" ng-repeat="(ek, e) in detail.employees track by $index">
                            <td class="text-left v-align-middle head-col-1"><% $index + 1 %></td>
                            <td class="text-center v-align-middle"><% e.fullname %></td>
                            <td class="v-align-middle">
                                <input class="form-control" type="text" allow-decimal="false" maxlength="15" placeholder="SL báo giá hàng hóa" ng-model="e.product_order_quantity" ng-class="{'is-invalid': errors && errors['employees.' + ek + '.product_order_quantity'][0]}" ng-disabled="isShow == 'show'">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['employees.' + ek + '.product_order_quantity'][0] %></strong>
                                </span>
                            </td>
                            <td class="v-align-middle">
                                <input class="form-control" type="text" allow-decimal="false" maxlength="15" placeholder="GT báo giá hàng hóa" ng-model="e.product_order_quantity_value" ng-class="{'is-invalid': errors && errors['employees.' + ek + '.product_order_quantity_value'][0]}" ng-disabled="isShow == 'show'">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['employees.' + ek + '.product_order_quantity_value'][0] %></strong>
                                    </span>
                            </td>
                            <td class="v-align-middle">
                                <input class="form-control" type="text" allow-decimal="false" maxlength="15" placeholder="SL báo giá dịch vụ" ng-model="e.service_order_quantity" ng-class="{'is-invalid': errors && errors['employees.' + ek + '.service_order_quantity'][0]}" ng-disabled="isShow == 'show'">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['employees.' + ek + '.service_order_quantity'][0] %></strong>
                                    </span>
                            </td>
                            <td class="v-align-middle">
                                <input class="form-control" type="text" allow-decimal="false" maxlength="15" placeholder="GT báo giá dịch vụ" ng-model="e.service_order_quantity_value" ng-class="{'is-invalid': errors && errors['employees.' + ek + '.service_order_quantity_value'][0]}" ng-disabled="isShow == 'show'">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['employees.' + ek + '.service_order_quantity_value'][0] %></strong>
                                    </span>
                            </td>
                            <td class="v-align-middle text-right"><% e.quantity_total | my_number %></td>
                            <td class="v-align-middle text-right"><% e.quantity_value_total | my_number %></td>
                        </tr>
                        <tr ng-if="loading.detail">
                            <td colspan="8"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                        </tr>
                        <tr ng-if="!loading.detail && (!detail.employees || !detail.employees.length)">
                            <td colspan="8">Chưa có dữ liệu</td>
                        </tr>
                        </tbody>
                    </table>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['employees']">
                            <strong><% errors['employees'][0] %></strong>
                    </span>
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