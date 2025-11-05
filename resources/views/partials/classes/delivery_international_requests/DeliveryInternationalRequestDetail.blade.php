<script>
    class DeliveryInternationalRequestDetail {
        constructor(object, parent) {
			this.no_set = [''];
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

        get name() {
            return this._name || '';
        }

        set name(value) {
            this._name = value;
        }

        get unit_name() {
            return this._unit_name || '';
        }

        set unit_name(value) {
            this._unit_name = value;
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            this._qty = value;
        }

        get submit_data() {
            return {
                delivery_specification_id: this.cont_delivery,
                name: this.name,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                quantity: this.qty,
                note: this.note,
            }
        }

    }

</script>
