<script>
    class InstallSummaryIncurredWork extends BaseChildClassWithFile {

        before(form) {
            this.no_set = [];
            this.decimal = ['work', 'price'];
        }

        after(form) {
        }

        get submit_data() {
            return {
                id: this.id,
                content: this.content,
				work: this._work,
                price: this._price,
                note: this.note,
                delete_attachments: this.delete_attachments,
				attachments: (this.addition_attachments || []).map(val => val.submit_data)
            }
        }
    }
</script>
