<script>
    class SupplierPickUpAddress {
        constructor(form, parent) {
			this.no_set = [];
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                }
            }
        }

        get submit_data() {
            return {
                condition_id: this.condition_id,
                address: this.address,
                start_port_id: this.start_port_id
            }
        }
    }
</script>
