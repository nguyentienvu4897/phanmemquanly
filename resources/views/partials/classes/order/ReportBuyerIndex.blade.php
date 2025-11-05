<script>
    class ReportBuyerIndex {
        constructor(object) {
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get to_date() {
            if (!this._to_date) return '';
            return moment(this._to_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set to_date(value) {
            if (!value) return this._to_date = null;
            this._to_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get from_date() {
            if (!this._from_date) return '';
            return moment(this._from_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set from_date(value) {
            if (!value) return this._from_date = null;
            this._from_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get submit_data() {
            return {
                from_date: this._from_date,
                to_date: this._to_date,
                order_code: this.order_code,
                created_by_id: this.created_by_id,
                department_id: this.department_id,
                aprrove_id: this.aprrove_id,
                aprrove_id: this.aprrove_id,
                product_id: this.product ? this.product.id : null
            }
        }
    }
</script>
