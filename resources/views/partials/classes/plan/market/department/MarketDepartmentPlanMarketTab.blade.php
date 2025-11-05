<script>
    class MarketDepartmentPlanMarketTab {
        constructor(form) {
			this.no_set = [];
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        set months(value) {
            if (value) {
                let dataArray = Object.values(value);
                    this._months = dataArray.map(val => new MarketDepartmentMonthPlanMarketTab(val, this));
            }
            else this._months = [];
        }

        get months() {
            return this._months || [];
        }

        get NumberCustomer() {
            return roundNumber(this.totals.customer_names.length).toLocaleString('en') || 0;
        }

        get product_order_quantity () {
            return this.totals.product_order_quantity ? roundNumber(this.totals.product_order_quantity).toLocaleString('en') : 0;
        }

        get product_order_quantity_value () {
            return this.totals.product_order_quantity_value ? roundNumber(this.totals.product_order_quantity_value).toLocaleString('en') : 0;
        }

        get service_order_quantity () {
            return this.totals.service_order_quantity ? roundNumber(this.totals.service_order_quantity).toLocaleString('en') : 0;
        }

        get service_order_quantity_value () {
            return this.totals.service_order_quantity_value ? roundNumber(this.totals.service_order_quantity_value).toLocaleString('en') : 0;
        }

        get total_order_quantity () {
            return this.totals.total_order_quantity ? roundNumber(this.totals.total_order_quantity).toLocaleString('en') : 0;
        }

        get total_order_quantity_value () {
            return this.totals.total_order_quantity_value ? roundNumber(this.totals.total_order_quantity_value).toLocaleString('en') : 0;
        }
    }
</script>
