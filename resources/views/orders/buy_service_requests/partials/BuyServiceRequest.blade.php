
<script>
    class BuyServiceRequest extends BaseClass {
        before(form) {
            this.no_set = ['summary', 'amount', 'created_at'];
            this._details = [];
        }

        after(form) {
            if (form.created_at) this._created_at = form.created_at;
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


        set details(value) {
            this._details = (value || []).map(val => new BuyServiceRequestDetail(val, this));
        }

        get details() {
            return this._details || [];
        }

        addDetail(product) {
            this.details.push(new BuyServiceRequestDetail(product, this));

        }


        removeDetail(index) {
            this.details.splice(index, 1);
        }

        set vat_percent (value) {
            if (value > 100) value = 100;
            this._vat_percent = value;
        }

        get vat_percent () {
            return this._vat_percent || 0;
        }

        get summary () {
            let amount = (this._details || []).reduce((acc, cur) => {
                return acc + Number(cur.amount || 0);
            }, 0);

            let amount_approve = (this._details || []).reduce((acc, cur) => {
                return acc + Number(cur.amount_approve || 0);
            }, 0);

            let vat_cost = (this.vat_percent || 0) * amount / 100;
            let vat_cost_approve = (this.vat_percent || 0) * amount_approve / 100;

            let amount_after_vat = amount + vat_cost;
            let amount_approve_after_vat = amount_approve + vat_cost_approve;

            return {
                vat_cost: vat_cost,
                vat_cost_approve: vat_cost_approve,
                amount: amount,
                amount_after_vat: amount_after_vat,
                amount_approve: amount_approve,
                amount_approve_after_vat: amount_approve_after_vat,
            }
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get submit_data() {
            return {
                note: this.note,
                summary: this.summary,
                vat_percent: this.vat_percent || 0,
                details: this.details.map(product => product.submit_data),
            }
        }

    }
</script>
