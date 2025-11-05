<script>
    class ZTArchListII {
        constructor(object, parent) {
            this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        set jaw (value) {
            this._jaw = value;
        }

        get jaw () {
            return this._jaw;
        }

        set product_id (value) {
            this._product_id = value;
        }

        get product_id () {
            return this._product_id;
        }

        get submit_data() {
            return {
                id_number: this.id,
                number: this.number,
                name: this.name,
                supply: this.supply,
                jaw: this.jaw,
                product_id: this.product_id,
            }
        }

    }
</script>
