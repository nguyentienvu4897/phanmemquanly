<script>
    class DeviceErrorProductReplacement extends BaseClass {
        before(form) {
            this.no_set = []
        }

        after(form) {
        }

        get unit_base() {
            return this.units.find(val => val.is_base == 1);
        }

        get price() {
            return this.unit_base.prices[0].price;
        }

        get submit_data() {
            return {
                product_id: this.id,
                type: 2,
            }
        }

    }
</script>
