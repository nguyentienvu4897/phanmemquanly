<script>
    class InlandOrderRequestProductDetail2 {
        constructor(obj, parent) {
        	this.no_set = ['date_needed'];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    this[key] = obj[key];
                }
                this._date_needed = obj.date_needed;
            }
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get adjusted_qty() {
            return this._adjusted_qty;
        }

        set adjusted_qty(value) {
            this._adjusted_qty = Number(value);
        }

        get date_needed() {
            if (!this._date_needed) return null;
            return moment(this._date_needed, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date_needed(value) {
            if (!value) return this._date_needed = null;
            this._date_needed = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get is_adjusted() {
            return this.parent.parent.status == 1 && this.qty != this.adjusted_qty;
        }

        get submit_data() {
            return {
                customer_id: this.customer_id,
                qty: this.qty,
                date_needed: this._date_needed,
                note: this.note
            }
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
                        url: "/admin/orders/inland_order_request2/" + detail_id + "/cancelDetail",
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.message);
                                self.status = 0;
                                self.can_cancel = 0;
                            } else {
                                toastr.warning(response.message);
                            }
                        },
                    }, self.parent.parent.scope);
                }
            })

        }
    }
</script>
