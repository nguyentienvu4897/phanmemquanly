<script>
    class OrderSummaryProductCustomerDetail2 {
        constructor(obj, parent) {
        	this.no_set = ['can_cancel'];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    if (!arrayInclude(this.no_set, key)) {
                        this[key] = obj[key];
                    }
                }
            }
        }

        get adjusted_qty() {
            return this._adjusted_qty || 0;
        }

        set adjusted_qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._adjusted_qty = value;
        }

        get is_valid() {
            return this.qty - this.reduction >= 0;
        }

        get can_be_move() {
            return this._can_be_move;
        }

        set can_be_move(value) {
            this._can_be_move = !!Number(value);
        }

        set date_needed(value) {
            this._date_needed = value;
        }

        get date_needed() {
            return this._date_needed || this.detail?.date_needed;
        }

        set request_note(value) {
            this._request_note = value;
        }

        get request_note() {
            return this._request_note || this.detail?.note;
        }

        get submit_data() {
            return {
                order_request2_id: this.order_request2_id,
                detail_id: this.detail_id,
                adjusted_qty: this.adjusted_qty,
                qty: this.qty,
                note: this.note,
                comment: this.comment,
                type: this.type
            }
        }

        get can_move() {
            return this.status == 1 && this.can_be_move && this.detail.adjusted_qty > 0 && this.detail.contract_qty == 0;
        }

        set can_cancel(value) {
            this._can_cancel = value;
        }

        get can_cancel() {
            return this._can_cancel == 1 || (this.status == 1 && this.detail.adjusted_qty > 0 && this.detail.contract_qty == 0);
        }

        submitCancel = function (detail_id) {
            let self = this;
            swal({
                title: "Hủy yêu cầu đặt mục hàng này",
                text: "Bạn có chắc chắn muốn thực hiện?",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: true,
                closeOnCancel: true
            }, function (isConfirm) {
                if (isConfirm) {
                    sendRequest({
                        type: 'PUT',
                        url: "/admin/orders/order_summary2/" + detail_id + "/cancelDetailBeforeCreateContract",
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.message);
                                self.status = 0;
                                self.can_cancel = 0;
                                self.adjusted_qty = 0;
                                self.parent.total_qty = self.parent.total_qty - self.qty;
                            } else {
                                toastr.warning(response.message);
                            }
                        },
                    }, self.parent.parent.parent.scope);
                }
            })

        }
    }
</script>
