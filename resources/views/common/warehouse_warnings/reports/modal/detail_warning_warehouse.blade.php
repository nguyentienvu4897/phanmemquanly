<div class="modal fade" id="modal-warning-warehouse" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="min-width: 80%; min-height: 400px;">
        <div class="modal-content">
            <div class="modal-header d-flex">
                <h4 class="semi-bold">
                    Chi tiết
                </h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="card-block">
                    <table class="table table-condensed table-bordered table-head-border table-hover">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>PO</th>
                                <th>Phiếu yêu cầu</th>
                                <th>SL đặt</th>
                                <th>Người yêu cầu</th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr ng-if="!loading.detail && details && details.length"
                                ng-repeat-start="detail in details track by $index">
                                <td class="text-left v-align-middle" rowspan="<% detail.rq.length + 1 %>">
                                    <% (current.detail.page - 1) * 20 + $index + 1 %></td>
                                <td ng-if="detail.rq.length" class="text-left v-align-middle" rowspan="<% detail.rq.length + 1 %>">
                                        <a ng-if="detail.type == 'nk'" target="_blank" href="/admin/orders/order_summary2/<% detail.id %>/show">
                                            <% detail.code %>
                                        </a>
                                        <a ng-if="detail.type == 'tn'" target="_blank" href="/admin/orders/inland_order_summary_new/<% detail.id %>/show">
                                            <% detail.code %>
                                        </a>
                                </td>
                                <td ng-if="detail.rq.length" colspan="3" class="p-0"></td>

                                <td ng-if="!detail.rq.length" class="text-left v-align-middle">
                                        <a ng-if="detail.type == 'nk'" target="_blank" href="/admin/orders/order_summary2/<% detail.id %>/show">
                                            <% detail.code %>
                                        </a>
                                        <a ng-if="detail.type == 'tn'" target="_blank" href="/admin/orders/inland_order_summary_new/<% detail.id %>/show">
                                            <% detail.code %>
                                        </a>
                                </td>
                                <td ng-if="!detail.rq.length" class="text-center v-align-middle">
                                </td>
                                <td  ng-if="!detail.rq.length" class="text-center v-align-middle"><% detail.stock_qty | numberOrHyphenNotCommas %></td>
                                <td ng-if="!detail.rq.length" class="text-center v-align-middle"><% detail.name %></td>

                                <tr ng-repeat="d in detail.rq" ng-if="detail.rq.length">
                                    <td class="text-center v-align-middle">
                                        <a target="_blank" href="/admin/orders/root_order_request/<% d.id %>/show">
                                            <% d.code %>
                                        </a>
                                    </td>
                                    <td class="text-center v-align-middle"><% d.stock_qty | numberOrHyphenNotCommas %></td>
                                    <td class="text-center v-align-middle"><% d.name %></td>
                                </tr>
                            </tr>
                            <tr ng-repeat-end></tr>
                            <tr ng-if="loading.detail">
                                <td colspan="5"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                            </tr>
                            <tr ng-if="!loading.detail && (!details || !details.length)">
                                <td colspan="5">Chưa có dữ liệu</td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="text-right">
                        <ul uib-pagination ng-change="pageChangeWarningWarehouse()" total-items="total_items_detail"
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
