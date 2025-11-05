<script>
    class DeviceErrorProduct extends BaseClass {
        before(form) {
            this.no_set = []
        }

        after(form) {
        }

        get submit_data() {
            return {
                type: 1,
                product_id: this.id,
            }
        }

    }
</script>
