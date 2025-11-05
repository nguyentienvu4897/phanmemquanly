
<script>
    class CommodityMarketTypeCompanyReport {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }
        set customer_number(value) {
            this._customer_number = value;
        }

        get customer_number() {
            return this._customer_number ? roundNumber(Number(this._customer_number)).toLocaleString('en') : '-';
        }

        set quotation_price(value) {
            this._quotation_price = value;
        }

        get quotation_price() {
            return this._quotation_price ? roundNumber(Number(this._quotation_price)).toLocaleString('en') : '-';
        }

        set quotation_quantity(value) {
            this._quotation_quantity = value;
        }

        get quotation_quantity() {
            return this._quotation_quantity ? roundNumber(Number(this._quotation_quantity)).toLocaleString('en') : '-';
        }

        get department() {
            return this._department || [];
        }

        set department(value) {
            this._department = (value || []).map(val => new CommodityMarketTypeDepartmentReport(val, this));
        }
    }
</script>
