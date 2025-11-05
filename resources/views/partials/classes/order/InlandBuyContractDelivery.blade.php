<script>
    class InlandBuyContractDelivery {
        constructor(delivery, parent) {
            this.no_set = ['time'];
            this.parent = parent;
            if (delivery) {
                for (let key in delivery) {
                    if (!this.no_set.includes(key)) this[key] = delivery[key];
                }
            }
            if (!this._time) this._time = delivery.time ? delivery.time : this.time;
        }

		get time() {
            if (!this._time)
                return null;
            return moment(this._time, "YYYY-MM-DD").format("DD/MM/YYYY");
		}

		set time(value) {
            if (!value)
                return this._time = null;
            this._time = moment(value, 'DD/MM/YYYY').format("YYYY-MM-DD");
		}

        get address() {
            if (this._address) return this._address;
        }

        set address(value) {
            this._address = value;
        }

        get submit_data() {
            return {
				address: this.address,
				time: this._time,
            }
        }
    }
</script>
