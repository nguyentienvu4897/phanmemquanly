<script>
    class ChecksheetDetail {
        constructor(form) {
        	this.no_set = [];
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get submit_data() {
            return {
                content: this.content,
                items: this.items.map(val => val.submit_data)
            }
        }

        get items() {
            return this._items || [];
        }

        set items(value) {
            this._items = (value || []).map(val => new ChecksheetDetailItem(val, this));
        }

        addItem() {
            if (!this._items) this._items = [];
            this._items.push(new ChecksheetDetailItem({}, this));
        }

        removeItem(index) {
            this._items.splice(index, 1);
        }
    }
</script>
