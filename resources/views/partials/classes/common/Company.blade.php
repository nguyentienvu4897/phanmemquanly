@include('partials.classes.common.CompanyPriceTypes')
<script>
    class Company {
        constructor(object) {
			this.no_set = [];
            this._price_types = price_types;
            this._product_types = PRODUCT_TYPES;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

		get code() {
			return this._code;
		}

		set code(value) {
			this._code = (value || '').toUpperCase();
		}

        get work_price() {
            return this._work_price ? this._work_price.toLocaleString('en') : '';
        }

        set work_price(value) {
            this._work_price = parseNumberString(value);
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

        get price_types() {
            return this._price_types;
        }

        get product_types() {
            return this._product_types;
        }

        get submit_data() {
            return {
                ...this,
				code: this.code,
                work_price: this._work_price || 0,
                pay_value_order: this._pay_value_order || 0,
                limit_export_debt_employee: this._limit_export_debt_employee,
                adjust_odd_balance: this._adjust_odd_balance,
                company_pay_km: this._company_pay_km,
                promo_warehouse_ids: this.promo_warehouse_ids || []
            }
        }
    }
</script>
