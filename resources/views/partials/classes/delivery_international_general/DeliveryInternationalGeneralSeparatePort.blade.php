<script>
    class DeliveryInternationalGeneralSeparatePort {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get total_fee() {
            return (roundNumber(this.price, 4) || 0) * (Number(this.parent.qty) || 0);
        }

        get price() {
            if (this._price_dot) return !isUndefined(this._price) ? this._price.toLocaleString('en') + this._price_dot : '';
            return !isUndefined(this._price) ? numberWithCommas(roundNumber(this._price, 4)) : '';
        }

        set price(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this._price_dot = match_dot ? match_dot[0] : null;
            this._price = roundNumber(parseNumberString(value), 4);
        }

        get cost_id() {
            return this._cost_id || '';
        }

        set cost_id(value) {
            this._cost_id = value;
        }

        get submit_data() {
            return {
                cost_id: this.cost_id,
                price: this._price,
                total_fee: this.total_fee || 0,
            }
        }

    }
</script>
