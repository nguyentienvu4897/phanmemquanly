<script>
	class QuotationCost extends BaseChildClass {

		before(form) {
			this.all_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('kind_of', App\Model\Accounting\Cost::CHI_PHI_DICH_VU_KHAC)->get());
			this.no_set = [];
			this.number = ['value'];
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

        get submit_data() {
            return {
                id: this.id,
                cost_id: this.cost_id,
                value: this._value,
                note: this.note
            }
        }
    }
</script>
