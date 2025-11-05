<script>
    class InlandOrderSummaryNewProductDetail {
        constructor(obj, parent) {
            this.parent = parent;
        	this.no_set = ['qty', 'adjusted_qty'];
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
            }
            this.expand = true;
        }

        get adjusted_qty() {
            return this.customers.reduce((acc, cur) => {
                return acc + Number(cur.adjusted_qty);
            }, 0);
        }

        get qty () {
            return this.customers.reduce((acc, cur) => {
                return acc + Number(cur.qty);
            }, 0);
        }

        // get reduction() {
        //     return this.customers.reduce((acc, cur) => {
        //         return acc + (cur.reduction || 0);
        //     }, 0);
        // }

        set customers(value) {
            this._customers = (value || []).map(val => new InlandOrderSummaryNewCustomerDetail(val, this));
        }

        get customers() {
            return this._customers || [];
        }

        get is_valid() {
            return this.qty >= 0;
        }

        get submit_data() {
            return {
                inland_order_request_new_id: this.order_request.id,
                adjusted_qty: this.adjusted_qty,
                qty: this.qty,
                customers: this.customers.map(val => val.submit_data)
            }
        }

        get supplier_rowspan() {
            return this.customers.length + 1;
        }
    }
</script>
