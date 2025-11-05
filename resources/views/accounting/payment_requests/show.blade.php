<table class="table table-bordered table-fixed">
    <tr class="">
        <td>
            <div class="">
                <b>Số phiếu: </b> <% request.code %>
            </div>
        </td>
        <td>
            <div class="">
                <b>Khách hàng: </b> <% request.customer.fullname %>
            </div>
        </td>
        <td>
            <div class="">
                <b>Hợp đồng: </b> <% request.contract.code %>
            </div>
        </td>
    </tr>
    <tr class="">
        <td>
            <div class="">
                <b>Lần thanh toán: </b> Lần <% request.payment_index %>
            </div>
        </td>
        <td>
            <div class="">
                <b>Thời hạn: </b> <% request.payment.deadline | date:'dd/MM/yyyy' %>
            </div>
        </td>
        <td>
            <div class="">
                <b>Số tiền: </b> <% request.payment.amount | number %>
            </div>
        </td>
    </tr>
    <tr class="">
        <td>
            <div class="">
                <b>Người tạo: </b> <% request.employee_create.info.fullname %>
            </div>
        </td>
        <td>
            <div class="">
                <b>Ngày tạo: </b> <% request.created_at | date:'dd/MM/yyyy' %>
            </div>
        </td>
        <td>
            <div class="">
                <b>Cần thanh toán: </b> <% request.amount %>
            </div>
        </td>
    </tr>
    <tr>
        <td style="margin: 0 15px; border: 0">
            <b>Ghi chú: </b> <% request.note %>
        </td>
    </tr>
</table>
