<script>
    class DeliveryInternationalRequestCont {
        constructor(object, parent) {
			this.no_set = ['unit_id', 'unit_name'];
            this.parent = parent;
            this.delivery_specifications = @json(App\Model\Order\DeliverySpecification::getForSelect());
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }


        get cont_delivery() {
            return this._cont_delivery || '';
        }

        set cont_delivery(value) {
            this._cont_delivery = value;
            const delivery = this.delivery_specifications.find(item => item.id === Number(value));
            this.name = delivery.name;
            this.unit_id = delivery.unit_id;
            this.unit_name = delivery.unit_name;
        }

        get unit_id() {
            return this._unit_id || '';
        }

        set unit_id(value) {
            this._unit_id = value;
        }

        get unit_name() {
            return this._unit_name || '';
        }

        set unit_name(value) {
            this._unit_name = value;
        }

        get name() {
            return this._name || '';
        }

        set name(value) {
            this._name = value;
        }

        get qty() {
            if (this._qty_dot) return !isUndefined(this._qty) ? this._qty.toLocaleString('en') + this._qty_dot : '';
            return !isUndefined(this._qty) ? numberWithCommas(roundNumber(this._qty, 2)) : '';
        }

        set qty(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this._qty_dot = match_dot ? match_dot[0] : null;
            this._qty = roundNumber(parseNumberString(value), 2);
        }

        get submit_data() {
            return {
                delivery_specification_id: this.cont_delivery,
                name: this.name,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                quantity: this._qty,
                note: this.note,
            }
        }

    }
</script>
