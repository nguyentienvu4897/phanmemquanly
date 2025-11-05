<script>

    class HandOverWork extends BaseClass {
        before(form) {
            this.no_set = ['date'];
            this._details = [];
        }

        after(form) {
            this._date = form.date ? form.date : moment().format('YYYY-MM-DD');
        }

        get date() {
            if (!this._date) return moment().format("DD/MM/YYYY");
            return moment(this._date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date(value) {
            if (!value) return this._date = null;
            this._date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }


        addDetail (type) {
            this._details.push(new HandOverWorkDetail({
                type: type,
                method: (this.reason == 1 || this.reason == 3) ? 1 : ''
            }, this));
        }

        removeDetail (type, index) {
            let recordToDelete = this._details.filter(val => val.type == type)[index]
            const oIndex = this._details.indexOf(recordToDelete);
            this._details.splice(oIndex, 1);
        }


        set details(value) {
            this._details = (value || []).map(obj => new HandOverWorkDetail(obj, this));
        }

        get details() {
            return this._details || [];
        }

        get sell_contracts () {
            return this._details.filter(val => val.type == 1);
        }

        get buy_contracts () {
            return this._details.filter(val => val.type == 2);
        }

        changeReason () {
            if (this.reason == 1 || this.reason == 3) {
                this._details.forEach(detail => {
                    detail.method = 1
                });
            }
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get submit_data() {
            return {
                date: this._date,
                reason: this.reason,
                note: this.note,
                details: this._details.map(val => val.submit_data)
            }
        }

    }
</script>
