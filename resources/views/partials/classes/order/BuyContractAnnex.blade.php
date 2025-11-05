<script>
    class BuyContractAnnex {
        constructor(form) {
        	this.no_set = ['created_at'];
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                if (form.created_at) this._created_at = form.created_at;
                this.products = this.summary_annex.products;
            }
        }

        get created_at() {
            if (!this._created_at) return moment().format("DD/MM/YYYY");
            return moment(this._created_at, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set created_at(value) {
            if (!value) return this._created_at = null;
            this._created_at = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).filter(val => val.total_qty != val.contract_qty).map(val => new BuyContractAnnexProduct(val));
        }

        get sum_addition() {
            return this.products.reduce((acc, cur) => {
                if (cur.price_change > 0) acc += cur.price_change;
                return acc;
            }, 0)
        }

        get sum_reduction() {
            return this.products.reduce((acc, cur) => {
                if (cur.price_change < 0) acc += cur.price_change;
                return acc;
            }, 0)
        }

        get submit_data() {
            return {
                approver_id: this.approver ? this.approver.id : null,
                term: this.term
            };
        }
    }
</script>
