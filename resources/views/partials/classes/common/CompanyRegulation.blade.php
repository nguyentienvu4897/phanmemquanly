@include('partials.classes.common.CompanyPriceTypes')
@include('partials.classes.common.CompanyProductTypes')
<script>
    class CompanyRegulation {
        constructor(object, price_types, product_types) {
			this.no_set = ['price_types', 'product_types'];
            if (object) {
                for (let key in object) {
                    if (key == 'price_types') {
                        if (object[key].length) {
                            console.log(object)
                            this.price_types = object[key];
                            if(!object[key].find(val => val.id == 99)) {
                                this.price_types.push(new CompanyPriceTypes({id: 99, name: 'Giá dịch vụ'}, this));
                            }
                        } else {
                            this.price_types = price_types
                        }
                        console.log(this.price_types)
                    }
                    if (key == 'product_types') {
                        if (object[key].length) {
                            this.product_types = object[key];
                        } else {
                            this.product_types = product_types
                        }
                    }
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                if (!this.prepick_contract_types) {
                    this.prepick_contract_types = CONTRACT_TYPES;
                }
            }
            if (!this.rule_commissions || this.rule_commissions.length == 0) {
                this.rule_commissions = RULE_COMMISSIONS;
            }
        }

        set prepick_other_value (value) {
            this._prepick_other_value = value ? parseNumberString(value) : 0;
        }

        get prepick_other_value () {
            return this._prepick_other_value ? roundNumber(this._prepick_other_value).toLocaleString('en') : 0;
        }

        set borrow_limit_value (value) {
            this._borrow_limit_value = value ? parseNumberString(value) : 0;
        }

        get borrow_limit_value () {
            return this._borrow_limit_value ? roundNumber(this._borrow_limit_value).toLocaleString('en') : 0;
        }

        get work_price() {
            return this._work_price ? this._work_price.toLocaleString('en') : '';
        }

        set work_price(value) {
            this._work_price = parseNumberString(value);
        }

        get work_bond() {
            return this._work_bond ? this._work_bond.toLocaleString('en') : '';
        }

        set work_bond(value) {
            this._work_bond = parseNumberString(value);
        }

        get pay_value_order() {
            return this._pay_value_order ? this._pay_value_order.toLocaleString('en') : '';
        }

        set pay_value_order(value) {
            this._pay_value_order = parseNumberString(value);
        }

        set limit_export_debt_employee (value) {
            this._limit_export_debt_employee = value ? parseNumberString(value) : 0;
        }

        get limit_export_debt_employee () {
            return this._limit_export_debt_employee ? roundNumber(this._limit_export_debt_employee).toLocaleString('en') : 0;
        }

        set adjust_odd_balance (value) {
            this._adjust_odd_balance = value ? parseNumberString(value) : 0;
        }

        get adjust_odd_balance () {
            return this._adjust_odd_balance ? roundNumber(this._adjust_odd_balance).toLocaleString('en') : 0;
        }

        get company_pay_km() {
            return this._company_pay_km;
        }

        set company_pay_km(value) {
            this._company_pay_km = Number(value);
        }

        get coefficient_price_service() {
            return this._coefficient_price_service;
        }

        set coefficient_price_service(value) {
            this._coefficient_price_service = value;
        }

        get coefficient_price_service_outsource() {
            return this._coefficient_price_service_outsource;
        }

        set coefficient_price_service_outsource(value) {
            this._coefficient_price_service_outsource = value;
        }

        get per_discount_service() {
            return this._per_discount_service;
        }

        set per_discount_service(value) {
            this._per_discount_service = value;
        }

        get department_main_commissions_percent() {
            return this._department_main_commissions_percent;
        }

        set department_main_commissions_percent(value) {
            this._department_main_commissions_percent = value;
        }

        get departments_support_commissions_percent() {
            return this._departments_support_commissions_percent;
        }

        set departments_support_commissions_percent(value) {
            this._departments_support_commissions_percent = value;
        }

        get overdue_date_max_customer() {
            return this._overdue_date_max_customer;
        }

        set overdue_date_max_customer(value) {
            this._overdue_date_max_customer = value;
        }

        get per_discount_prod_service() {
            return this._per_discount_prod_service;
        }

        set per_discount_prod_service(value) {
            this._per_discount_prod_service = value;
        }

        get overdue_date_max_agency() {
            return this._overdue_date_max_agency;
        }

        set overdue_date_max_agency(value) {
            this._overdue_date_max_agency = value;
        }

        get overdue_date_max_service() {
            return this._overdue_date_max_service;
        }

        set overdue_date_max_service(value) {
            this._overdue_date_max_service = value;
        }

        get overdue_date_export_direct() {
            return this._overdue_date_export_direct;
        }

        set overdue_date_export_direct(value) {
            this._overdue_date_export_direct = value;
        }

        get minimum_stipulation_effect_contract() {
            return this._minimum_stipulation_effect_contract;
        }

        set minimum_stipulation_effect_contract(value) {
            this._minimum_stipulation_effect_contract = value;
        }

        get warning_product_delivery() {
            return this._warning_product_delivery;
        }

        set warning_product_delivery(value) {
            this._warning_product_delivery = value;
        }

        set price_types(value) {
            this._price_types = (value || []).map(val => new CompanyPriceTypes(val, this));
        }

        get price_types() {
            return this._price_types;
        }

        get product_types() {
            return this._product_types;
        }

        set product_types(value) {
            this._product_types = (value || []).map(val => new CompanyProductTypes(val, this));
        }

        get interval_customer_care() {
            return this._interval_customer_care || [];
        }

        set interval_customer_care(value) {
            this._interval_customer_care = (value || []).map(val => new CompanyInterValCustomerCare(val, this));
        }

        addConfigIntervalCustomerCare() {
            if (!this._interval_customer_care) this._interval_customer_care = [];
            this._interval_customer_care.push(new CompanyInterValCustomerCare({}, this));
        }

        removeConfigIntervalCustomerCare(index) {
            this._interval_customer_care.splice(index, 1);
        }

        get submit_data() {
            return {
                work_price: this._work_price || '',
                work_bond: this._work_bond || '',
                coefficient_price_service: this._coefficient_price_service,
                coefficient_price_service_outsource: this._coefficient_price_service_outsource,
                per_discount_service: this._per_discount_service,
                department_main_commissions_percent: this._department_main_commissions_percent,
                departments_support_commissions_percent: this._departments_support_commissions_percent,
                pay_value_order: this._pay_value_order || '',
                limit_export_debt_employee: this._limit_export_debt_employee,
                adjust_odd_balance: this._adjust_odd_balance,
                overdue_date_max_customer: this._overdue_date_max_customer,
                overdue_date_max_agency: this._overdue_date_max_agency,
                per_discount_prod_service: this._per_discount_prod_service,
                overdue_date_max_service: this._overdue_date_max_service,
                minimum_stipulation_effect_contract: this._minimum_stipulation_effect_contract,
                company_pay_km: this._company_pay_km,
                warning_due_date: this.warning_due_date,
                price_types: this.price_types.map(val => val.submit_data),
                product_types: this.product_types.map(val => val.submit_data),
                rule_commissions: this.rule_commissions,
                prepick_contract_types: this.prepick_contract_types,
                prepick_other_value: this._prepick_other_value || 0,
                borrow_limit_value: this._borrow_limit_value || 0,
                overdue_date_max: this._overdue_date_max || 0,
                overdue_date_export_direct: this._overdue_date_export_direct,
                interest_rate: this.interest_rate || 0,
                number_product_custom_declaration: this.number_product_custom_declaration || 0,
                interval_customer_care: this.interval_customer_care.map(val => val.submit_data),
                warning_product_delivery: this.warning_product_delivery || 0
            }
        }
    }
</script>
