<script>
    class ChecksheetDetailItem {
        constructor(form) {
			this.no_set = [];
			this.types = CHECKSHEET_DETAIL_TYPES;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get submit_data() {
            return {
                content: this.content,
                type: this.type
            }
        }
    }
</script>
