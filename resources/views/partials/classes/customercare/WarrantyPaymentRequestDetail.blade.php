<script>
    class WarrantyPaymentRequestDetail extends BaseChildClass {

        before(form) {
        }

        after(form) {
        }

        get price() {
            return this._price ? this._price.toLocaleString('en') : 0;
        }

        set price(value) {
            this._price = roundNumber(parseNumberString(value), 2);
        }

        get quantity() {
            return this._quantity;
        }

        set quantity(value) {
            this._quantity = Number(value);
        }

        get vat_percent() {
            return this._vat_percent || 0;
        }

        set vat_percent(value) {
            this._vat_percent = Number(value);
        }

        get status() {
            return this._status == 1 || this._status === true
        }

        set status(value) {
            this._status = value
        }

        get total_amount() {
            return this._total_amount || 0;
        }

        set total_amount(value) {
            this._total_amount = Number(value);
        }


        get submit_data() {
            return {
                warranty_report_id: this.warranty_report_id,
                name: this.name,
                note: this.note,
                quantity: this._quantity,
                price: this._price,
                total_amount: this.total_amount,
                vat_percent: this._vat_percent
            }
        }

        get submit_approve() {
            return {
                id: this.id,
                status: this.status,
                warranty_report_id: this.warranty_report_id
            }
        }
    }
</script>
