<script>
    class RuleInlandProductArrivedNotifyProduct {
        constructor(item, parent = null) {
        	this.no_set = ['parent', 'expected_time', 'index', 'no_set', 'qty'];
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
                this._expected_time = item.expected_time;
            }
            this.parent = parent;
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

        get index() {
            return this.parent.products.findIndex(val => val == this);
        }

        set details(value) {
            this._details = (value || []).map(val => new RuleInlandProductArrivedNotifyProductDetail(val, this));
        }

        get details() {
            return this._details || [];
        }

        addDetail(detail) {
            if (!this._details) this._details = [];
            this._details.push(new RuleInlandProductArrivedNotifyProductDetail(detail, this));
        }

        removeDetail(index) {
            this._details.splice(index, 1);
            if (!this.details.length) this.parent.removeProduct(this);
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
