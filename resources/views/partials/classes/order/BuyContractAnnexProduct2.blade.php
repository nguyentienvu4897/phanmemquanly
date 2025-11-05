<script>
    class BuyContractAnnexProduct2 {
        constructor(item, parent = null) {
        	this.no_set = ['no_set', 'qty', 'parent', 'total_decrease'];
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) {
                        this[key] = item[key];
                    }
                }
            }
            this.parent = parent;
            if (!this.unit_id && this.units) this.unit_id = this.units[0].unit_id;
            if (!this.contract_qty) this.contract_qty = this.available_qty;
        }

        set details(value) {
            this._details = (value || []).map(val => new BuyContractAnnexProductDetail2(val, this));
        }

        get details() {
            return this._details || [];
        }

        get qty() {
            return this.details.reduce((acc, cur) => {
                return acc + cur.qty;
            }, 0)
        }

        get total_decrease() {
            return roundNumber((this.supplier_price || 0) * this.qty, 2);
        }

        get submit_data() {
            return {
                buy_contract_product2_id: this.buy_contract_product2_id,
                product_id: this.product_id,
                unit_id: this.unit_id,
                supplier_price: this.supplier_price || 0,
                note: this.note,
                qty: this.qty,
                contract_qty: this.contract_qty,
                total_decrease: this.total_decrease,
                details: this.details.map(val => val.submit_data)
            }
        }

        get rowspan() {
            return this.details.length + 1;
        }
    }
</script>
