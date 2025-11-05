<script>
    class Customer {
        constructor(customer) {
            if (customer) {
                for (let key in customer) {
                    this[key] = customer[key];
                }
                this.mobile = customer.mobile;
                if (customer.customer_type == 1) this.phones = customer.mobile.split(',').map(val => val.trim());
            }
        }

        get customer_type() {
            return this._customer_type;
        }

        set customer_type(value) {
            this.mobile = '';
            this.phones = [''];
            this._customer_type = value;
        }

        set limit_interest_bearing_debt (value) {
            this._limit_interest_bearing_debt = value ? parseNumberString(value) : 0;
        }

        get limit_interest_bearing_debt () {
            return this._limit_interest_bearing_debt ? roundNumber(this._limit_interest_bearing_debt).toLocaleString('en') : 0;
        }

        set limit_export_debt (value) {
            this._limit_export_debt = value ? parseNumberString(value) : 0;
        }

        get limit_export_debt () {
            return this._limit_export_debt ? roundNumber(this._limit_export_debt).toLocaleString('en') : 0;
        }

        get delivery_places() {
            return this._delivery_places;
        }

        set delivery_places(value) {
            if (!value) this._delivery_places = null;
            this._delivery_places = value.map(val => new DeliveryPlace(val));
        }

        get is_manufacturer() {
            return this._is_manufacturer;
        }

        set is_manufacturer(value) {
            if (!value) this._is_manufacturer = false;
            this._is_manufacturer = value == 1 ? true : false;
        }

        get is_supplier() {
            return this._is_supplier;
        }

        set is_supplier(value) {
            if (!value) this._is_supplier = false;
            this._is_supplier = value == 1 ? true : false;
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        addVideo() {
            if (!this.videos) this.videos = [];
            this.videos.push({});
        };

        removeVideo(index) {
            this.videos.splice(index, 1);
        };

        get submit_data() {
            return {...this, customer_type: this.customer_type,
                limit_interest_bearing_debt: this._limit_interest_bearing_debt,
                limit_export_debt: this._limit_export_debt,
                galleries: this.galleries,
                videos: this.videos,
                is_manufacturer: this._is_manufacturer ? 1 : 0,
                is_supplier: this._is_supplier ? 1 : 0,
                vehicle_manufacts: this.vehicle_manufacts || [],
                employee_agent_id: this.employee_agent_id,
                level_agent: this.level_agent
            };
        }

        addPhone() {
            this.phones.push('');
        }

        removePhone(index) {
            this.phones.splice(index, 1);
        }

        addDeliveryPlace(place) {
            if (!this._delivery_places) this._delivery_places = [];
            this._delivery_places.push(new DeliveryPlace(place));
        }

        removeDeliveryPlace(place) {
            this._delivery_places = this._delivery_places.filter(val => val.id != place.id);
        }
    }
</script>
