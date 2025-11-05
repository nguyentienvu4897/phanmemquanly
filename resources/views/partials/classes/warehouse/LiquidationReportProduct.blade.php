<script>
    class LiquidationReportProduct {
        constructor(product) {
			this.no_set = [];
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
            }
            this.unit_id = this.units[0].unit_id;
        }

        get display_qty() {
            return this.total_qty / this.coefficient;
        }

        get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this.unit_id);
        }

        get coefficient() {
            if (!this.unit) return 1;
            return Number(this.unit.unit_coefficient);
        }

        get price() {
            if (!this.unit || !this.unit.prices) return 0;
            let price_type = this.unit.prices.find(val => val.price_type_id == 1) || {};
            return (price_type.price || 0) * (100 - (this.rate_liquidation || 0)) / 100;
        }

    }
</script>
