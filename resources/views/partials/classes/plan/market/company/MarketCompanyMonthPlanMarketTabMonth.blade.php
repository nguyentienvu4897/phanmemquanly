<script>
    class MarketCompanyMonthPlanMarketTabMonth {
        constructor(form, parent) {
			this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                }
            }
        }

        get month() {
            return this._month;
        }

        set month(value) {
            this._month = Number(value || 0);
        }

        get department_ids() {
            return this._department_ids || [];
        }

        set department_ids(value) {
            if (value) {
                let dataArray = Object.values(value);
                    this._department_ids = dataArray.map(val => new MarketCompanyEmployeePlanMarketTab(val, this));
            }
        }

        get provinces() {
            return this._provinces || [];
        }

        set provinces(value) {
            if (value) {
                let dataArray = Object.values(value);
                this._provinces = dataArray.map(val => new MarketCompanyDepartmentPlanMarketTabMonth(val, this));
            }
        }

        get NumberCustomer() {
            return this.customer_names && this.customer_names.length
                ? roundNumber(this.customer_names.length).toLocaleString('en')
                : '0';
        }

        set product_order_quantity (value) {
            this._product_order_quantity = value ? parseNumberString(value) : 0;
        }

        get product_order_quantity () {
            return this._product_order_quantity ? roundNumber(this._product_order_quantity).toLocaleString('en') : 0;
        }

        set product_order_quantity_value (value) {
            this._product_order_quantity_value = value ? parseNumberString(value) : 0;
        }

        get product_order_quantity_value () {
            return this._product_order_quantity_value ? roundNumber(this._product_order_quantity_value).toLocaleString('en') : 0;
        }

        set service_order_quantity (value) {
            this._service_order_quantity = value ? parseNumberString(value) : 0;
        }

        get service_order_quantity () {
            return this._service_order_quantity ? roundNumber(this._service_order_quantity).toLocaleString('en') : 0;
        }

        set service_order_quantity_value (value) {
            this._service_order_quantity_value = value ? parseNumberString(value) : 0;
        }

        get service_order_quantity_value () {
            return this._service_order_quantity_value ? roundNumber(this._service_order_quantity_value).toLocaleString('en') : 0;
        }

        set total_order_quantity (value) {
            this._total_order_quantity = value ? parseNumberString(value) : 0;
        }

        get total_order_quantity () {
            return this._total_order_quantity ? roundNumber(this._total_order_quantity).toLocaleString('en') : 0;
        }

        set total_order_quantity_value (value) {
            this._total_order_quantity_value = value ? parseNumberString(value) : 0;
        }

        get total_order_quantity_value () {
            return this._total_order_quantity_value ? roundNumber(this._total_order_quantity_value).toLocaleString('en') : 0;
        }
    }
</script>
