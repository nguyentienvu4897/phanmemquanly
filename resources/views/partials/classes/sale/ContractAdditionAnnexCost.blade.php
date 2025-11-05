<script>
    class ContractAdditionAnnexCost extends BaseChildClass {

        before(form) {
            this.all_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('kind_of', App\Model\Accounting\Cost::CHI_PHI_DICH_VU_KHAC)->get());
            this.no_set = ['total_price', 'value_after_extra'];
            this.number = ['value_extra', 'value_discount', 'price', 'value_discount_percent'];
        }

        after(form) {

        }

        get available_types() {
            let used = [];
            this.parent.costs.forEach(val => {
                if (val != this) used.push(val.cost_id);
            })
            return this.all_costs.filter(c => !c.revenue_calculation).filter(val => !arrayInclude(used, val.id));
        }

        get available_types_revenue() {
            let used = [];
            this.parent.revenue_costs.forEach(val => {
                if (val != this) used.push(val.cost_id);
            })
            return this.all_costs.filter(c => c.revenue_calculation).filter(val => !arrayInclude(used, val.id));
        }

        get name() {
            if (this._name) return this._name;
            if (!this.cost_id) return 'Chi phí';
            return this.all_costs.find(val => val.id == this.cost_id).name;
        }

        set name(value) {
            this._name = value;
        }

        get value_after_extra() {
            return  roundNumber((this._price || 0) + (this._value_extra || 0), 0);
        }

        get total_price() {
            return roundNumber(this.value_after_extra  - (this._value_discount || 0), 0);
        }

        get submit_data() {
            return {
                id: this.id,
                cost_id: this.cost_id,
                price: this._price,
                value_discount: this._value_discount || 0,
                value_extra: this._value_extra || 0,
                total_price: this.total_price,
                note: this.note
            }
        }
    }
</script>
