<script>
    class ServiceContractAnnexCost extends BaseChildClass {

        before(form) {
            this.no_set = [];
            this.is_revenue_cost = false;
        }

        after(form) {

        }

        get contract_cost() {
            let costs = [];
            if (this.is_revenue_cost) {
                costs = this.parent.contract.revenue_costs;
            } else {
                costs = this.parent.contract.costs;
            }
            if (!this.parent.contract || !costs) return null;
            return costs.find(val => val.cost_id == this.cost_id);
        }

        get contract_price() {
            if (this.mode == 'show') return this._contract_price;
            return this.contract_cost ? this.contract_cost.total_price : '';
        }

        set contract_price(value) {
            this._contract_price = Number(value);
        }

        get submit_data() {
            return {
                service_contract_cost_id: (this.contract_cost || {}).id,
                cost_id: this.cost_id,
            }
        }
    }
</script>
