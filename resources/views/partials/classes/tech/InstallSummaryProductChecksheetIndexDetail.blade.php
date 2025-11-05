@include('partials.classes.tech.InstallSummaryProductChecksheetIndexDetailItem')
<script>
    class InstallSummaryProductChecksheetIndexDetail extends BaseChildClass {

        get items() {
            return this._items || [];
        }

        set items(value) {
            this._items = (value || []).map(val => new InstallSummaryProductChecksheetIndexDetailItem(val, this));
        }

        get submit_data() {
            return {
                content: this.content,
                items: this.items.map(val => val.submit_data)
            }
        }
    }
</script>
