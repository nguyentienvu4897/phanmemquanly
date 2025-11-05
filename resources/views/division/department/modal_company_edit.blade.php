<div class="modal fade modal-company" id="modal-detail" role="dialog" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-lg" style="min-width: 50%; min-height: 400px;">
            <div class="modal-content">
                <div class="modal-header d-flex">
                    <h4 class="semi-bold">
                        Chi tiết khách hàng hãng tại:  <% detail.pd.parent.name %>
                    </h4>
                    <button type="button" class="close" ng-click="cancel(detail)">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="card-block">
                        <div class="table-responsive basic-table">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="td-width-350">Khách hàng <span class="text-danger">(*)</span></th>
                                        <th class="space-normal">Doanh số hàng hóa</th>
                                        <th class="space-normal">Doanh số dịch vụ</th>
                                    </tr>
                                </thead>
                                <tbody>

                                <tr ng-repeat="(ek, e) in detail.pd.department_detail track by $index">
                                    <td class="text-left v-align-middle head-col-1"><% $index + 1 %></td>
                                    <td class="v-align-middle">
                                        <div class="input-group mb-0">
                                            <input ng-if="!e.changeInput" type="text" class="form-control" placeholder="Khách hàng" value="<% e.customer_code %> - <% e.customer_name %>" disabled>
                                            <input ng-if="e.changeInput" type="text" class="form-control" placeholder="Khách hàng mới" ng-model="e.customer_fullname" ng-blur="onInputBlurChange(detail.pd, e)">
                                            <span ng-if="!e.changeInput" class="input-group-btn">
                                                <button class="btn btn-default" type="button" ng-click="setCurrent(e);addCustomers()">
                                                    <i class="fa fa-search"></i>
                                                </button>
                                            </span>
                                            <button ng-if="ek != 0" ng-click="detail.pd.removeCustomer(ek)" class="btn btn-link text-danger" type="button" title="xóa dòng">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </div>
                                        <div class="d-flex justify-content-between mt-3">
                                            <div class="border-checkbox-section">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" id="change_input_<%ek%>" type="checkbox" ng-model="e.changeInput" ng-change="e.changeCustomer()">
                                                    <label class="border-checkbox-label color-black" for="change_input_<%ek%>">Khách hàng mới</label>
                                                </div>
                                            </div>
                                            <button class="btn btn-link" type="button" ng-click="detail.pd.addCustomer()" ng-if="((ek + 1) == detail.pd.department_detail.length)">
                                                <i class="fa fa-plus"></i> Thêm khách hàng
                                            </button>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                                <strong><% error_modal['total_number'][ek]['customer_name'] %></strong>
                                            </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" width="50px" type="text" allow-decimal="false" maxlength="15" ng-model="e.corporate_product_quantity_value" ng-class="{'is-invalid': errors && errors['total_number.' + ek + '.corporate_product_quantity_value'][0]}" ng-disabled="isShow == 'show'">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% error_modal['total_number'][ek]['corporate_product_quantity_value'] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" type="text" allow-decimal="false" maxlength="15" ng-model="e.corporate_service_quantity_value" ng-class="{'is-invalid': errors && errors['total_number.' + ek + '.corporate_service_quantity_value'][0]}" ng-disabled="isShow == 'show'">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="error_modal">
                                            <strong><% error_modal['total_number'][ek]['corporate_service_quantity_value'] %></strong>
                                        </span>
                                    </td>
                                </tr>
                                <tr ng-if="loading.detail">
                                    <td colspan="4"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.detail && (!detail.total_number || !detail.total_number.length)">
                                    <td colspan="4">Chưa có dữ liệu</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    <p>&nbsp;</p>
                    <div class="text-right">
                        <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="save(detail)">
                            <i ng-if="!loading.submit" class="fa fa-save"></i>
                            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                            Lưu tạm
                        </button>
                        <button type="button" class="btn btn-danger btn-cons" ng-click="cancel(detail)"><i class="fa fa-remove"></i> Hủy</button>
                    </div>
                </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </div>
        <!-- /.modal-dialog -->
    </div>