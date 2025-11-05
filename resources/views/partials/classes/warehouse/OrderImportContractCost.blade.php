<script>
    class OrderImportContractCost {
        constructor(item, parent = null) {
			this.no_set = [];
            this.parent = parent;
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
            }
        }

        get value() {
            if (this.value_negative) return '-';
            if (this.value_dot) return !isUndefined(this._value) ? this._value.toLocaleString('en') + this.value_dot : '';
            return !isUndefined(this._value) ? this._value.toLocaleString('en') : '';
        }

        set value(value) {
            let match_dot = (value || '').match(/\.0*$/);
            this.value_dot = match_dot ? match_dot[0] : null;
            this.value_negative = /^-$/.test(value);
            this._value = parseNumberString(value);
        }

        get contract_cost() {
            return this._contract_cost;
        }

        set contract_cost(value) {
            this._contract_cost = value;
            if (value) {
                this.total_value = value.value;
                this.allocated_value = value.allocated_value;
            }
        }

        get exchanged_value() {
            let exchange_rate = this.parent.is_foreign_currency ? (this.parent._exchange_rate || 0) : 1;
            return roundNumber((this._value || 0) * exchange_rate, 2);
        }

        get is_invalid() {
            return Number(this.total_value) < Number(this.allocated_value) + (this._value || 0);
        }

        get submit_data() {
            return {
                value: this._value,
                buy_contract_cost_id: this.buy_contract_cost_id
            }
        }
    }
</script>
