@include('partials.classes.delivery_international_general.DeliveryInternationalGeneralSeparate')
<script>
    class DeliveryInternationalGeneralSeparatePortTab {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get fees() {
            return this._fees || [];
        }

        set fees(value) {
            this._fees = (value || []).map(val => new DeliveryInternationalGeneralSeparate(val, this));
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            this._qty = value;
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

        addDetailSeparate() {
            if (!this._fees) this._fees = [];
            this._fees.push(new DeliveryInternationalGeneralSeparate({}, this));
        }

        removeDetailSeparate(index) {
            this._fees.splice(index, 1);
        }

        get sum_total_fee() {
            return this.fees.reduce((acc, cur) => {
                return acc + (cur.total_fee || 0);
            }, 0);
        }

        get submit_data() {
            return {
                delivery_specification_id: this.cont_delivery,
                name: this.name,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                quantity: this.qty,
                note: this.note,
                sum_total_fee: this.sum_total_fee,
                fees: this.fees.map(val => val.submit_data),
            }
        }

    }
</script>
