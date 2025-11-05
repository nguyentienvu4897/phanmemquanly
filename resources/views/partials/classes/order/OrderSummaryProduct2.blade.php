<script>
    class OrderSummaryProduct2 {
        constructor(product, parent) {
            this.no_set = ['total_qty', 'qty', 'supplier_price', 'adjusted_qty'];
            this.parent = parent;
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
                this.origin_addition = product.addition;
            }
        }

        get root_supplier_price() {
            if (this.root_supplier_price_dot) return !isUndefined(this._root_supplier_price) ? this
                ._root_supplier_price.toLocaleString('en') + this.root_supplier_price_dot : '';
            return !isUndefined(this._root_supplier_price) ? this._root_supplier_price.toLocaleString('en') : '';
        }

        set root_supplier_price(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.root_supplier_price_dot = match_dot ? match_dot[0] : null;
            this._root_supplier_price = roundNumber(parseNumberString(value), 2);
        }

        get discount_price() {
            if (this.discount_price_dot) return !isUndefined(this._discount_price) ? this._discount_price
                .toLocaleString('en') + this.discount_price_dot : '';
            return !isUndefined(this._discount_price) ? this._discount_price.toLocaleString('en') : '';
        }

        set discount_price(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.discount_price_dot = match_dot ? match_dot[0] : null;
            this._discount_price = roundNumber(parseNumberString(value), 2);
        }

        get supplier_price() {
            return (this._root_supplier_price || 0) - (this._discount_price || 0);
        }

        get qty() {
            return this.details.reduce((acc, cur) => {
                return acc + Number(cur.qty || 0);
            }, 0);
        }

        get addition() {
            return this._addition || 0;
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

        get adjusted_qty() {
            if (!this.details || !this.details.length) return 0;
            return this.details.reduce((acc, cur) => {
                return acc + (cur.adjusted_qty || 0);
            }, 0);
        }

        get total_qty() {
            return (this.adjusted_qty || 0) + this.addition;
        }

        get total_price() {
            return this.total_qty * (this.supplier_price || 0);
        }

        get previous_total_price() {
            return this.total_qty * (this.previous_supplier_price || 0);
        }

        get rowspan() {
            return (this.details.length + 2) + ((this.parent.scope.is_create || (this.addition != 0)) ? 1 : 0);
        }

        set details(value) {
            this._details = (value || []).map(val => new OrderSummaryProductCustomerDetail2(val, this));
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

        set origin_name(value) {
            this._origin_name = value;
        }

        get origin_name() {
            return this._origin_name || this.product?.origin?.name;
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
