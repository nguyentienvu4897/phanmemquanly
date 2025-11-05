<style>
    #search-customer-table_wrapper .row:first-child {
        display: none;
    }
    #search-customer-table tbody tr {
        cursor: pointer;
    }
    #search-customer-table-personal_wrapper .row:first-child {
        display: none;
    }
    #search-customer-table-personal tbody tr {
        cursor: pointer;
    }
</style>
<div class="modal fade" id="searchCustomer" tabindex="-1" role="dialog" aria-labelledby="searchCustomerLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content modal-content-large">
            <div class="modal-header">

                <h4 id="myModalLabel" class="semi-bold">Tìm kiếm khách hàng</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <div class="row mb-2">
                    <div class="col-md-3">
                        <input class="form-control" placeholder="Mã KH" type="text"
                            ng-model="searchCustomer.code" ng-keyup="$event.keyCode === 13 && submitSearchCustomer()">
                    </div>
                    <div class="col-md-3">
                        <input class="form-control" placeholder="Tên KH" type="text"
                            ng-model="searchCustomer.name" ng-keyup="$event.keyCode === 13 && submitSearchCustomer()">
                    </div>
                    <div class="col-md-3">
                        <input class="form-control" placeholder="Mã số thuế" type="text"
                            ng-model="searchCustomer.tax_code" ng-keyup="$event.keyCode === 13 && submitSearchCustomer()">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-info h-100" ng-click="submitSearchCustomer()">
                            <i class="fa fa-search"></i>
                        </button>
                        <button type="button" class="btn btn-success h-100" ng-click="resetSearchCustomer()">
                            <i class="fa fa-refresh"></i>
                        </button>
                    </div>
                </div>
                <table class="table table-bordered no-more-tables table-head-border hover" id="search-customer-table">
                    <thead>
                        <tr>
                            <th class="text-center v-align-middle">STT</th>
                            <th class="text-center v-align-middle">Mã khách hàng</th>
                            <th class="text-center v-align-middle">Tên khách hàng</th>
                            <th class="text-center v-align-middle">Mã số thuế</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
