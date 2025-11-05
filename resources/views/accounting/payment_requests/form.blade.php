<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <b>Khách hàng: </b> <% form.customer.fullname %>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <b>Hợp đồng: </b> <% form.contract.code %>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <b>Lần thanh toán: </b> Lần <% form.payment_index %>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group">
            <b>Thời hạn: </b> <% form.payment.deadline | date:'dd/MM/yyyy' %>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <b>Số tiền: </b> <% form.payment.amount %>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <b>Đã thanh toán: </b> <% form.payment.payed %>
        </div>
    </div>
</div>
<hr>
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label class="form-label">Cần thanh toán</label>
            <span class="text-danger">(*)</span>
            <input class="form-control" ng-model="form.amount" type="text">
            <span class="invalid-feedback d-block" role="alert"
                ng-if="errors && errors['amount']">
                <strong><% errors['amount'][0] %></strong>
            </span>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label class="form-label">Ghi chú</label>
            <input class="form-control" ng-model="form.note" type="text">
            <span class="invalid-feedback d-block" role="alert"
                ng-if="errors && errors['note']">
                <strong><% errors['note'][0] %></strong>
            </span>
        </div>
    </div>
</div>
