@include('partials.classes.tech.ChecksheetDetailItem')
@include('partials.classes.tech.ChecksheetDetail')
<script>
    class Checksheet {
        constructor(form) {
			this.no_set = [];
			this.all_groups = @json(\App\Model\Product\Group::getForSelect());
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get submit_data() {
            return {
                groups: this.groups,
                note: this.note,
                details: this.details.map(val => val.submit_data)
            }
        }

        get details() {
            return this._details || [];
        }

        set details(value) {
            this._details = (value || []).map(val => new ChecksheetDetail(val, this));
        }

        addDetail() {
            if (!this._details) this._details = [];
            this._details.push(new ChecksheetDetail({}, this));
        }

        removeDetail(index) {
            this._details.splice(index, 1);
        }
    }
</script>
