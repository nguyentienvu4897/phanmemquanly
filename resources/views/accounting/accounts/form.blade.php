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
        <div class="card" style="margin-bottom: 10px">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_at %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Số tài khoản</label>
                            <input type="text" class="form-control" ng-model="form.identify_number" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['identify_number']">
                                <strong><% errors['identify_number'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Tên tài khoản</label>
                            <input type="text" class="form-control" ng-model="form.name" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['name']">
                                <strong><% errors['name'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Loại tài khoản</label>
                            <select class="form-control" ng-model="form.type">
                                <option value="" ng-selected="!form.type">Chọn loại tài khoản</option>
                                <option ng-value="type.id" ng-repeat="type in type_accounts track by $index" ng-selected="type.id == form.type">
                                    <% type.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['type']">
                                <strong><% errors['type'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border-checkbox-section mt-1">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="is_account_follow_dept" ng-model="form.is_account_follow_dept" ng-disable="show">
                                <label class="border-checkbox-label m-0" for="is_account_follow_dept">Theo dõi công nợ</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Tài khoản mẹ</label>
                            <input class="form-control" ng-model="form.identify_number_parent" disabled />
                            {{-- <select class="form-control select2" ng-model="form.identify_number_parent">
                                <option ng-value="account.identify_number" ng-repeat="account in accounts track by $index" ng-selected="account.identify_number == form.identify_number_parent">
                                    <% account.name %>
                                </option>
                            </select> --}}
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['identify_number_parent']">
                                <strong><% errors['identify_number_parent'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Bậc tài khoản</label>
                            <select class="form-control" ng-model="form.level">
                                <option value="">Chọn bậc</option>
                                <option value="1" ng-selected="form.level == 1">1</option>
                                <option value="2" ng-selected="form.level == 2">2</option>
                                <option value="3" ng-selected="form.level == 3">3</option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['level']">
                                <strong><% errors['level'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note" ng-disabled="show">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>


