@include('partials.classes.order.ProductArrivedNotifyProductDetail2')
<script>
    class ProductArrivedNotifyProduct2 {
        constructor(item, parent = null) {
        	this.no_set = ['parent', 'expected_time', 'index', 'no_set', 'qty'];
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) this[key] = item[key];
                }
            }
            this.parent = parent;
            if (item.expected_time) this._expected_time = item.expected_time;
            if (item.pi_date) this._pi_date = item.pi_date;
        }

        get pi_date() {
            if (!this._pi_date) return null;
            return moment(this._pi_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set pi_date(value) {
            if (!value) return this._pi_date = null;
            this._pi_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        set details(value) {
            this._details = (value || []).map(val => new ProductArrivedNotifyProductDetail2(val, this));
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
                pi_number: this.pi_number,
                pi_date: this._pi_date,
                model_id: this.model_id,
                model_name: this.model_name,
                all_barcodes: this.all_barcodes,
                invoice_product2_id: this.invoice_product2_id,
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this.qty,
                details: this.details.map(val => val.submit_data)
            }
        }

        get rowspan() {
            return this.details.length + 2;
        }
    }
</script>
