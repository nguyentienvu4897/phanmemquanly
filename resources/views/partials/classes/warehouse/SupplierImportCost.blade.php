<script>
    class SupplierImportCost {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get value() {
            if (this.value_dot) return !isUndefined(this._value) ? this._value.toLocaleString('en') + '.' : 0;
            return !isUndefined(this._value) ? this._value.toLocaleString('en') : 0;
        }

        set value(value) {
            this.value_dot = /\.$/.test(value);
            value = parseNumberString(value);
            this._value = roundNumber(value, 2);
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
                id: this.id,
                cost_id: this.cost_id,
                value: this._value || 0,
            }
        }
    }
</script>
