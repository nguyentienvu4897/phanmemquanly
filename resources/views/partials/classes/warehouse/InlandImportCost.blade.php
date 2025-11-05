<script>
    class InlandImportCost {
        constructor(object, parent) {
			this.no_set = ['vat_cost', 'value'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get available_types() {
            let used = [];
            this.parent.inland_costs.forEach(val => {
                if (val != this) used.push(val.cost_id);
            })
            return this.parent.all_inland_costs.filter(val => !arrayInclude(used, val.id));
        }

        get value_before_vat() {
            return this._value_before_vat ? this._value_before_vat.toLocaleString('en') : 0;
        }

        set value_before_vat(value) {
            this._value_before_vat = roundNumber(parseNumberString(value), 2);
        }

        get vat_percent() {
            return this._vat_percent || 0;
        }

        set vat_percent(value) {
            this._vat_percent = Number(value || 0);

        }

        get vat_cost () {
            return roundNumber(this.vat_percent * (this._value_before_vat || 0) / 100, 2);
        }


        get value() {
            return roundNumber((this._value_before_vat || 0) + (this.vat_cost || 0), 2);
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
                value_before_vat: this._value_before_vat,
                vat_percent: this.vat_percent,
                value: this.value,
                currency: 'VNĐ',
                exchange_rate: 1,
                note: this.note,
                supplier_id: this.supplier_id,
                disabled: this.disabled ? 1 : 0,
                attachment: this.attachment
            }
        }

        get can_edit() {
            if (this.disabled) return false;
            return true;
        }
    }
</script>
