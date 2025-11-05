<style>
    #list-contract-unfinished_length, #list-contract-unfinished_filter {
        display: none!important;
    }

</style>
<div class="modal fade" id="contractUnfinished" tabindex="-1" role="dialog" aria-labelledby="searchProductLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content modal-content-large">
            <div class="modal-header">
                <h4 id="searchProductLabel" class="semi-bold">Danh sách hợp đồng chưa hoàn thành</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">

                <div class="d-flex">
                    <div class="w-90">
                        <div class="w-100 d-flex">
                            <div class="w-40 p-1">
                                <input class="form-control" placeholder="Số hợp đồng" type="text"
                                       ng-model="search.contract_code">
                            </div>
                        </div>
                    </div>
                    <div class="w-10">
                        <div class="w-100 h-100 p-1">
                            <button class="btn btn-info h-100 w-100" ng-click="searchContractUnfinished({{$contract->customer->id}}, {{$contractType}})"><i class="fa fa-search" aria-hidden="true"></i> Tìm kiếm</button>
                        </div>
                    </div>
                    <div class="w-10">
                        <div class="w-100 h-100 p-1">
                            <button class="btn btn-success h-100 w-100" ng-click="resetSearchContractUnfinished({{$contract->customer->id}}, {{$contractType}})"><i class="fa fa-list" aria-hidden="true"></i> Tất cả</button>
                        </div>
                    </div>
                </div>
                <table class="table table-bordered no-more-tables table-head-border" id="list-contract-unfinished">
                </table>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>
