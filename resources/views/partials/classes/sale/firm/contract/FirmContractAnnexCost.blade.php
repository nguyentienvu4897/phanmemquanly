<script>
    class FirmContractAnnexCost extends BaseChildClass {

        before(form) {
            this.no_set = [];
        }

        after(form) {}

        get price_with_extra() {
            return Number(this.price) + Number(this.value_extra || 0)
        }

        get submit_data() {
            return {
                cost_id: this.cost_id
            }
        }
    }
</script>
