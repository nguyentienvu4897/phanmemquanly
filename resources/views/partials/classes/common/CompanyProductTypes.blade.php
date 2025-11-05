<script>
    class CompanyProductTypes {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }
        get coefficient() {
            return this._coefficient || 0;
        }

        set coefficient(value) {
            this._coefficient = value;
        }

        get submit_data() {
            return {
				product_type_id: this.value,
                name: this.name || 0,
                coefficient: this.coefficient || 0,
            }
        }
    }
</script>
