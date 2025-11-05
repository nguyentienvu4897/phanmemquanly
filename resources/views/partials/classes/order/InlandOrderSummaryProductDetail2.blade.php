<script>
    class InlandOrderSummaryProductDetail2 {
        constructor(obj, parent = null) {
        	this.no_set = ['reduction', 'qty'];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
            }
        }

        get qty() {
            return this.customers.reduce((acc, cur) => {
                return acc + Number(cur.qty || cur.detail.adjusted_qty);
            }, 0);
        }

        get reduction() {
            return this.customers.reduce((acc, cur) => {
                return acc + (cur.reduction || 0);
            }, 0);
        }

        set customers(value) {
            this._customers = (value || []).map(val => new InlandOrderSummaryProductCustomerDetail2(val, this));
        }

        get customers() {
            return this._customers || [];
        }

        get is_valid() {
            return this.qty - this.reduction >= 0;
        }

        get submit_data() {
            return {
                inland_order_request2_id: this.order_request.id,
                reduction: this.reduction,
                customers: this.customers.map(val => val.submit_data)
            }
        }

        get supplier_rowspan() {
            return this.customers.length + 1;
        }

        get arrived_rowspan() {
            return this.customers.length + 1;
        }
    }
</script>
