<script>
    class OrderSummaryProductDetail2 {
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
            this._customers = (value || []).map(val => new OrderSummaryProductCustomerDetail2(val, this));
        }

        get customers() {
            return this._customers || [];
        }

        get is_valid() {
            return this.qty >= 0;
        }

        get submit_data() {
            return {
                order_request2_id: this.order_request.id,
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
