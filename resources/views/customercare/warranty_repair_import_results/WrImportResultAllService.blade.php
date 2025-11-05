<script>
    class WrImportResultAllService extends BaseChildClass {
        before(form) {
            this.no_set = [
            ];
        }

        after(form) {

        }

        get price() {
            if (this.price_dot) return !isUndefined(this._price) ? this._price.toLocaleString('en') + this.price_dot : 0;
            return !isUndefined(this._price) ? this._price.toLocaleString('en') : 0;
        }

        set price(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.price_dot = match_dot ? match_dot[0] : null;
            this._price = roundNumber(parseNumberString(value), 2);
        }

        set note(value) {
            this._note = value;
        }

        get note() {
            return this._note;
        }

        get submit_data() {
            return {
                service_id: this.service_id,
                service_name: this.service_name,
                product_id: this.product_id,
                serial: this.serial,
                serial_old: this.serial_old,
                price: this._price || 0,
                note: this.note,
                type: this.type,
                attachment: this.attachment,
            }
        }
    }
</script>
