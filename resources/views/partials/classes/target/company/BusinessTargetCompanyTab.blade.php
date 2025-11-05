<script>
    class BusinessTargetCompanyTab {
        constructor(form) {
			this.no_set = ['created_at'];
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get department() {
            return this._department || [];
        }

        set department(value) {
            this._department = (value || []).map(val => new BusinessTargetDepartmentGroupTab(val, this))
        }

        get province() {
            return this._province || [];
        }

        set province(value) {
            if (value) this._province = value.map(val => new BusinessTargetProvinceTab(val, this));
            else this._province = [];
        }
    }
</script>
