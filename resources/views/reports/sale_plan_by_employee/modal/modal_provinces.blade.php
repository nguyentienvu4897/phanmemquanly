<div class="modal fade" id="modal-provinces" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="min-width: 20%; min-height: 400px;">
        <div class="modal-content">
            <div class="modal-header d-flex">
                <h4 class="semi-bold">
                    Chi tiết thị trường
                </h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="card-block">
                    <table class="table table-condensed table-bordered table-head-border table-hover">
                        <thead>
                            <tr>
                                <th class="td-width-50">STT</th>
                                <th class="td-width-100">Tỉnh/Thành phố</th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr ng-if="!loading.detail && details && details.length"
                                ng-repeat="detail in details track by $index">
                                <td class="text-left v-align-middle head-col-1">
                                    <% (current.detail.page - 1) * 20 + $index + 1 %></td>
                                <td class="text-left v-align-middle"><% detail.name %></td>
                            </tr>
                            <tr ng-if="loading.detail">
                                <td colspan="8"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                            </tr>
                            <tr ng-if="!loading.detail && (!details || !details.length)">
                                <td colspan="8">Chưa có dữ liệu</td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="text-right">
                        <ul uib-pagination ng-change="pageChangedProvince()" total-items="total_items_detail"
                            ng-model="current.detail.page" max-size="10" class="pagination-sm"
                            boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›"
                            first-text="«" last-text="»">
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </div>
    <!-- /.modal-dialog -->
</div>
