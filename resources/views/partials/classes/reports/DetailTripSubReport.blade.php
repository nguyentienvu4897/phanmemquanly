<script>
    class DetailTripSubReport {
        constructor(form, parent) {
			this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                }
            }
        }

        set is_bulky(value) {
            this._is_bulky = value ? true : 0;
        }

        get is_bulky() {
            return this._is_bulky;
        }

        set is_company_sp(value) {
            this._is_company_sp = value ? true : 0;
        }

        get is_company_sp() {
            return this._is_company_sp;
        }
    }
</script>
