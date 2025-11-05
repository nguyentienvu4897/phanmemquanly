<style>

    .icon-remove-column {
        position: absolute;
        top: -3px;
        right: 2px;
        cursor: pointer;
    }

    .form-tag .tags {
        border-radius: 5px;
    }

    .form-tag .tags .tag-list li {
        /* background-color: #e4e4e4;
        background: none; */
        background: -webkit-linear-gradient(top, #e4e4e4 0, #e4e4e4 47%, #e4e4e4 100%)
    }
</style>

@include('partials.modals.searchCustomer')
@include('partials.modals.deliveryPlace')

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Số hợp đồng</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.code">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.code[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Ngày ký</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group">
                                <div class="input-group mb-0">
                                    <input class="form-control" date-form type="text" ng-model="form.sign_date">
                                    <span class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </span>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.sign_date[0] %></strong>
                            </span>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin NCC</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Nhà cung cấp <span class="text-danger">(*)</span></label>
                            <select class="form-control select2-supplier-all" ng-model="form.supplier_id">
                                <option value="">Chọn nhà cung cấp</option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"  ng-if="errors['supplier_id']">
                                <strong><% errors['supplier_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Địa chỉ</label>
                            <input class="form-control" type="text"
                                   ng-value="form.address" disabled>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="hasErr && errors['address']">
                                <strong><% errors['address'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Số điện thoại</label>
                            <input class="form-control telephone-input" type="text"
                                   ng-value="form.phone" disabled>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="hasErr && errors['phone']">
                                <strong><% errors['phone'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
