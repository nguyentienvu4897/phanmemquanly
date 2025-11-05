<script>
    class CompanyInterValCustomerCare {
        constructor(object, parent) {
            this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }
        get month() {
            return this._month || 0;
        }

        set month(value) {
            this._month = Number(value);
        }

        get submit_data() {
            return {
                month: this.month || 0,
            }
        }
    }
</script>
