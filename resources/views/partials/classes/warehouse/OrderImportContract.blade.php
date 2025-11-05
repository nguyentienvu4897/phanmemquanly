<script>
    class OrderImportContract {
        constructor(item, parent = null) {
			this.no_set = [];
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
            }
            this.parent = parent;
        }

        set costs(value) {
            this._costs = (value || []).map(val => new OrderImportContractCost(val, this));
        }

        get costs() {
            return this._costs || [];
        }

        get details() {
            return this.parent.details.filter(val => val.buy_contract2_id == this.buy_contract2_id);
        }

        get total_price() {
            return this.details.reduce((acc, cur) => {
                return acc + cur.total_exchanged_price;
            }, 0);
        }

        get total_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + cur._value * this.parent._exchange_rate;
            }, 0);
        }

        get each_supplier_allocation() {
            return this.total_cost / this.total_price;
        }

        get submit_data() {
            return {
                buy_contract2_id: this.buy_contract2_id,
                costs: this.costs.map(val => val.submit_data)
            }
        }
    }
</script>
