<script>
    class OtherDeliveryTrip {
        constructor(form, mode = 'edit') {
			this.no_set = [];
			this.vehicles = @json(App\Model\Common\Vehicle::getWithDrivers());
            this.mode = mode;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this.delivery_tax_included = !!form.delivery_tax_included;
            }
        }

        get vehicle_id() {
            return this._vehicle_id;
        }

        set vehicle_id(value) {
            this._vehicle_id = value;
            if (value) this.vehicle = this.vehicles.find(val => val.id == this._vehicle_id);
        }

        get delivery_tax_included() {
            return this.is_tanphat ? false : this._delivery_tax_included;
        }

        set delivery_tax_included(value) {
            this._delivery_tax_included = !!value;
        }

        get drivers() {
            if (!this.vehicle) return [];
            if (this.vehicle.driver_type == 1) return this.vehicle.drivers;
            else return this.vehicle.company_drivers;
        }

        get driver_id() {
            return this._driver_id;
        }

        set driver_id(value) {
            this._driver_id = value;
            if (value) this.driver = this.drivers.find(val => val.id == this._driver_id);
        }

        get company_driver_id() {
            return this._company_driver_id;
        }

        set company_driver_id(value) {
            this._company_driver_id = value;
            if (value) this.driver = this.drivers.find(val => val.id == this._company_driver_id);
        }

        get is_tanphat() {
            return this.vehicle && this.vehicle.is_tanphat == 1;
        }

        get km() {
            return this._km || 0;
        }

        set km(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._km = value;
        }

        get road_cost() {
            return this._road_cost ? this._road_cost.toLocaleString('en') : 0;
        }

        set road_cost(value) {
            value = parseNumberString(value);
            this._road_cost = value;
        }

        get total_cost_transition() {
            if (this.mode == 'show') return this._total_cost_transition.toLocaleString('en');
            if (!this.is_tanphat) return this._total_cost_transition ? this._total_cost_transition.toLocaleString('en') : 0;
            return (this.driver_cost + this.depreciation).toLocaleString('en');
        }

        set total_cost_transition(value) {
            value = parseNumberString(value);
            this._total_cost_transition = value;
        }

        get vehicle_supplier() {
            if (this.vehicle_owner) return this.vehicle_owner.fullname;
            if (this.vehicle_company) return this.vehicle_company.name;
        }

        get delivery_recipe() {
            if (this.is_tanphat && this.recipe) {
                return `${formatCurrency(this.driver_cost)}(chi phí trả lái xe) + ${formatCurrency(this.recipe.depreciation)}(hao mòn) x ${this.km} = ${formatCurrency(this.driver_cost + this.recipe.depreciation * this.km)}`;
            } else return '';
        }

        get depreciation() {
            if (this.mode == 'show') return this._depreciation;
            if (!this.recipe) return 0;
            return this.recipe.depreciation * this.km;
        }

        set depreciation(value) {
            this._depreciation = Number(value);
        }

        get driver_cost() {
            if (this.mode == 'show') return this._driver_cost;
            if (!this.recipe) return 0;
            return (this._road_cost || 0) + this.recipe.bribery_cost * this.km + this.recipe.driver_salary * this.km + this.recipe.fuel * this.recipe.fuel_price * this.km;
        }

        set driver_cost(value) {
            this._driver_cost = Number(value);
        }

        get driver_recipe() {
            if (this.is_tanphat) {
                if (!this.recipe) return 0;
                return `${this.road_cost}(cầu đường) + ${formatCurrency(this.recipe.bribery_cost)}(mãi lộ) x ${this.km} + ${formatCurrency(this.recipe.driver_salary)}(công lái xe) x ${this.km} + ${formatCurrency(this.recipe.fuel)}(xăng) x ${formatCurrency(this.recipe.fuel_price)} x ${this.km} = ${formatCurrency(this.driver_cost)}`;
            } else {
                return ``;
            }
        }

        get vehicle_supplier() {
            if (this.vehicle_owner) return this.vehicle_owner.fullname;
            if (this.vehicle_company) return this.vehicle_company.name;
        }

        get submit_data() {
            return {
                km: this.km,
                road_cost: this._road_cost || 0,
                vehicle_id: this.vehicle_id,
                road_cost: this._road_cost || 0,
                driver_cost: this.driver_cost || 0,
                depreciation: this.depreciation || 0,
                total_cost_transition: parseNumberString(this.total_cost_transition),
                delivery_tax_included: this.delivery_tax_included ? 1 : 0,
                driver_type: (this.vehicle || {}).driver_type,
                company_driver_id: this.company_driver_id,
                driver_id: this.driver_id,
                driver_phone: (this.driver || {}).phone,
                driver_name: (this.driver || {}).name,
                start_point: this.start_point,
                end_point: this.end_point,
                note: this.note,
            }
        }
    }
</script>
