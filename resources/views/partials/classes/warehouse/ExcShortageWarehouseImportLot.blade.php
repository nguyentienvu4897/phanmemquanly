<script>
    class ExcShortageWarehouseImportLot {
        constructor(object, step) {
			this.no_set = ['exc_qty', 'shrtg_qty'];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get exc_qty() {
            let qty = roundNumber(this.qty);
            let request_qty = roundNumber(this.request_qty);
            if (qty > request_qty) {
                return roundNumber(qty - request_qty).toLocaleString('en');
            }
            return '-';
        }

        get shrtg_qty() {
            let qty = roundNumber(this.qty);
            let request_qty = roundNumber(this.request_qty);
            if (request_qty > qty) {
                return roundNumber(request_qty - qty).toLocaleString('en');
            }
            return '-';
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                code: this.code,
                request_qty: this.request_qty,
                qty: this.qty,
                brand_id: this.brand_id,
                brand_name: this.brand_name,
                model_id: this.model_id,
                model_name: this.model_name,
                product_name: this.product_name,
                product_code: this.product_code,
                unit_name: this.unit_name,
                shrtg_qty: roundNumber(this.shrtg_qty),
                exc_qty: roundNumber(this.exc_qty),
                price: this.supplier_price,
                currency: this.currency,
            }
        }
    }
</script>
