<script>
    class InvoiceCost2 {
        constructor(object, parent) {
			this.no_set = [];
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
            if (this.value_negative) return '-';
            if (this.value_dot) return !isUndefined(this._value) ? this._value.toLocaleString('en') + this.value_dot : '';
            return !isUndefined(this._value) ? this._value.toLocaleString('en') : '';
        }

        set value(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.value_dot = match_dot ? match_dot[0] : null;
            this.value_negative = /^-$/.test(value);
            this._value = parseNumberString(value);
        }

        get file_name() {
            if (this._file_name) return this._file_name;
            if (!this.attachment) return '';
            return 'File';
        }

        get contract_value () {
            return this._value - (this.annex_addition_json || []).reduce((acc, cur) => {
                return acc + (cur.value || 0)
            }, 0);
        }

        get submit_data() {
            return {
                id: this.id,
                cost_id: this.cost_id,
                value: this._value,
                annex_addition_json: JSON.stringify(this.annex_addition_json || [])
            }
        }
    }
</script>
