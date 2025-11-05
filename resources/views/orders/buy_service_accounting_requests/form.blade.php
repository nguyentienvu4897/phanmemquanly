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
            <div class="card-block">
                <div class="row" ng-if="form.type != 1">
                    @include('orders.buy_service_accounting_requests._form_infor_service')
                </div>
                <div class="row" ng-if="form.type == 1">
                    @include('orders.buy_service_accounting_requests._form_infor_insurance')
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">

            <div class="card-block" ng-if="form.type != 1">
                @include('orders.buy_service_accounting_requests._form_detail_service')
            </div>
            <div class="card-block" ng-if="form.type == 1">
                @include('orders.buy_service_accounting_requests._form_detail_insurance')
            </div>
        </div>
    </div>

</div>

@if (isset($object) && $object->canAccounting())
<div class="card">
    <div class="card-header">
        <h4>Ghi chú duyệt</h4>
    </div>
    <div class="card-block">
        <div class="form-group custom-group">
            <textarea class="form-control" rows="3" ng-model="form.comment"></textarea>
            <span class="invalid-feedback d-block" role="alert">
                <strong><% errors['comment'][0] %></strong>
            </span>
        </div>
    </div>
</div>
@else
<div class="row" ng-if="show">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group custom-group">
                    <textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
                </div>
            </div>
        </div>
    </div>
</div>
@endIf



<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>


