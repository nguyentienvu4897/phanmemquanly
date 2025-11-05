<script>
    class AccountingPrepickCancelDetail {
        constructor(object) {
            this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            // if (!this.unit_id) this.unit_id = this.units[0].unit_id;
            // this.qty = this.qty || 0;
            if (!this._customers) this._customers = [new AccountingPrepickCancelDetailCustomer({}, this)];

        }

        get customers() {
            return this._customers || [];
        }

        set customers(value) {
            this._customers = (value || []).map(val => new AccountingPrepickCancelDetailCustomer(val));
        }

        addCustomer = () => {
            this._customers.push(new AccountingPrepickCancelDetailCustomer({}, this));
        }

        removeCustomer = (index) => {
            this._customers.splice(index, 1);
        }

        get rowspan () {
            return this._customers.length + 1;
        }


        get is_valid() {
            return !this.customers.find(val => !val.is_valid);
        }

        get can_submit() {
            return this.customers.find(val => val.qty > 0) && this.is_valid;
        }

        get submit_data() {
            return {
                id: this.id || null,
                product_id: this.product_id,
                customers: this.customers.map(val => val.submit_data),
            }
        }
    }
</script>
