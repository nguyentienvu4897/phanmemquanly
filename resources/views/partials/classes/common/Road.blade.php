<script>
    class Road {
        constructor(form) {
			this.no_set = [];
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this.is_urban = !!Number(form.is_urban);
            }
        }

        get km() {
            return this._km;
        }

        set km(value) {
            value = Number(value);
            this._km = value;
        }

        get submit_data() {
            return {
                ...this,
                km: this._km,
                is_urban: !!this.is_urban,
            }
        }
    }
</script>
