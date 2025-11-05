<script>
    class InstallEstimateOtherCost extends BaseChildClassWithFile {

        before(form) {
            this.no_set = [];
			this.number = ['price', 'qty'];
            this.qty = 1;
        }

        after(form) {

        }

        get total_price() {
            return (this._price || 0) * (this._qty || 0);
        }

        get submit_data() {
            return {
                name: this.name,
                price: this._price || 0,
                qty: this._qty || 0,
                note: this.note,
            }
        }
    }
</script>
