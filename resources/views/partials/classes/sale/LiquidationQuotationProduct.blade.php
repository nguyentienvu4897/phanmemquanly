@include('partials.classes.sale.QuotationProduct')
<script>
    class LiquidationQuotationProduct extends QuotationProduct {

		get liquidation_sale() {
			if (this.quotation.mode == 'show') return this._liquidation_sale;
			return this.price_before_liquidation - this.price;
		}

		set liquidation_sale(value) {
			this._liquidation_sale = Number(value);
		}

		get price_before_liquidation() {
			if (this.quotation.mode == 'show') return this._price_before_liquidation;
            else {
                if (!this.unit || !this.unit.prices) return 0;
                let price_type = this.unit.prices.find(val => val.price_type_id == this.quotation.price_type) || {};
                return (price_type.price || 0);
            }
		}

		set price_before_liquidation(value) {
			this._price_before_liquidation = Number(value);
		}

		get total_liquidation_sale() {
			return this.liquidation_sale * this._quantity;
		}

		get total_amount_before_liquidation() {
			return this.price_before_liquidation * this._quantity;
		}

        get price() {
            if (this.quotation.mode == 'show') return this._price;
            else {
                if (!this.unit || !this.unit.prices) return 0;
                let price_type = this.unit.prices.find(val => val.price_type_id == this.quotation.price_type) || {};
                let price = (price_type.price || 0);
                if (this.rate_liquidation) {
                    return (price * (100 - this.rate_liquidation)) / 100;
                } else {
                    return price;
                }
            }
        }
    }
</script>
