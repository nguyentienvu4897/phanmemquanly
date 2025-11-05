
<script>
    class CommodityMarketTypeReport {
        constructor(object) {
			this.no_set = [];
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

        get company() {
            return this._company || [];
        }

        set company(value) {
            this._company = (value || []).map(val => new CommodityMarketTypeCompanyReport(val, this));
        }

        get province() {
            return this._province || [];
        }

        set province(value) {
            this._province = (value || []).map(val => new CommodityMarketTypeProvinceReport(val, this));
        }

        get customer_group() {
            return this._customer_group || [];
        }

        set customer_group(value) {
            this._customer_group = (value || []).map(val => new CommodityMarketTypeGroupReport(val, this));
        }
    }
</script>
