<script>
    class ProjectQuotationCost extends BaseChildClass {

        before(form) {
            this.no_set = ['vat_cost', 'value', 'value_before_vat', 'value_after_discount', 'value_after_vat'];
            this.number = ['price', 'value_extra', 'value_discount', 'discount_percent'];
        }

        get available_types() {
            let used = [];
            this.parent.costs.forEach(val => {
                if (val != this) used.push(val.cost_id);
            })
            return this.parent.all_costs.filter(c => !c.revenue_calculation).filter(val => !arrayInclude(used, val.id));
        }

        get available_types_revenue() {
            let used = [];
            this.parent.revenue_costs.forEach(val => {
                if (val != this) used.push(val.cost_id);
            })
            return this.parent.all_costs.filter(c => c.revenue_calculation).filter(val => !arrayInclude(used, val.id));
        }

        get name() {
            if (this._name) return this._name;
            if (!this.cost_id) return 'Chi phí';
            return this.parent.all_costs.find(val => val.id == this.cost_id).name;
        }

        set name(value) {
            this._name = value;
        }

        get value_after_extra() {
            return  (this._price || 0)  + (this._value_extra || 0);
        }

        get value_before_vat() {
            return  this.value_after_extra - (this._value_discount || 0);
        }

        get vat_percent() {
            return this._vat_percent || 0;
        }

        set vat_percent(value) {
            this._vat_percent = value;
            if (this._vat_percent > 99) this._vat_percent = 99;
        }

        get vat_cost() {
            return this.vat_percent * this.value_before_vat / 100;
        }

        get value_after_vat() {
            return this.value_before_vat  + this.vat_cost;
        }

        get submit_data() {
            return {
                id: this.id,
                cost_id: this.cost_id,
                price: this._price,
                value_extra: this._value_extra,
                value_discount: this._value_discount,
                vat_percent: this.vat_percent,
                note: this.note,
            }
        }
    }
</script>
