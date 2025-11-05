<script>
    class InvoiceProduct2 {
        constructor(item, parent = null) {
        	this.no_set = ['no_set', 'qty', 'parent', 'total_amount', 'pi_date'];
            if (item) {
                for (let key in item) {
                    if (!this.no_set.includes(key)) {
                        this[key] = item[key];
                    }
                }
            }
            this.parent = parent;
            if (!this.unit_id && this.units) this.unit_id = this.units[0].unit_id;
            this._pi_date = item.pi_date;
        }

        get pi_date() {
            if (!this._pi_date) return null;
            return moment(this._pi_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set pi_date(value) {
            if (!value) return this._pi_date = null;
            this._pi_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get total_amount() {
            return this.details.reduce((acc, cur) => {
                return acc + Number(cur.amount);
            }, 0);
        }

        set details(value) {
            this._details = (value || []).map(val => new InvoiceProductDetail2({...val}, this));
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
                buy_contract_product2_id: this.buy_contract_product2_id,
                pi_number: this.pi_number,
                pi_date: this._pi_date,
                product_id: this.product_id,
                product_name: this.product_name,
                model_id: this.model_id,
                model_name: this.model_name,
                unit_id: this.unit_id,
                qty: this.qty,
                all_barcodes: this.all_barcodes,
                total_amount: this.total_amount,
                details: this.details.map(val => val.submit_data)
            }
        }

        get rowspan() {
            return this.details.length + 2;
        }
    }
</script>
