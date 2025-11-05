<script>
    class ArrangeDelivery extends BaseClass
    {
        set type_name(value) {
            this._type_name = value ?? '';
        }

        get type_name() {
            return this._type_name ?? '';
        }

        set price(value) {
            this._price = value ? parseNumberString(value) : 0;
        }

        get price() {
            return this._price ? this._price.toLocaleString('en') : 0;
        }

        set company_price(value) {
            this._company_price = value ? parseNumberString(value) : 0;
        }

        get company_price() {
            return this._company_price ? this._company_price.toLocaleString('en') : 0;
        }

        get submit_data() {
            return {
                id: this.id,
                type_name: this._type_name,
                price: this._price,
                company_price: this._company_price,
            }
        }
    }
</script>