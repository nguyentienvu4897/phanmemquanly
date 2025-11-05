
<script>
    class AssignOtherRequestDetail extends BaseChildClass {
        before (form) {
            this.no_set = [];
            this.need = true;
        }

        after (form) {
            if (!isUndefined(form.need)) {
                this.need = !!form.need;
            }
        }


        get submit_data () {
            return {
                need: this.need ? 1 : 0,
                cost_id: this.cost_id,
                cost_name: this.cost_name,
                price: this.price,
                vat_percent: this.vat_percent,
                vat_cost: this.vat_cost,
                value_after_extra: this.value_after_extra,
                value_extra: this.value_extra,
                value_discount: this.value_discount,
                value_before_vat: this.value_before_vat
            }
        }


    }
</script>
