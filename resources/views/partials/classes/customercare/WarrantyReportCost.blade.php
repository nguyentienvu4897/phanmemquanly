<script>
    class WarrantyReportCost extends BaseChildClassWithFile {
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

        get total_price_before_vat() {
            return (this._price || 0) * this.quantity;
        }

        get total_price() {
            return this.total_price_before_vat + roundNumber(this.total_price_before_vat*this.vat_percent/100, 0);
        }

        get total_amount() {
            return this.total_price_before_vat + roundNumber(this.total_price_before_vat*this.vat_percent/100, 0);
        }

        set total_amount(value) {
            this._total_amount = value
        }

        get status() {
            return this._status == 1 || this._status === true
        }

        set status(value) {
            this._status = value
        }

        get submit_data() {
            return {
                id: this.id,
                cost_id: this.cost_id,
                price: this._price || 0,
                quantity: this.quantity,
                note: this.note,
                vat_percent: this.vat_percent,
                total_amount: this.total_price,
                delete_attachments: this.delete_attachments
            }
        }

        get submit_approve() {
            return {
                id: this.id,
                status: this.status
            }
        }
    }
</script>
