<script>
    class BusinessTargetForEmployeeTab {
        constructor(form, parent) {
			this.no_set = ['created_at'];
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get rowspan() {
            return this.province.length + 1;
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

        get province() {
            return this._province || [];
        }

        set province(value) {
            this._province = (value || []).map(val => new BusinessTargetForProvinceTab(val, this))
        }


    }
</script>
