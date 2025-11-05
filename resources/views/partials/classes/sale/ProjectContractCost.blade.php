<script>
    class ProjectContractCost extends BaseChildClass {

        before(form) {
            this.no_set = ['value_before_vat'];
            this.active_tab = 0;
        }

        get value_after_extra() {
            return Number(this.price) + Number(this.value_extra);
        }

        get value_before_vat() {
            return this.value_after_extra - Number(this.value_discount);
        }

        get submit_data() {
            return {

            }
        }
    }
</script>
