<script>
    class InstallSummaryProductChecksheetIndexDetailItem extends BaseChildClass {

        get submit_data() {
            return {
                content: this.content,
                type: this.type,
                value: this.value
            }
        }
    }
</script>
