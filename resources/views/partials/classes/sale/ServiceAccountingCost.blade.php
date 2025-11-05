<script>
    class ServiceAccountingCost extends BaseClass{
        before() {
            this.number = ['price', 'value_discount', 'value_extra', 'total_price', 'coefficient_cost_price']
            this.no_set = ['cost_price']
        }

        get cost_price() {
            return roundNumber(this._price * this._coefficient_cost_price / 100, 0);
        }

        get submit_data() {
            return {
                service_accounting_request_cost_id: this.id
            }
        }
    }
</script>
