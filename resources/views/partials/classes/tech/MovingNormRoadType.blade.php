<script>
    class MovingNormRoadType {
        constructor(form, parent) {
        	this.no_set = [];
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get submit_data() {
            return {
                transport_type_id: this.transport_type_id,
                hour: this._hour,
                ticket_price: this._ticket_price
            }
        }

        get hour() {
            return this._hour;
        }

        set hour(value) {
            this._hour = Number(value);
        }

        get ticket_price() {
            return this._ticket_price ? this._ticket_price.toLocaleString('en') : '';
        }

        set ticket_price(value) {
            value = roundNumber(parseNumberString(value), 2);
            this._ticket_price = value;
        }

        get available_types() {
            let used = this.parent.transport_types.reduce((acc, cur) => {
                if (cur != this) acc.push(cur.transport_type_id);
                return acc;
            }, []);
            return this.parent.types.filter(val => !arrayInclude(used, val.id));
        }
    }
</script>
