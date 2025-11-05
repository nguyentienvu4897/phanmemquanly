<script>
    class StockTransferGroupReport {

        constructor(object) {
            this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        set products(value) {
            this._products = (value || []).map(val => new StockTransferGroupProductReport(val, this));
        }

        get products() {
            return this._products;
        }

        set name(value) {
            this._name = value;
        }

        get name() {
            return this._name;
        }

    }
</script>
