<script>
    class TransferProductAllocationProduct {
        constructor(product, parent) {
			this.no_set = [];
            this.parent = parent;
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
            }
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get allocated_qty() {
            return this.requests.reduce((acc, cur) => {
                return acc + Number(cur.allocated);
            }, 0);
        }

        get is_complete() {
            return !this.requests.find(val => !val.is_complete);
        }

        get can_submit() {
            return this.qty == this.allocated_qty || !this.requests.find(val => !val.can_submit);
        }

        get rowspan() {
            return this.requests.length * 2 + 1;
        }

        set requests(value) {
            this._requests = (value || []).map(val => new TransferProductAllocationProductRequest(val, this));
        }

        get requests() {
            return this._requests || [];
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                unit_id: this.unit_id,
                requests: this.requests.map(val => val.submit_data)
            }
        }
    }
</script>
