<script>
    class InlandOrderSummaryNewCustomerDetail {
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
                inland_order_request_new_id: this.inland_order_request_new_id,
                // root_order_request_product_detail_id: this.root_order_request_product_detail_id,
                detail_id: this.detail_id,
                adjusted_qty: this.adjusted_qty,
                qty: this.qty,
                note: this.note,
                comment: this.comment,
                type: this.type || 1
            }
        }


    }
</script>
