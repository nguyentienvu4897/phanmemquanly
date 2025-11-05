<script>
    class BuyContractAnnexProductDetail2 {
        constructor(item, parent = null) {
        	this.no_set = ['qty'];
            this.parent = parent;
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
            }
            if (!this.contract_qty) this.contract_qty = item.available_qty;
            this.qty = item.qty;
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            if (value > this.contract_qty) value = this.contract_qty;
            this._qty = value;
        }

        get submit_data() {
            return {
                buy_contract_detail2_id: this.buy_contract_detail2_id,
                order_request2_id: this.order_request2_id,
                order_summary2_id: this.order_summary2_id,
                contract_qty: this.contract_qty,
                qty: this.qty,
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                type: this.type,
            }
        }
    }
</script>
