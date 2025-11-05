<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Thông tin</div>
            <div class="card-body">
                <div class="form-group">
                    <label>Tên <span class="text-danger">(*)</span></label>
                    <input class="form-control" ng-model="tutorial.name">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                        <strong><% errors.name[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label>Mô tả</label>
                    <textarea class="form-control" ng-model="tutorial.description" ck-editor></textarea>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.description">
                        <strong><% errors.description[0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Video</div>
            <div class="card-body">
                <div class="form-group">
                    <label>Url <span class="text-danger">(*)</span></label>
                    <input class="form-control" ng-model="tutorial.video">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.video">
                        <strong><% errors.video[0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
