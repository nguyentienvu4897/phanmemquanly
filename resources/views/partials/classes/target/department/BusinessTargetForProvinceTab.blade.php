<script>
    class BusinessTargetForProvinceTab {
        constructor(form, parent) {
			this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                }
            }
        }

        get name() {
            return this._name;
        }

        set name(value) {
            this._name = value;
        }

        get total_value() {
            return this._total_value ?  roundNumber(this._total_value).toLocaleString('en') : '';
        }

        set total_value(value) {
            this._total_value = value ? parseNumberString(value) : '';
        }
    }
</script>
