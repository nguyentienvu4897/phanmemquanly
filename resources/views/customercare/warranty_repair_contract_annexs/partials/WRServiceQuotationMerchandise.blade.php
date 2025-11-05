<script>
    class WRServiceQuotationMerchandise extends BaseChildClass {
        before(form) {
            this.no_set = ['amount', 'price_after_extra', 'amount_after_extra', 'qty'];
        }

        after(form) {
            if (this.units) {
                let unit = this.units.find(val => val.unit_id == this.unit_id);
                if (!this._price) this.price = unit ? unit.prices[0].price : 0;
            }

            if (this.parent.mode == 'create') {
                this._qty = 0;
                this._price_extra = 0;
            } else {
                this._qty = form.qty;
                this._price_extra = form.price_extra;
            }

        }

        set qty (value) {
            if (value > this.contract_qty) value = this.contract_qty;
            this._qty = value;
            this.calculatePriceExtra();
        }

        get qty () {
            return this._qty || 0;
        }

        calculatePriceExtra = () => {
            let merchandise = this.parent.wr_service_contract?.merchandises.find(val => val.product_id == this.product_id);
            if (!merchandise) return;
            let rate = (this._qty || 0) / merchandise.qty;
            this._price_extra = rate * (merchandise.price_extra || 0);
        }

        changeUnit() {
            let unit = this.units.find(val => val.unit_id == this.unit_id);
            this.price = unit ? unit.prices[0].price : 0;
        }

        get price() {
            return this._price ? this._price.toLocaleString('en') : 0;
        }

        set price(value) {
            this._price = value ? parseNumberString(value) : 0;
        }

        get unit() {
            return this.units ? this.units.find(val => val.unit_id == this.unit_id) : null;
        }

        get amount() {
            return (this.qty || 0) * (this._price || 0);
        }

        // phần này trên hợp đồng
        set price_extra (value) {
            this._price_extra = value ? parseNumberString(value) : 0;
        }

        get price_extra () {
            return this._price_extra ? this._price_extra.toLocaleString('en') : 0;
        }

        get price_after_extra () {
            return this._price + (this.qty ? ((this._price_extra || 0) / (this.qty || 0)) : 0);
        }

        get amount_after_extra () {
            return this.price_after_extra * (this.qty || 0);
        }

        get warning_price_date() {
            if (!this.unit || !this.unit.prices) return null;
            let price_type = this.unit.prices.find(val => val.price_type_id == 1) || {};
            if (!price_type.expected_prices || !price_type.expected_prices.length) return null;
            return price_type.expected_prices[0].effect_date;
        }

        get submit_data() {
            return {
                sale_max_percent: this.sale_max_percent || 0,
                product_id: this.product_id,
                product_name: this.product_name,
                price: this._price,
                qty: this.qty,
                amount: this.amount,
                model_id: this.model_id,
                model_name: this.model_name,
                brand_id: this.brand_id,
                brand_name: this.brand_name,
                origin_id: this.origin_id,
                origin_name: this.origin_name,
                unit_id: this.unit_id,
                price_extra: this._price_extra || 0,
                price_after_extra: this.price_after_extra || 0,
                amount_after_extra: this.amount_after_extra || 0,
                contract_qty: this.contract_qty || 0
            }
        }
    }
</script>
