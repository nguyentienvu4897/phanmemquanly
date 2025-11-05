<script>
    class InlandBuyContractProductDetail {
        constructor(item, parent) {
        	this.no_set = [];
            this.parent = parent;
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
            }
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            if (this.parent.parent.mode != 'show' && value > this.max_qty) value = this.max_qty;
            this._qty = value;
        }

        get max_qty() {
            return this.request_qty - this.qty_in_contract;
        }

        get submit_data() {
            return {
                qty: this.parent.need_contract ? this.qty : 0,
                buyer_group_id: this.buyer_group.id,
                customer_name: this.customer_name,
                customer_code: this.customer_code,
                customer_id: this.customer_id,
                inland_order_request_product_detail_id: this.inland_order_request_product_detail_id,
                date_needed: this.date_needed,
                request_note: this.request_note,
            }
        }
    }
</script>
