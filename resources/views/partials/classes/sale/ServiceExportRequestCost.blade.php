<script>
    class ServiceExportRequestCost extends BaseClass{
        before() {
            this.number = ['price', 'value_discount', 'value_extra', 'total_price', 'value_before_vat']
        }

        get submit_data() {
            return {
                contract_costable_id: this.id,
                cost_id: this.cost_id,
                name:this.name,
                price: this._price,
                value_discount: this._value_discount,
                value_extra: this._value_extra,
                total_price: this._total_price
            }
        }
    }
</script>
