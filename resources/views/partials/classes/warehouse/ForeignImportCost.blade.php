<script>
    class ForeignImportCost {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            this.calculate_tax = object.calculate_tax != null ? !!Number(object.calculate_tax) : true;
            this.currencies = @json(\App\Model\Accounting\Currency::getForSelect());
        }

        get available_types() {
            let used = [];
            this.parent.foreign_costs.forEach(val => {
                if (val != this) used.push(val.cost_id);
            })
            return this.parent.all_foreign_costs.filter(val => !arrayInclude(used, val.id));
        }

        get calculate_tax() {
            return this._calculate_tax;
        }

        set calculate_tax(value) {
            this._calculate_tax = !!Number(value);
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

        get currency() {
            return this._currency;
        }

        set currency(value) {
            this._currency = value;
        }

        get exchange_rate() {
            if (this.exchange_rate_dot) return !isUndefined(this._exchange_rate) ? this._exchange_rate.toLocaleString('en') + '.' : 0;
            return !isUndefined(this._exchange_rate) ? this._exchange_rate.toLocaleString('en') : 0;
        }

        set exchange_rate(value) {
            this.exchange_rate_dot = /\.$/.test(value);
            value = parseNumberString(value);
            this._exchange_rate = roundNumber(value, 2);
        }

        get exchanged_value() {
            return roundNumber((this._value || 0) * (this._exchange_rate || 0), 2);
        }

        get file_name() {
            if (this._file_name) return this._file_name;
            if (!this.attachment) return '';
            return 'File';
        }

        get supplier_name () {
            let supplier = this.parent.suppliers.find(val => val.id == this.supplier_id);
            return supplier?.fullname || '';
        }


        get submit_data() {
            return {
                id: this.id,
                cost_id: this.cost_id,
                calculate_tax: this.calculate_tax,
                value: this._value,
                currency_id: this.currency_id,
                exchange_rate: this._exchange_rate || 1,
                supplier_id: this.supplier_id,
                attachment: this.attachment
            }
        }
    }
</script>
