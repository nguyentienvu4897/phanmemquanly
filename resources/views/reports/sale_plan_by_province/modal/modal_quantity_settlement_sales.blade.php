<div class="modal fade" id="modal-settlement" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="min-width: 80%; min-height: 400px;">
        <div class="modal-content">
            <div class="modal-header d-flex">
                <h4 class="semi-bold">
                    Danh sách hợp đồng quyết toán
                </h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="card-block">
                    <div class="text-right">
                        <a href="{{route('report.salePlanAreaByTimePrintDetail', 'plan-area-by-time')}}" data-type="settlement" class="btn btn-primary text-light print-button-detail" ng-disabled="loading.detail || !(details && details.length)">
                            <i ng-if="!loading.detail" class="fa fa-print"></i>
                            <i ng-if="loading.detail" class="fa fa-spinner fa-spin"></i>
                            In
                        </a>
                        <a href="{{route('report.salePlanAreaByTimeExportDetail', 'plan-area-by-time')}}" data-type="settlement" class="btn btn-primary text-light export-button-detail" ng-disabled="loading.detail || !(details && details.length)">
                            <i ng-if="!loading.detail" class="fa fa-file-excel-o"></i>
                            <i ng-if="loading.detail" class="fa fa-spinner fa-spin"></i>
                            Xuất excel
                        </a>
                    </div>
                </div>
                <div class="card-block">
                    <table class="table table-condensed table-bordered table-head-border table-hover">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Số quyết toán</th>
                                <th>Số HĐ</th>
                                <th>Khách hàng</th>
                                <th>DS tiêu chuẩn</th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr ng-if="!loading.detail && details && details.length"
                                ng-repeat="detail in details track by $index">
                                <td class="text-left v-align-middle head-col-1">
                                    <% (current.detail.page - 1) * 20 + $index + 1 %></td>
                                <td class="text-left v-align-middle">
                                    <div ng-bind-html="trustAsHtml(detail.sc_code_link)"></div>
                                </td>
                                <td class="text-left v-align-middle"><% detail.contract_code %></td>
                                <td class="text-left v-align-middle"><% detail.customer_name %></td>
                                <td class="text-right v-align-middle"><% detail.commission_sale | my_number %></td>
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
                        <ul uib-pagination ng-change="pageChangedSettlement()" total-items="total_items_detail"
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
