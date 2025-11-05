<script>
    class ForeignImportCostNotTax {
        constructor(object, parent) {
			this.no_set = ['value', 'vat_cost'];
            this.parent = parent;
            this.currencies = @json(\App\Model\Accounting\Currency::getForSelect());
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            this.calculate_tax = object.calculate_tax != null ? !!Number(object.calculate_tax) : true;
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

        get value_before_vat() {
            if (this.value_before_vat_dot) return !isUndefined(this._value_before_vat) ? this._value_before_vat.toLocaleString('en') + '.' : 0;
            return !isUndefined(this._value_before_vat) ? this._value_before_vat.toLocaleString('en') : 0;
        }

        set value_before_vat(value) {
            this.value_before_vat_dot = /\.$/.test(value);
            value = parseNumberString(value);
            this._value_before_vat = roundNumber(value, 2);
        }

        get currency_id() {
            return this._currency_id;
        }

        set currency_id(value) {
            console.log(value);
            this._currency_id = value;
            let currency = this.currencies.find(val => val.id == value);
            this._exchange_rate = currency?.exchange_rate || 0;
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
            return roundNumber((this._value_before_vat || 0) * (this._exchange_rate || 0), 2);
        }

        get file_name() {
            if (this._file_name) return this._file_name;
            if (!this.attachment) return '';
            return 'File';
        }


        get vat_percent() {
            if (this.vat_percent_dot) return !isUndefined(this._vat_percent) ? this._vat_percent.toLocaleString('en') + '.' : 0;
            return !isUndefined(this._vat_percent) ? this._vat_percent.toLocaleString('en') : 0;
        }

        set vat_percent(value) {
            if (value > 100) value = 100;
            this.vat_percent_dot = /\.$/.test(value);
            value = parseNumberString(value);
            this._vat_percent = roundNumber(value, 2);
        }

        get vat_cost () {
            return this.exchanged_value * (this._vat_percent || 0) / 100;
        }

        get value () {
            return (this.exchanged_value || 0) + this.vat_cost;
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
                value_before_vat: this._value_before_vat || 0,
                vat_percent: this._vat_percent || 0,
                vat_cost: this.vat_cost || 0,
                value: this.value || 0,
                currency_id: this.currency_id,
                exchange_rate: this._exchange_rate || 1,
                supplier_id: this.supplier_id,
                attachment: this.attachment
            }
        }
    }
</script>
