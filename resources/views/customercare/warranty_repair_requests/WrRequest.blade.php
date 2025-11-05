<script>
    class WrRequest extends BaseClass {
        before(form) {
            this.no_set = ['delivery_place'];
            this.customer = {};
            this.products = [];
            this.customer_products = [];
        }

        after(form) {
            this.delivery_place = form.delivery_place;
        }

        get customer() {
            return this._customer;
        }

        set customer(value) {
            this._customer = new Customer(value);
            // this.chooseDeliveryPlace({});
        }

        chooseDeliveryPlace(place) {
            // this.delivery_place = place.address;
            let delivery_place = this.customer.delivery_places.find(val=> val.id == place);
            this.delivery_place_id = place;
            this.delivery_place = delivery_place.address;
        }

        get submit_data () {
            return {
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                // customer_type: this.customer_type,
                customer_mobile: this.customer_mobile,
                customer_address: this.customer_address,
                delivery_place: this.delivery_place,
                delivery_place_id: this.delivery_place_id,
                customer_contact_id: this.customer?.contact?.id || this.customer_contact_id,
                customer_contact_name: this.customer?.contact?.fullname || this.customer_contact_name,
                customer_contact_phones: this.customer?.contact?.phones || this.customer_contact_phones,
                note: this.note,
                department_reception_id: this.department_reception_id,
                products: this.products,
            }
        }

    }
</script>
