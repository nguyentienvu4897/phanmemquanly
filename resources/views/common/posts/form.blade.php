<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header">
                <h4 style="float: left">Thông tin chung</h4>
                <div class="form-check" style="float: right">
                    <input style="margin-left: 0" class="form-check-input" type="checkbox" value="" id="price_change_notify" ng-model="form.price_change_notify" ng-true-value="1" ng-false-value="0">
                    <label class="form-check-label" for="price_change_notify">
                        Thông báo thay đổi giá bán
                    </label>
                </div>
                <div class="form-check" style="float: right; margin-right:10px">
                    <input style="margin-left: 0" class="form-check-input" type="checkbox" value="" id="notify" ng-model="form.notify" ng-true-value="1" ng-false-value="0">
                    <label class="form-check-label" for="notify">
                        Thông báo cập nhật phần mềm
                    </label>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Tiêu đề bài viết</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" type="text" ng-model="form.title">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.title[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Nội dung bài viết</label>
                            <span class="text-danger">(*)</span>
                            <textarea id="my-textarea" class="form-control" ck-editor rows="10" ng-model="form.body"></textarea>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.body[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h4>Ảnh đại diện</h4>
            </div>
            <div class="card-body">
                <div class="image-chooser" title="Chọn ảnh">
                    <label for="img-chooser">
                        <img ng-src="<% form.image %>">
                        <input class="d-none" type="file" accept=".jpg,.png,.jpeg" id="img-chooser">
                    </label>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['image'][0] %></strong>
                </span>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>File đính kèm</h4>
            </div>
            <div class="card-body">
                <input class="form-control" type="file" accept=".jpg,.png,.jpeg,.pdf,.zip,.rar" id="attach">
                <div class="document-item" ng-if="form.attach">
                    <a href="<% form.attach %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                    <a href="<% form.attach %>" target="_blank" class="mt-1">File</a>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['attach'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>