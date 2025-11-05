<script>
    class DeliveryPlace {
        constructor(place) {
            if (place) {
                for (let key in place) {
                    this[key] = place[key];
                }
            }
        }

        get nation_id() {
            return this._nation_id;
        }

        set nation_id(value) {
            this._nation_id = value ? value.toString() : '';
        }

        get province_id() {
            return this._province_id;
        }

        set province_id(value) {
            this._province_id = value ? value.toString() : '';
        }

        get district_id() {
            return this._district_id;
        }

        set district_id(value) {
            this._district_id = value ? value.toString() : '';
        }

        get ward_id() {
            return this._ward_id;
        }

        set ward_id(value) {
            this._ward_id = value ? value.toString() : '';
        }

        get hamlet_id() {
            return this._hamlet_id;
        }

        set hamlet_id(value) {
            this._hamlet_id = value ? value.toString() : '';
        }

        get address() {
            return (this.apartment_number ? this.apartment_number + ", " : "") +
            (this.hamlet ? this.hamlet.name + ", " : "") +
            (this.ward ? this.ward.name + ", " : "") +
            (this.district ? this.district.name + ", " : "") +
            (this.province ? this.province.name + ", " : "") +
            (this.nation ? this.nation.name : "");
        }

        get data_to_get_detail() {
            return {
                nation_id: this.nation_id,
                province_id: this.province_id,
                district_id: this.district_id,
                ward_id: this.ward_id,
                hamlet_id: this.hamlet_id,
            };
        }

        get submit_data() {
            return {
                nation_id: this.nation_id,
                province_id: this.province_id,
                district_id: this.district_id,
                ward_id: this.ward_id,
                hamlet_id: this.hamlet_id,
                customer_id: this.customer_id,
                apartment_number: this.apartment_number
            };
        }

        setPlace(place) {
            if (place) {
                for (let key in place) {
                    this[key] = place[key];
                }
            }
        }
    }
</script>
