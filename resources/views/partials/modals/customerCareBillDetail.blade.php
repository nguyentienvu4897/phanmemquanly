<style>
    #search-employee-table_wrapper .row:first-child {
        display: none;
    }
    #search-employee-table tbody tr {
        cursor: pointer;
    }
</style>
<div class="modal fade" id="customerCareBillDetail" tabindex="-1" role="dialog" aria-labelledby=""
     aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 id="searchEmployeeLabel" class="semi-bold">Chi tiết cuộc gọi <% customer.code %> - <% customer.fullname %> </h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row mb-2">
                </div>
                <table class="table table-bordered no-more-tables table-head-border" id="customer-bill-table">
                    <thead>
                    <tr>
                        <th>Lần gọi</th>
                        <th>Ngày gọi</th>
                        <th>Loại chăm sóc</th>
                        <th>Phản hồi KH</th>
                        <th>Ý kiến KH</th>
                        <th>KH đánh giá</th>
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>
