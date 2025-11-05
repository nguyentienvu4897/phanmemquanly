<script>
    class DeviceErrorCost extends BaseChildClass {
        before(form) {
            this.no_set = [];
            this.company = @json($company);
        }

        after(form) {
        }

        get price() {
            return this._price ? this._price.toLocaleString('en') : 0;
        }

        set price(value) {
            value = parseNumberString(value);
            if (value < 0) value = 0;
            this._price = value;
            this.updatePriceService();
        }

        get price_service() {
            if (this._price_service) {
                return this._price_service ? this._price_service.toLocaleString('en') : 0;
            }
            return this._price ? (this._price * this.company.coefficient_price_service_outsource
            ).toLocaleString('en') : 0;
        }

        set price_service(value) {
            this._price_service = value ? parseNumberString(value) : 0;
        }

        updatePriceService() {
            if (this._price) {
                this._price_service = (this._price * this.company.coefficient_price_service_outsource
            ).toLocaleString('en')
            }
        }

        get submit_data() {
            return {
                cost_id: this.id,
                price: this._price || 0,
                price_service: parseNumberString(this.price_service)
            }
        }

    }
</script>
