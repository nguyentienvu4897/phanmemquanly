<script>
    class OrderSummaryCost {
        constructor(object, parent) {
        	this.no_set = ['value'];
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

        get root_value() {
            // if (this.root_value_negative) return '-';
            if (this.root_value_dot) return !isUndefined(this._root_value) ? this._root_value.toLocaleString('en') + this.root_value_dot : '';
            return !isUndefined(this._root_value) ? this._root_value.toLocaleString('en') : '';
        }

        set root_value(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.root_value_dot = match_dot ? match_dot[0] : null;
            this.root_value_negative = /^-$/.test(value);
            this._root_value = parseNumberString(value);
            if (this._root_value < 0) this._root_value = -this._root_value;
        }

        get value () {
            return (this._root_value || 0) - (this._discount_value || 0);
        }

        get discount_value() {
            // if (this.discount_value_negative) return '-';
            if (this.discount_value_dot) return !isUndefined(this._discount_value) ? this._discount_value.toLocaleString('en') + this.discount_value_dot : '';
            return !isUndefined(this._discount_value) ? this._discount_value.toLocaleString('en') : '';
        }

        set discount_value (value) {
            if (value < 0) value = -value;
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.discount_value_dot = match_dot ? match_dot[0] : null;
            this.discount_value_negative = /^-$/.test(value);
            this._discount_value = parseNumberString(value);
            if (this._discount_value < 0) this._discount_value = this._discount_value;
        }

        // get release_date() {
        //     if (!this._release_date) return '';
        //     return moment(this._release_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        // }

        // set release_date(value) {
        //     if (!value) return this._release_date = null;
        //     this._release_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        // }

        get file_name() {
            if (this._file_name) return this._file_name;
            if (!this.attachment) return '';
            return 'File';
        }

        get submit_data() {
            return {
                id: this.id,
                cost_id: this.cost_id,
                value: this.value,
                root_value: this._root_value,
                discount_value: this._discount_value,
                release_date: this._release_date
            }
        }
    }
</script>
