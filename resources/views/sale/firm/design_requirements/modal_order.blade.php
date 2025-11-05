<div class="modal fade modal-order" id="modal-detail" role="dialog" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-lg" style="min-width: 50%; min-height: 400px;">
            <div class="modal-content">
                <div class="modal-header d-flex">
                    <h4 class="semi-bold">
                        Chi tiết sản phầm răng số:  <% detail.number %>
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label"><% detail.name %> - răng số <% detail.number %></label>
                                    <div class="form-radio mt-2">
                                        <div class="radio radio-inline radio-inverse">
                                            <label>
                                                <input type="radio" ng-model="detail.jaw" value="1" >
                                                <i class="helper"></i>Cả hàm
                                            </label>
                                        </div>
                                        <div class="radio radio-inline radio-inverse">
                                            <label>
                                                <input type="radio" ng-model="detail.jaw" value="0">
                                                <i class="helper"></i>AD răng cung <% detail.number %>
                                            </label>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Sản phẩm</label>
                                    <select class="form-control select2-in-modal patient-product-id" ng-model="detail.product_id">
                                        <option value="">Chọn sản phẩm</option>
                                        <option value="<% p.product_id %>" ng-repeat="p in detail.products" ng-selected="detail.product_id == p.product_id">
                                            <% p.product_name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% error_modal['product_id'] %></strong>
                                    </span>
                                </div>
                            </div>

                        </div>
                    <p>&nbsp;</p>
                    <div class="text-right">
                        <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="save(detail)">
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