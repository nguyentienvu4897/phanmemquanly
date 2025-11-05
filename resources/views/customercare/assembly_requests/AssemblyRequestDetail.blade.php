
<script>
    class AssemblyRequestDetail extends BaseChildClass {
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
                product_id: this.product_id,
                product_code: this.product_code,
                product_name: this.product_name,
                model_id: this.model_id,
                model_name: this.model_name,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                qty: this.qty,
                unit_coefficient: this.unit_coefficient,
                brand_id: this.brand_id,
                brand_name: this.brand_name,
                exportable_id: this.exportable_id || null,
                exportable_code: this.exportable_code || null,
                exportable_type: this.exportable_type || null,
            }
        }


    }
</script>
