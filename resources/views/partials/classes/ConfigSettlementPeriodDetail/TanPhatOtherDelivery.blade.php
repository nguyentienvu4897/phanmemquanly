<script>
    class TanPhatOtherDelivery {
        constructor(object) {
			this.companies = @json(\App\Model\Common\Company::getForSelect());
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get driver_salary() {
            return this._driver_salary ? this._driver_salary.toLocaleString('en') : 0;
        }
        set driver_salary(value) {
            value = parseNumberString(value);
            this._driver_salary = value;
        }

        get fuel() {
            return this._fuel || 0;
        }
        set fuel(value) {
            value = parseFloat(value);
            this._fuel = value;
        }

        get depreciation() {
            return this._depreciation ? this._depreciation.toLocaleString('en') : 0;
        }
        set depreciation(value) {
            value = parseNumberString(value);
            this._depreciation = value;
        }

        get bribery_cost() {
            return this._bribery_cost ? this._bribery_cost.toLocaleString('en') : 0;
        }
        set bribery_cost(value) {
            value = parseNumberString(value);
            this._bribery_cost = value;
        }

        get submit_data() {
            return {
                company_id: this.company_id,
                driver_salary: this._driver_salary || 0,
                fuel: this._fuel || 0,
                depreciation: this._depreciation || 0,
                bribery_cost: this._bribery_cost || 0,
            }
        }

    }
</script>
