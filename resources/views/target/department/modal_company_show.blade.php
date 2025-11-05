<div class="modal fade modal-company" id="modal-detail-show" role="dialog" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-lg" style="min-width: 50%; min-height: 400px;">
            <div class="modal-content">
                <div class="modal-header d-flex">
                    <h4 class="semi-bold">
                        Chi tiết khách hàng hãng tại: <% detail.e.parent.province_name %>
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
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
                                    <tr>
                                        <th colspan="2">Tổng cộng</th>
                                        <th class="v-align-middle text-right"><% detail.corporate_product_quantity_value | my_number %></th>
                                        <th class="v-align-middle text-right"><% detail.corporate_service_quantity_value | my_number %></th>
                                    </tr>
                                </thead>
                                <tbody>

                                <tr  ng-repeat="(ek, e) in detail.total_number track by $index">
                                    <td class="text-left v-align-middle head-col-1"><% $index + 1 %></td>
                                    <td class="v-align-middle">
                                        <div class="input-group mb-0">
                                            <input type="text" class="form-control" placeholder="Khách hàng" value="<% e.customer_code ? e.customer_code + ' - ' + e.customer_name : e.customer_name %>" disabled>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                                <strong><% error_modal['total_number'][ek]['customer_code'] %></strong>
                                            </span>
                                    </td>
                                    <td class="v-align-middle text-right">
                                        <% e.corporate_product_quantity_value %>
                                    </td>
                                    <td class="v-align-middle text-right">
                                        <% e.corporate_service_quantity_value %>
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
                        <button type="button" class="btn btn-success btn-cons" data-dismiss="modal">
                            <i class="fa fa-remove"></i> Hủy
                        </button>
                    </div>
                </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </div>
        <!-- /.modal-dialog -->
    </div>