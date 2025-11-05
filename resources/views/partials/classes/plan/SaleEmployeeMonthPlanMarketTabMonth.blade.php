<script>
    class SaleEmployeeMonthPlanMarketTabMonth {
        constructor(form, parent) {
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                }
            }
        }

        get provinces() {
            return this._provinces || [];
        }

        set provinces(value) {
            if (value) {
                let dataArray = Object.values(value);
                this._provinces = dataArray.map(val => new SaleEmployeeProvincePlanMarketTabMonth (val, this));
            }else this._provinces = [];
        }

        get month() {
            return this._month;
        }

        set month(value) {
            this._month = Number(value || 0);
        }

        get employee_ids() {
            return this._employee_ids || [];
        }

        get NumberCustomer() {
            return roundNumber(this.customer_names.length).toLocaleString('en') || 0;
        }

        get productNumberCustomer() {
            return roundNumber(this.product_customer_names.length).toLocaleString('en') || 0;
        }

        get serviceNumberCustomer() {
            return roundNumber(this.service_customer_names.length).toLocaleString('en') || 0;
        }

        get totalNumberCustomer() {
            return roundNumber(this.total_customer_names.length).toLocaleString('en') || 0;
        }

        get manufacturerNumberCustomer() {
            return roundNumber(this.manufacturer_product_customer_names.length).toLocaleString('en') || 0;
        }

        get manufacturerServiceNumberCustomer() {
            return roundNumber(this.manufacturer_service_customer_names.length).toLocaleString('en') || 0;
        }

        get diffrentNumberCustomer() {
            return roundNumber(this.diffrent_product_customer_names.length).toLocaleString('en') || 0;
        }

        get diffrentServiceNumberCustomer() {
            return roundNumber(this.diffrent_service_customer_names.length).toLocaleString('en') || 0;
        }

        set order_quantity(value) {
            this._order_quantity = value ? parseNumberString(value) : 0;
        }

        get order_quantity() {
            return this._order_quantity ? roundNumber(this._order_quantity).toLocaleString('en') : '';
        }

        set order_quantity_value(value) {
            this._order_quantity_value = value ? parseNumberString(value) : 0;
        }

        get order_quantity_value() {
            return this._order_quantity_value ? roundNumber(this._order_quantity_value).toLocaleString('en') : '';
        }

        set standard_sale(value) {
            this._standard_sale = value ? parseNumberString(value) : 0;
        }

        get standard_sale() {
            return this._standard_sale ? roundNumber(this._standard_sale).toLocaleString('en') : '';
        }

        set service_quantity(value) {
            this._service_quantity = value ? parseNumberString(value) : 0;
        }

        get service_quantity() {
            return this._service_quantity ? roundNumber(this._service_quantity).toLocaleString('en') : '';
        }

        set service_quantity_value(value) {
            this._service_quantity_value = value ? parseNumberString(value) : 0;
        }

        get service_quantity_value() {
            return this._service_quantity_value ? roundNumber(this._service_quantity_value).toLocaleString('en') :
                '';
        }

        set service_standard_sale(value) {
            this._service_standard_sale = value ? parseNumberString(value) : 0;
        }

        get service_standard_sale() {
            return this._service_standard_sale ? roundNumber(this._service_standard_sale).toLocaleString('en') : '';
        }

        set settlement_standard_value(value) {
            this._settlement_standard_value = value ? parseNumberString(value) : 0;
        }

        get settlement_standard_value() {
            return this._settlement_standard_value ? roundNumber(this._settlement_standard_value).toLocaleString(
                'en') : '';
        }
    }
</script>