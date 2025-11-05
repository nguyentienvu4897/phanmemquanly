<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Tên điều khoản thanh toán</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" type="text" ng-model="form.title">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.title[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Thời gian thanh toán</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.payment_method_id">
                                <option value="">chọn thời gian thanh toán</option>
                                <option ng-repeat="p in form.payment_methods" ng-value="p.id" ng-selected="p.id == form.payment_method_id">
                                    <% p.name %>
                                </option>
                            </select>

                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.payment_method_id[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Nội dung điều khoản</label>
                            <span class="text-danger">(*)</span>
                            <textarea id="my-textarea" class="form-control" ck-editor rows="10" ng-model="form.content"></textarea>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.content[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
