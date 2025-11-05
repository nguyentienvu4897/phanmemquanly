<script>
    class SummaryAnnexProductDetail {
        constructor(obj) {
        	this.no_set = ['reduction'];
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
            }
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._qty = value;
        }

        get contract_qty() {
            return this._contract_qty || 0;
        }

        set contract_qty(value) {
            value = Number(value);
            this._contract_qty = value;
        }

        get reduction() {
            return this.customers.reduce((acc, cur) => {
                return acc + (cur.reduction || 0);
            }, 0);
        }

        set customers(value) {
            this._customers = (value || []).map(val => new SummaryAnnexProductCustomerDetail(val));
        }

        get customers() {
            return this._customers || [];
        }

        get is_valid() {
            return this.qty - this.reduction >= 0;
        }

        get submit_data() {
            return {
                request_id: this.order_request.id,
                reduction: this.reduction,
                customers: this.customers.map(val => val.submit_data)
            }
        }
    }
</script>
