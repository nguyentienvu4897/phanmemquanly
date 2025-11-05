<script>
    class SaleDepartmentMonthPlanMarketTabMonth {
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

        get provinces() {
            return this._provinces || [];
        }

        set provinces(value) {
            if (value) {
                let dataArray = Object.values(value);
                this._provinces = dataArray.map(val => new SaleDepartmentProvincesPlanMarketTabMonth(val, this));
            }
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

        set order_quantity (value) {
            this._order_quantity = value ? parseNumberString(value) : 0;
        }

        get order_quantity () {
            return this._order_quantity ? roundNumber(this._order_quantity).toLocaleString('en') : 0;
        }

        set order_quantity_value (value) {
            this._order_quantity_value = value ? parseNumberString(value) : 0;
        }

        get order_quantity_value () {
            return this._order_quantity_value ? roundNumber(this._order_quantity_value).toLocaleString('en') : 0;
        }

        set standard_sale (value) {
            this._standard_sale = value ? parseNumberString(value) : 0;
        }

        get standard_sale () {
            return this._standard_sale ? roundNumber(this._standard_sale).toLocaleString('en') : 0;
        }

        set service_quantity (value) {
            this._service_quantity = value ? parseNumberString(value) : 0;
        }

        get service_quantity () {
            return this._service_quantity ? roundNumber(this._service_quantity).toLocaleString('en') : 0;
        }

        set service_quantity_value (value) {
            this._service_quantity_value = value ? parseNumberString(value) : 0;
        }

        get service_quantity_value () {
            return this._service_quantity_value ? roundNumber(this._service_quantity_value).toLocaleString('en') : 0;
        }

        set service_standard_sale (value) {
            this._service_standard_sale = value ? parseNumberString(value) : 0;
        }

        get service_standard_sale () {
            return this._service_standard_sale ? roundNumber(this._service_standard_sale).toLocaleString('en') : 0;
        }
        set total_quantity (value) {
            this._total_quantity = value ? parseNumberString(value) : 0;
        }

        get total_quantity () {
            return this._total_quantity ? roundNumber(this._total_quantity).toLocaleString('en') : 0;
        }

        set total_contract_value (value) {
            this._total_contract_value = value ? parseNumberString(value) : 0;
        }

        get total_contract_value () {
            return this._total_contract_value ? roundNumber(this._total_contract_value).toLocaleString('en') : 0;
        }

        set total_standard_value (value) {
            this._total_standard_value = value ? parseNumberString(value) : 0;
        }

        get total_standard_value () {
            return this._total_standard_value ? roundNumber(this._total_standard_value).toLocaleString('en') : 0;
        }

        get cacularProductNumberCustomer() {
            let num = this.provinces.reduce((acc, cur) => {
                return acc + roundNumber(cur.productNumberCustomer || 0);
            }, 0);
            return num ? num.toLocaleString('en') : '-';
        }

        get cacularServiceNumberCustomer() {
            let num = this.provinces.reduce((acc, cur) => {
                return acc + roundNumber(cur.serviceNumberCustomer || 0);
            }, 0);
            return num ? num.toLocaleString('en') : '-';
        }

        get cacularTotalNumberCustomer() {
            let num = this.provinces.reduce((acc, cur) => {
                return acc + roundNumber(cur.totalNumberCustomer || 0);
            }, 0);
            return num ? num.toLocaleString('en') : '-';
        }

        get cacularManufacturerNumberCustomer() {
            let num = this.provinces.reduce((acc, cur) => {
                return acc + roundNumber(cur.manufacturerNumberCustomer || 0);
            }, 0);
            return num ? num.toLocaleString('en') : '-';
        }

        get cacularManufacturerServiceNumberCustomer() {
            let num = this.provinces.reduce((acc, cur) => {
                return acc + roundNumber(cur.manufacturerServiceNumberCustomer || 0);
            }, 0);
            return num ? num.toLocaleString('en') : '-';
        }

        get cacularDiffrentNumberCustomer() {
            let num = this.provinces.reduce((acc, cur) => {
                return acc + roundNumber(cur.diffrentNumberCustomer || 0);
            }, 0);
            return num ? num.toLocaleString('en') : '-';
        }

        get cacularDiffrentServiceNumberCustomer() {
            let num = this.provinces.reduce((acc, cur) => {
                return acc + roundNumber(cur.diffrentServiceNumberCustomer || 0);
            }, 0);
            return num ? num.toLocaleString('en') : '-';
        }
    }
</script>