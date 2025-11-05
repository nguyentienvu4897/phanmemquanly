<style>
    .employee-area {
        border: 1px dashed green !important;
        border-radius: 4px;
    }

    .employee-item {
        background-color: #2ecc71 !important;
        color: white;
        border-radius: 4px;
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Chọn nhân viên</label>
                            <div class="input-group mb-0">
                                <select name="buyer_id" class="select2 form-control" ng-model="form.employee_id"
                                        ng-change="changeEmployee()">
                                    <option value="">Chọn nhân viên</option>
                                    @foreach(\App\Employee::getAll() as $e)
                                        <option value="{{ $e->id }}"
                                                ng-selected="form.employee_id == {{ $e->id }}">{{ $e->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['employee_id']">
                                <strong><% errors['employee_id'][0] %></strong>
                                </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Phòng ban NVKD</label>
                            <input class="form-control" type="text" ng-model="form.department_name" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Người yêu cầu</label>
                            <input class="form-control" ng-model="form.employee_request" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Thời hạn hoàn thành</label>
                            <div class="input-group mb-0">
                                <input class="form-control date" type="text" ng-model="form.deadline">
                                <span class="input-group-btn">
                                            <button class="btn btn-default" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['deadline']">
                                <strong><% errors['deadline'][0] %></strong>
                                </span>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Việc cần giải quyết</label>
                            <span class="text-danger">(*)</span>
                            <textarea class="text-editor form-control" rows="10" ng-model="form.job"></textarea>
                        </div>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['job']">
                                <strong><% errors['job'][0] %></strong>
                        </span>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>File đính kèm: </label>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments"
                                     title="<% d.name ? d.name : 'Chọn file' %>"
                                     ng-class="{'error': errors && errors['attachments.' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i
                                            class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                           for="document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                           for="document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                           for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file"
                                           id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item">
                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                       ng-click="addFile()"></a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="row">

                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="text-right">
            @if(@$billAssign && $billAssign->canClose())
                <button type="button" class="btn btn-danger btn-cons" ng-click="submit(4)" ng-disabled="loading" >
                    <i ng-if="!loading" class="fa fa-remove"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Đóng
                </button>
            @elseif(@$billAssign && $billAssign->canEdit())
                <button type="button" class="btn btn-primary btn-cons" ng-click="submit(1)" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Lưu
                </button>
                <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Lưu & Gửi
                </button>
            @elseif(@$billAssign && $billAssign->status == 4)
                <button type="button" class="btn btn-danger btn-cons" disabled >
                    <i  class="fa fa-remove"></i>
                    Đã đóng
                </button>
            @else
                <button type="button" class="btn btn-primary btn-cons" ng-click="submit(1)" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Lưu
                </button>
                <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Lưu & Gửi
                </button>
            @endif

                <a href="{{ route('bill-assigns.index') }}?type=all" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Hủy
                </a>

        </div>
    </div>
</div>
<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>
