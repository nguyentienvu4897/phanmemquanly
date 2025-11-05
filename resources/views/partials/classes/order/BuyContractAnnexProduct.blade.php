<script>
    class BuyContractAnnexProduct {
        constructor(product, parent) {
        	this.no_set = [];
            this.parent = parent;
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
            }
        }

        get total_qty() {
            return this._total_qty || 0;
        }

        set total_qty(value) {
            this._total_qty = Number(value);
        }

        get contract_qty() {
            return this._contract_qty || 0;
        }

        set contract_qty(value) {
            this._contract_qty = Number(value);
        }

        get contract_price() {
            return this._contract_price || 0;
        }

        set contract_price(value) {
            this._contract_price = Number(value);
        }

        get price_change() {
            return (this.total_qty - this.contract_qty) * this.contract_price;
        }
    }
</script>
