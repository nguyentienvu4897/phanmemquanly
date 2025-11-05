<script>
    class BusinessTargetForDepartmentTab {
        constructor(form, parent) {
			this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                }
            }
        }

        get employee() {
            return this._employee || [];
        }

        set employee(value) {
            this._employee = (value || []).map(val => new BusinessTargetForEmployeeTab(val, this));
        }
    }
</script>
