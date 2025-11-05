<script>
    class InlandOrderSummaryProduct2 {
        constructor(product, parent) {
        	this.no_set = ['total_qty', 'qty'];
            this.parent = parent;
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
                this.origin_addition = product.addition;
            }
        }

        get qty() {
            return this.details.reduce((acc, cur) => {
                return acc + cur.qty;
            }, 0);
        }

        get addition() {
            return this._addition;
        }

        set addition(value) {
            value = Number(value || 0);
            if (value < 0) value = 0
            this._addition = value;
        }

        get origin_addition() {
            return this._origin_addition;
        }

        set origin_addition(value) {
            value = Number(value);
            if (value < 0) value = 0
            this._origin_addition = value;
        }

        get sum_reduction() {
            return this.details.reduce((acc, cur) => {
                return acc + (cur.reduction || 0);
            }, 0);
        }

        get total_qty() {
            return (this.qty || 0) + (this.addition || 0) - this.sum_reduction;
        }

        get rowspan() {
            return this.details.length * 2 + 1;
        }

        get arrived_rowspan() {
            return this.details.reduce((acc, cur) => {
                return acc + cur.arrived_rowspan;
            }, 0) + 1 + (this.addition > 0 ? 2 : 0);
        }

        set details(value) {
            this._details = (value || []).map(val => new InlandOrderSummaryProductDetail2(val, this));
        }

        get details() {
            return this._details || [];
        }

        get is_adjusted() {
            return this.origin_addition != this.addition || this.details.find(val => val.reduction > 0);
        }

        get is_valid() {
            return !this.details.find(val => !val.is_valid);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                product_name: this.product_name,
                price: this.price,
                model_id: this.model_id,
                model_name: this.model_name,
                all_barcodes: this.all_barcodes,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                note: this.note,
                code: this.code,
                qty: this.qty,
                addition: this.addition,
                reduction: this.sum_reduction,
                total_qty: this.total_qty,
                details: this.details.map(val => val.submit_data)
            }
        }

        get supplier_rowspan() {
            return this.details.reduce((acc, cur) => {
                return acc + cur.supplier_rowspan;
            }, 0) + 4;
        }

        get in_stock() {
            return this._in_stock;
        }

        set in_stock(value) {
            this._in_stock = Number(value);
        }

        get in_warehouse() {
            return this._in_warehouse;
        }

        set in_warehouse(value) {
            this._in_warehouse = Number(value);
        }
    }
</script>
