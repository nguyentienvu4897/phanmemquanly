<script>
    class BuyContractCost {
        constructor(object, parent) {
			this.no_set = ['value_after_discount'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get available_types() {
            let used = [];
            this.parent.costs.forEach(val => {
                if (val != this) used.push(val.cost_id);
            })
            return this.parent.all_costs.filter(val => !arrayInclude(used, val.id));
        }

        get name() {
            if (this._name) return this._name;
            if (!this.cost_id) return 'Chi phí';
            return this.parent.all_costs.find(val => val.id == this.cost_id).name;
        }

        set name(value) {
            this._name = value;
        }

        get value() {
            if (this.value_dot) return !isUndefined(this._value) ? this._value.toLocaleString('en') + this.value_dot : '';
            return !isUndefined(this._value) ? this._value.toLocaleString('en') : '';
        }

        set value(value) {
            if (value < 0) value = 0;
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.value_dot = match_dot ? match_dot[0] : null;
            this._value = roundNumber(parseNumberString(value), 2);
        }

        get discount_value() {
            if (this.discount_value_negative) return '-';
            if (this.discount_value_dot) return !isUndefined(this._discount_value) ? this._discount_value.toLocaleString('en') + this.discount_value_dot : '';
            return !isUndefined(this._discount_value) ? this._discount_value.toLocaleString('en') : '';
        }

        set discount_value(value) {
            if (value > this._value) value = this._value;
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.discount_value_dot = match_dot ? match_dot[0] : null;
            this._discount_value = parseNumberString(value);
        }

        get value_after_discount() {
            return (this._value || 0) - (this._discount_value || 0);
        }

        get file_name() {
            if (this._file_name) return this._file_name;
            if (!this.attachment) return '';
            return 'File';
        }

        get submit_data() {
            return {
                id: this.id,
                cost_id: this.cost_id,
                value: this._value || 0,
                discount_value: this._discount_value || 0,
                value_after_discount: this.value_after_discount,
            }
        }
    }
</script>
