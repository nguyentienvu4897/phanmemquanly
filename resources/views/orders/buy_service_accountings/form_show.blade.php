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
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#chung"
                        role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('chung')}">
                        <i class="fa fa-exclamation-circle" ng-if="tabHasError('chung')" title="Vui lòng kiểm tra lại mục này"></i> Thông tin chung <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item" ng-if="form.type != 1 && show">
                        <a class="nav-link" data-toggle="tab" href="#hach_toan" role="tab" aria-expanded="false">
                            Hạch toán
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="chung">
                        <div class="row" ng-if="form.type != 1">
                            @include('orders.buy_service_accountings._form_infor_service')
                        </div>
                        <div class="row" ng-if="form.type == 1">
                            @include('orders.buy_service_accountings._form_infor_insurance_show')
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="hach_toan" ng-if="form.type != 1 && show">
                        @include('orders.buy_service_accountings._form_detail_service_show')
                    </div>
                </div>
            </div>
        </div>
        <div class="card" ng-if="form.type == 1">
            @include('orders.buy_service_accountings._form_detail_insurance_show')
        </div>
    </div>
</div>

<div class="row" ng-if="form.type != 1">
    @include('orders.buy_service_accountings._form_detail_service')
</div>



<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>


