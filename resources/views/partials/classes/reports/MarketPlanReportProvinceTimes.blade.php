
<script>
    class MarketPlanReportProvinceTimes {
        constructor(object) {
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        set number_customer(value) {
            this._number_customer = parseInt(value);
        }

         get number_customer() {
            return this._number_customer ? roundNumber(Number(this._number_customer)).toLocaleString('en') : '-';
        }

        set number_quotation(value) {
            this._number_quotation = parseInt(value);
        }

         get number_quotation() {
            return this._number_quotation ? roundNumber(Number(this._number_quotation)).toLocaleString('en') : '-';
        }

        set total_after_vat(value) {
            this._total_after_vat = parseInt(value);
        }

         get total_after_vat() {
            return this._total_after_vat ? roundNumber(Number(this._total_after_vat)).toLocaleString('en') : '-';
        }

        set c_number_customer(value) {
            this._c_number_customer = parseInt(value);
        }

         get c_number_customer() {
            return this._c_number_customer ? roundNumber(Number(this._c_number_customer)).toLocaleString('en') : '-';
        }

        set c_number_quotation(value) {
            this._c_number_quotation = parseInt(value);
        }

         get c_number_quotation() {
            return this._c_number_quotation ? roundNumber(Number(this._c_number_quotation)).toLocaleString('en') : '-';
        }

        set c_total_after_vat(value) {
            this._c_total_after_vat = parseInt(value);
        }

         get c_total_after_vat() {
            return this._c_total_after_vat ? roundNumber(Number(this._c_total_after_vat)).toLocaleString('en') : '-';
        }

        set number_customer_diff(value) {
            this._number_customer_diff = parseInt(value);
        }

         get number_customer_diff() {
            return this._number_customer_diff ? roundNumber(Number(this._number_customer_diff)).toLocaleString('en') : '-';
        }

        set number_quotation_diff(value) {
            this._number_quotation_diff = parseInt(value);
        }

         get number_quotation_diff() {
            return this._number_quotation_diff ? roundNumber(Number(this._number_quotation_diff)).toLocaleString('en') : '-';
        }

        set total_after_vat_diff(value) {
            this._total_after_vat_diff = parseInt(value);
        }

         get total_after_vat_diff() {
            return this._total_after_vat_diff ? roundNumber(Number(this._total_after_vat_diff)).toLocaleString('en') : '-';
        }


    }
</script>
