<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Tên hạng mục</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" ng-model="form.name">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.name[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Kí hiệu</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" ng-model="form.key_name">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.key_name[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Mô tả</label>
                                <textarea class="form-control" rows="4" ng-model="form.description"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
