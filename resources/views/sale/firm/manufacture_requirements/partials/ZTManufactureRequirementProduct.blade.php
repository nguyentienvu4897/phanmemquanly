<script>
    class ZTManufactureRequirementProduct {
        constructor(object, parent) {
            this.no_set = ['total_amount'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get medicals() {
            return this._medicals || [];
        }

        set medicals(value) {
            this._medicals = [...new Set(value)];
        }

        get price() {
            return this._price ? this._price.toLocaleString('en') : '';
        }

        set price(value) {
            this._price = roundNumber(parseNumberString(value), 2);
        }

        get total_amount() {
            return this.quantity * (this._price || 0);
        }

        get quantity() {
            return this._quantity;
        }

        set quantity(value) {
            this._quantity = Number(value);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                product_name: this.product_name,
                code: this.code,
                unit_name: this.unit_name,
                unit_id: this.unit_id,
                quantity: this.quantity,
                price: this._price,
                total_amount: this.total_amount,
            }
        }

    }
</script>
