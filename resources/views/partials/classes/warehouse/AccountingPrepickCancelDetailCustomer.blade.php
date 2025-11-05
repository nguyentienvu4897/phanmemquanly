<script>
    class AccountingPrepickCancelDetailCustomer extends BaseChildClass {
        constructor(object, parent) {
            super(object, parent);
            this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }

            if (!this.unit_id) this.unit_id = this.parent.units[0].unit_id;
            this.qty = this.qty || 0;
        }

        before(form) {

        }

        after(form) {
        }

        get customer_id () {
           return this._customer_id;
        }

        set customer_id (val) {
            this._customer_id = val
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._qty = value;
        }

        get is_valid() {
            return this.qty <= this.prepick_qty && this.parent.customers.filter(val => val.customer_id == this.customer_id).length == 1;
        }

        get submit_data() {
            return {
                id: this.id || null,
                product_id: this.parent.product_id,
                customer_id: this.customer_id,
                unit_id: this.unit_id,
                qty: this.qty,
            }
        }
    }
</script>
