<script>
    class InlandBuyContractProduct2 {
        constructor(item, parent = null) {
        	this.no_set = ['qty', 'parent', 'expected_time'];
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
                this._expected_time = item.expected_time;
            }
            this.parent = parent;
            if (!this.unit_id && this.units) this.unit_id = this.units[0].unit_id;
        }

        get supplier_price() {
            if (this.supplier_price_dot) return !isUndefined(this._supplier_price) ? this._supplier_price.toLocaleString('en') + this.supplier_price_dot : '';
            return !isUndefined(this._supplier_price) ? this._supplier_price.toLocaleString('en') : '';
        }

        set supplier_price(value) {
            let match_dot = (value || '').match(/\.0*$/);
            this.supplier_price_dot = match_dot ? match_dot[0] : null;
            this._supplier_price = roundNumber(parseNumberString(value), 2);
        }

        get total_amount() {
            return roundNumber(Number(this._supplier_price || 0) * Number(this.qty), 2);
        }

        get expected_time() {
            if (!this._expected_time) return null;
            return moment(this._expected_time, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set expected_time(value) {
            if (!value) return this._expected_time = null;
            this._expected_time = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
            if (this.index == 0 && this.parent) {
                for (let i = 1; i < this.parent.products.length; i++) {
                    let product = this.parent.products[i];
                    if (!product.expected_time) product.expected_time = value;
                }
            }
        }

        set details(value) {
            this._details = (value || []).map(val => new InlandBuyContractProductDetail2(val, this));
        }

        get details() {
            return this._details || [];
        }

        get qty() {
            return this.details.reduce((acc, cur) => {
                return acc + cur.qty;
            }, 0)
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                supplier_price: this._supplier_price,
                expected_time: this._expected_time,
                note: this.note,
                details: this.details.map(val => val.submit_data)
            }
        }

        get rowspan() {
            return this.details.length + 1;
        }
    }
</script>
