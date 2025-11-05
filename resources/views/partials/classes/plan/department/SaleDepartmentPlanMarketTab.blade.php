<script>
    class SaleDepartmentPlanMarketTab {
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
                    this._months = dataArray.map(val => new SaleDepartmentMonthPlanMarketTab(val, this));
            }
            else this._months = [];
        }

        get months() {
            return this._months || [];
        }

        get NumberCustomer() {
            return roundNumber(this.totals.customer_names.length).toLocaleString('en') || 0;
        }

        get order_quantity () {
            return this.totals.order_quantity ? roundNumber(this.totals.order_quantity).toLocaleString('en') : 0;
        }

        get order_quantity_value () {
            return this.totals.order_quantity_value ? roundNumber(this.totals.order_quantity_value).toLocaleString('en') : 0;
        }

        get standard_sale () {
            return this.totals.standard_sale ? roundNumber(this.totals.standard_sale).toLocaleString('en') : 0;
        }

        get service_quantity () {
            return this.totals.service_quantity ? roundNumber(this.totals.service_quantity).toLocaleString('en') : 0;
        }

        get service_quantity_value () {
            return this.totals.service_quantity_value ? roundNumber(this.totals.service_quantity_value).toLocaleString('en') : 0;
        }

        get service_standard_sale () {
            return this.totals.service_standard_sale ? roundNumber(this.totals.service_standard_sale).toLocaleString('en') : 0;
        }

        get total_quantity () {
            return this.totals.total_quantity ? roundNumber(this.totals.total_quantity).toLocaleString('en') : 0;
        }

        get total_contract_value () {
            return this.totals.total_contract_value ? roundNumber(this.totals.total_contract_value).toLocaleString('en') : 0;
        }

        get total_standard_value () {
            return this.totals.total_standard_value ? roundNumber(this.totals.total_standard_value).toLocaleString('en') : 0;
        }

        get productNumberCustomer() {
            return roundNumber(this.totals.product_customer_names.length).toLocaleString('en') || 0;
        }

        get serviceNumberCustomer() {
            return roundNumber(this.totals.service_customer_names.length).toLocaleString('en') || 0;
        }

        get totalNumberCustomer() {
            return roundNumber(this.totals.total_customer_names.length).toLocaleString('en') || 0;
        }

        get manufacturerNumberCustomer() {
            return roundNumber(this.manufacturer.manufacturer_product_customer_names.length).toLocaleString('en') || 0;
        }

        get manufacturerServiceNumberCustomer() {
            return roundNumber(this.manufacturer.manufacturer_service_customer_names.length).toLocaleString('en') || 0;
        }

        get diffrentNumberCustomer() {
            return roundNumber(this.diffrent.diffrent_product_customer_names.length).toLocaleString('en') || 0;
        }

        get diffrentServiceNumberCustomer() {
            return roundNumber(this.diffrent.diffrent_service_customer_names.length).toLocaleString('en') || 0;
        }

    }
</script>
