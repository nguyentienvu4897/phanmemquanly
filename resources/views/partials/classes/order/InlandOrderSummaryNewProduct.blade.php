<script>
    class InlandOrderSummaryNewProduct {
        constructor(product, parent) {
        	this.no_set = ['total_qty', 'qty', 'adjusted_qty'];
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
                return acc + Number(cur.qty || 0);
            }, 0);
        }

        get amount () {
            return this.qty * (this.price || 0);
        }

        get addition() {
            return this._addition;
        }

        set addition(value) {
            value = Number(value || 0);
            if (value < 0) value = 0
            this._addition = value;
        }

        get adjusted_qty() {
            if (!this.details || !this.details.length) return 0;
            return this.details.reduce((acc, cur) => {
                return acc + (cur.adjusted_qty || 0);
            }, 0);
        }

        get total_qty() {
            return (this.adjusted_qty || 0) + this.addition;
        }

        get rowspan() {
            return (this.details.length + 1) + ((this.parent.scope.is_create || (this.addition != 0)) ? 1 : 0);
        }

        set details(value) {
            this._details = (value || []).map(val => new InlandOrderSummaryNewCustomerDetail(val, this));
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
                adjusted_qty: this.adjusted_qty,
                addition: this.addition,
                order_company_qty: this.order_company_qty,
                total_qty: this.total_qty,
                listed_price: this.listed_price,
                details: this.details.map(val => val.submit_data)
            }
        }

		get guarantee() {
            return this._guarantee;
        }

        set guarantee(value) {
            value = Number(value);
            if (value < 0) value = 0
            this._guarantee = value;
			this.parent.updateGuarantee(this);
        }

        get supplier_rowspan() {
            return this.details.reduce((acc, cur) => {
                return acc + (cur.supplier_rowspan + 1);
            }, 0) + 1 + (this.addition > 0 ? 1 : 0);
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

        get min_buy_qty() {
            if (!this.product || !this.product.min_buy_qty) return 0;
            return Math.floor(this.product.min_buy_qty / this.unit_coefficient);
        }
    }
</script>
