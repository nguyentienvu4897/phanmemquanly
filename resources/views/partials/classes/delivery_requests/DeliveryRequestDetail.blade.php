<script>
    class DeliveryRequestDetail extends BaseChildClass{

        get submit_data() {
            return {
                product_code: this.code,
                product_name: this.product_name,
                product_id: this.product_id,
                model_id: this.model_id,
                model_name: this.model_name,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                box_number: this.box_number,
                qty: this.qty,
            }
        }

    }

</script>
