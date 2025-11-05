<style>
    .quotation-area {
        border: 1px dashed green !important;
        border-radius: 4px;
    }

    .quotation-item {
        background-color: #2ecc71 !important;
        color: white;
        border-radius: 4px;
    }

    .nav-quotation.nav-tabs .nav-link.active {
        background: #fff;
        color: #007bff;
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-block" ng-if="type == 1">
                @include('warehouse.other_delivery_trip_accounting.approve.company')
            </div>
            <div class="card-block" ng-if="type == 2">
                @include('warehouse.other_delivery_trip_accounting.approve.other')
            </div>
            <div class="card-block" ng-if="type == 3">
                @include('warehouse.other_delivery_trip_accounting.approve.shipping')
            </div>
        </div>
    </div>

</div>
<hr>
