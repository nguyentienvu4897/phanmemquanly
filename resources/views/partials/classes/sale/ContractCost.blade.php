<script>
    class ContractCost extends BaseChildClass {

		before() {
            this.no_set = ['total_quotation_costs', 'total_quotation_revenue_costs', 'total_price', 'value_after_extra'];
            this.number = ['value_extra', 'value_discount', 'price', 'value_discount_percent'];
		}

        get value_after_extra() {
            return  roundNumber((this._price || 0) + (this._value_extra || 0), 0);
        }

        get total_price() {
            return roundNumber(this.value_after_extra  - (this._value_discount || 0), 0);
        }

        get quotation_costs() {
            return this.parent.quotation_costs.filter(val => val.cost_id == this.cost_id);
        }

        get total_quotation_costs() {
            return this.quotation_costs.reduce((acc, cur) => {
                return acc + cur.value;
            }, 0)
        }

        get quotation_revenue_costs() {
            return this.parent.quotation_revenue_costs.filter(val => val.cost_id == this.cost_id);
        }

        get total_quotation_revenue_costs() {
            return this.quotation_revenue_costs.reduce((acc, cur) => {
                return acc + cur.value;
            }, 0)
        }

        get value_after_discount() {
            return this.total_price;
        }

        get submit_data() {
            return {
                cost_id: this.cost_id,
                price: this._price,
                value_discount: this._value_discount || 0,
                value_extra: this._value_extra || 0,
                total_price: this.total_price,
            }
        }
    }
</script>
