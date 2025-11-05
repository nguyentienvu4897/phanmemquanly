@include('partials.classes.accounting.ClosingEntryDetail')
<script>
    class ClosingEntry extends BaseClass {
        before() {
            this.details = [];
            this.has_invoice = '';
        }

        after(form) {}

        set to_date(value) {
            this._to_date = value;
            this.date_accounting = this.to_date;
        }

        get to_date(){
            return this._to_date;
        }

        set details(value) {
            this._details = (value || []).map(val => new ClosingEntryDetail(val, this));
        }

        get details(){
            return this._details || [];
        }

        addDetail(){
            if (!this.year) {
                toastr.warning('Chưa chọn năm')
                return;
            }
            if (!this.to_date) {
                toastr.warning('Chưa chọn tính đến ngày')
                return;
            }
            if (!this.department_id) {
                toastr.warning('Chưa chọn phòng ban')
                return;
            }
            if (isUndefined(this.has_invoice) || this.has_invoice === '') {
                toastr.warning('Chưa chọn xuất hóa đơn')
                return;
            }
            this._details.push(new ClosingEntryDetail({}, this));
        }



        removeDetail(index){
            this._details.splice(index, 1);
            setTimeout(() => {
                    $('.select2-dynamic').trigger('change');
            });
        }

        onChange()
        {
            this._details = [];
        }



        get submit_data() {
            return {
                year: this.year,
                to_date: this.to_date,
                date_accounting: this.date_accounting,
                note: this.note,
                department_id: this.department_id,
                has_invoice: this.has_invoice,
                details: this.details.map(val => val.submit_data),
            }
        }

    }
</script>
