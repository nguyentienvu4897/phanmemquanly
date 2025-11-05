<script>
    class OrderImportRequestProductDetail extends BaseChildClass {
        before (value) {

        }

        after (value) {

        }

        get submit_data() {
            return {
                custom_declaration_product_detail_id: this.custom_declaration_product_detail_id || this.id,
                qty: this.qty || 0
            }
        }
    }
</script>
