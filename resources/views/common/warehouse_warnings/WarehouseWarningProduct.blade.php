<script>
    class WarehouseWarningProduct extends BaseClass {
        before(form) {
            this.no_set = []
        }

        after(form) {
        }

        get submit_data() {
            return {
                product_id: this.id,
                model_name: this.model.name,
                product_code: this.code,
                product_name: this.name,
            }
        }

    }
</script>
