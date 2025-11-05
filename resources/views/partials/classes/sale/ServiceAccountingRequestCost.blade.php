<script>
    class ServiceAccountingRequestCost extends BaseChildClass {
        before() {
            this.number = ['price', 'value_discount', 'value_extra', 'total_price', 'coefficient_cost_price']
        }

        get cost_price() {
            return roundNumber(this._price * this._coefficient_cost_price / 100, 0);
        }

        get submit_data() {
            // if (this.parent.type == 1) {
            //     return {
            //         service_export_request_cost_id: this.id
            //     }
            // } else {
                return {
                    contract_costable_id: this.id
                }
            // }
        }
    }
</script>
