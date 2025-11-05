<script>
    class InstallSummaryOtherCost extends BaseChildClassWithFile {

        before(form) {
            this.no_set = ['created_date'];
            this.qty = 1;
        }

        after(form) {
            this._created_date = form.created_date;
        }

        get created_date() {
            return dateGetter(this._created_date);
        }

        set created_date(value) {
            this._created_date = dateSetter(value);
        }

        get price() {
            return this._price ? this._price.toLocaleString('en') : 0;
        }

        set price(value) {
            this._price = roundNumber(parseNumberString(value), 2);
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get total_price() {
            return (this._price || 0) * this.qty;
        }

        get submit_data() {
            return {
                id: this.id,
                employee_id: this.employee_id,
                cost_id: this.cost_id,
                price: this._price || 0,
                qty: this.qty,
                note: this.note,
                created_date: this._created_date,
                delete_attachments: this.delete_attachments,
				attachments: (this.addition_attachments || []).map(val => val.submit_data)
            }
        }
    }
</script>
