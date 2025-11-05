@include('partials.classes.tech.InstallSummaryProductChecksheetIndexDetail')
<script>
    class InstallSummaryProductChecksheetIndex extends BaseChildClass {
        constructor(form, parent) {
            super(form, parent);
        }

        before(form) {
            this.no_set = 'checked_date';
        }

        get details() {
            return this._details || [];
        }

        set details(value) {
            this._details = (value || []).map(val => new InstallSummaryProductChecksheetIndexDetail(val, this));
        }

        get checked_date() {
            return dateGetter(this._checked_date);
        }

        set checked_date(value) {
            this._checked_date = dateSetter(value);
        }

        get submit_data() {
            return {
                checked_date: this._checked_date,
                product_attributes: this.product_attributes,
                seri: this.seri,
                details: this.details.map(val => val.submit_data)
            }
        }
    }
</script>
