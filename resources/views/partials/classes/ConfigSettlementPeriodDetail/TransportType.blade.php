<script>
    class TransportType {
        constructor(object) {
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get price() {
            return this._price ? this._price.toLocaleString('en') : 0;
        }
        set price(value) {
            value = parseNumberString(value);
            if (value < 0) value = 0;
            this._price = value;
        }

        get submit_data() {
            return {
                name: this.name,
                price: this._price || 0,
            }
        }

    }
</script>
