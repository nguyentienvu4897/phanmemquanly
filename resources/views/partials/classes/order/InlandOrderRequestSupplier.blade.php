<script>
    class InlandOrderRequestSupplier {
        constructor(obj) {
            if (obj) {
                for (let key in obj) {
                    this[key] = obj[key];
                }
            }
        }

        set products(value) {
            this._products = (value || []);
        }

        get products() {
            return this._products || [];
        }

        get rowspan() {
            return this.products.length * 2 + 1;
        }

        get submit_data() {
            return {

            }
        }
    }
</script>
