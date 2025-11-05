<script>
    class FirmQuotationCost extends BaseChildClass {

        before(form) {
            this.no_set = ['vat_cost', 'value_after_vat'];
            this.number = ['price'];
            this.decimal = ['vat_percent'];
        }

        get available_types() {
            let used = [];
            this.parent.costs.forEach(val => {
                if (val !== this) used.push(val.cost_id);
            })
            return this.parent.all_costs.filter(c => !c.revenue_calculation).filter(val => !arrayInclude(used, val.id));
        }

        get available_types_revenue() {
            let used = [];
            this.parent.revenue_costs.forEach(val => {
                if (val !== this) used.push(val.cost_id);
            })
            return this.parent.all_costs.filter(c => c.revenue_calculation).filter(val => !arrayInclude(used, val.id));
        }

        get name() {
            if (this._name) return this._name;
            if (!this.cost_id) return 'Chi phí';
            return this.parent.all_costs.find(val => val.id === this.cost_id).name;
        }

        set name(value) {
            this._name = value;
        }

        get vat_cost() {
            return Math.round((this._vat_percent || 0) * (this._price || 0) / 100);
        }

        get value_after_vat() {
            return this._price  + this.vat_cost;
        }

        get submit_data() {
            return {
                id: this.id,
                cost_id: this.cost_id,
                price: this._price,
                vat_percent: this._vat_percent || 0,
                note: this.note,
            }
        }
    }
</script>
