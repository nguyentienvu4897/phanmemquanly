@include('partials.classes.sale.ContractValidApprove3')
<script>
    class LiquidationContractValidApprove extends ContractValidApprove3 {

        get net_price() {
            if (this.mode == 'show') return this._net_price;
            return this.total_price;
        }

        set net_price(value) {
            this._net_price = Number(value);
        }
    }
</script>
