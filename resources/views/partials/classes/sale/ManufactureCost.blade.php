<script>
    class ManufactureCost extends BaseChildClass {

        before(form) {
			this.all_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', App\Model\Accounting\Cost::GIA_HANG_HOA)->get());
            this.no_set = [];
			this.decimal = ['value']
        }

        get submit_data() {
            return {
				cost_id: this.cost_id,
				value: this._value
            }
        }
    }
</script>
