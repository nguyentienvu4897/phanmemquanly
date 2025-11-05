<script>
    class ManufactureExpectPriceType {
        constructor(obj) {
        	this.no_set = [];
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
            }
        }

        get name() {
            return this._name || getNamePrice(this.price_type_id);
        }

        set name(value) {
            this._name = value;
        }

        get change() {
            return this._change;
        }

        set change(value) {
            this._change = Number(value);
        }

        get sale_max_percent() {
            return this._sale_max_percent;
        }

        set sale_max_percent(value) {
            this._sale_max_percent = Number(value);
        }

        get submit_data() {
            return {
                price_type_id: this.price_type_id,
                change: this._change,
                sale_max_percent: this._sale_max_percent,
            }
        }
    }
</script>
