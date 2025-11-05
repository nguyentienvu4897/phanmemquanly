<div class="modal fade" id="modal-detail" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="min-width: 80%; min-height: 400px;">
        <div class="modal-content">
            <div class="modal-header d-flex">
                <h4 class="semi-bold">
                    Xem lịch sử phiếu
                </h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="card-block">
                    <table class="table table-condensed table-bordered table-head-border table-hover">
                        <thead>
                            <tr>
                                <th>Thời gian</th>
                                <th>Người thực hiện</th>
                                <th>Nội dung</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-if="!loading.detail && form.histories && form.histories.length"
                                ng-repeat="h in form.histories track by $index">
                                <td class="text-left v-align-middle">
                                    <% h.updated_at %>
                                </td>
                                <td class="text-left v-align-middle"><% h.fullname %></td>
                                <td class="text-left v-align-middle">
                                    <% h.action %>
                                    <div ng-if="h.action != 'Tạo phiếu'" ng-bind-html="trustAsHtml(h.link)"></div>
                                </td>
                            </tr>
                            <tr ng-if="loading.detail">
                                <td colspan="3"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                            </tr>
                            <tr ng-if="!loading.detail && (!form.histories || !form.histories.length)">
                                <td colspan="3">Chưa có dữ liệu</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </div>
    <!-- /.modal-dialog -->
</div>
