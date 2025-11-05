<script>
    class OtherDeliveryTrip {
        constructor(form, mode = 'edit') {
			this.no_set = ['road_cost', 'delivery_recipe', 'total_km_real'];
			this.vehicles = @json(App\Model\Common\Vehicle::getForSelect());
            this.mode = mode;
            this.vehicleCategories = @json(\App\Model\Common\VehicleCategory::getForSelect());
            // dòng xe có trong bảng giá hiệu lực
            this.vehicle_categories = @json(\App\Model\Common\PriceListValidDelivery::getVehicleCategory());
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this.delivery_tax_included = !!form.delivery_tax_included;
            }
            this.priceList = @json($priceList);
            this._price_additional = this.price_additional ? this._price_additional : 0;
            this.roads = @json(\App\Model\Common\Road::getForSelect());
        }

        get vehicle_id() {
            return this._vehicle_id;
        }

        set vehicle_id(value) {
            this._vehicle_id = value;
            if (value) this.vehicle = this.vehicles.find(val => val.id == this._vehicle_id);
        }

        get delivery_tax_included() {
            return this._delivery_tax_included;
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
            if (!this.road) return 0;
            return Number(this.road.cost);
        }

        get total_cost_transition() {
            return this._total_cost_transition ? this._total_cost_transition.toLocaleString('en') : 0;
        }

        set total_cost_transition(value) {
            value = parseNumberString(value);
            this._total_cost_transition = value;

            if(this.road_default) {
                let delivery_recipe = (this.road_cost) + this._price_additional;

                if(this._total_cost_transition > delivery_recipe) {
                    this._total_cost_transition = delivery_recipe;
                }
            }

        }

        get delivery_recipe() {
            if (!this.road) return '';
            if (this.road.is_tanphat) {
                return `${formatCurrency(this.driver_cost)}(chi phí trả lái xe) + ${formatCurrency(this.road.depreciation)}(hao mòn) x ${this.total_km_actual} = ${formatCurrency(this.driver_cost + this.road.depreciation * this.total_km_actual)}`;
            } else {
                return this.road.cost ?? 0;
            }
        }

        changeTotalCostTransition = function () {
            // set cho các phiếu ở dưới cho trường hợp duyệt xe xuất phát
            if(getParam('type') == 'start' || getParam('type') == 'finish') {
            } else {
                this.activities.forEach(val => {
                    val.total_cost_transition = roundNumber(this.cost_need_allocation / this.activities.length, 2);
                })
            }
        }

        get cost_need_allocation() {
            if (this.mode == 'show' || this._cost_need_allocation) return this._cost_need_allocation;

            return this._total_cost_transition;
        }

        set cost_need_allocation(value) {
            this._cost_need_allocation = Number(value);
        }

        get km_start() {
            return this._km_start || 0;
        }

        set km_start(value) {
            this._km_start = Number(value);
        }

        get km_finish() {
            return this._km_finish || 0;
        }

        set km_finish(value) {
            this._km_finish = Number(value);
        }

        get road_id() {
            return this._road_id || 0;
        }

        set road_id(value) {
            this._road_id = value;
        }

        get vehicle_supplier() {
            if (this.vehicle_owner) return this.vehicle_owner.fullname;
            if (this.vehicle_company) return this.vehicle_company.name;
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

        get sum_transition_cost() {
            let sum_transition_cost = this.activities.reduce((acc, cur) => {
                return acc + cur._total_cost_transition;
            }, 0);

            if(this.road) {
                let delivery_recipe = (this.road_cost) + this._price_additional;

                if(sum_transition_cost > delivery_recipe) {
                    return delivery_recipe;
                } else {
                    return sum_transition_cost;
                }
            }

            return sum_transition_cost;

        }

        get activities() {
            return this._activities || [];
        }

        set activities(value) {
            this._activities = (value || []).map(val => new OtherDeliveryTripActivity(val, this));
        }

        addActivity() {
            if (!this._activities) this._activities = [];
            this._activities.push(new OtherDeliveryTripActivity({}, this));
        }

        removeActivity(index) {
            if (this._activities.length <= 1) return;
            this._activities.splice(index, 1);
        }


        // check xem co phieu xuuat nhap khong
        checkHasActivity = function () {
            this.activities.forEach(val => {
                if(val.activity) return true;
            })

            return false;
        }

        get total_km_rated() {
            return this._total_km_rated ? this._total_km_rated.toLocaleString('en') : 0;
        }

        set total_km_rated(value) {
            this._total_km_rated = value;
        }

        get total_km_actual() {
            return this._total_km_actual;
        }

        set total_km_actual(value) {
            value = Number(value);
            if (value < 0) value = 0;

            this._total_km_actual = value;

            if(!this._total_km_rated) this._total_km_rated = value;

            // this.total_km_suggest = value;
        }

        set total_km_suggest(value) {
            let val = Number(value);
            this._total_km_suggest = value ? val : 0;

        }

        get total_km_suggest() {
            // if (this._total_km_suggest > this.total_km_real) {
            //     return this.total_km_real;
            // }

            if(! this._total_km_suggest) {
                return this.total_km_rated;
            }

            return this._total_km_suggest ?? 0;
        }

        get min_extra_km() {
            return this._total_km_actual + this.priceList.km_actual;
        }

        get extra_km() {
            if (!this.road || this.total_km_actual <= Number(this.road.km) + Number(this.road.min_extra_km)) return 0;
            return this.total_km_actual - this.road.km - this.road.min_extra_km;
        }

        get total_km_real() {
            return Math.abs(this.km_finish - this.km_start) || 0;
        }

        get is_two_way() {
            return this._is_two_way;
        }

        set is_two_way(value) {
            this._is_two_way= !!value;
        }

        go2Way () {
            if(this.is_two_way) {
                // this._total_km_actual *= 2;
                //this._total_cost_transition *= 2;
                this._total_km_rated *= 2
                // this.total_km_suggest *= 2

            } else {
                // this._total_km_actual /= 2;
                // this._total_cost_transition /= 2;
                this._total_km_rated /= 2;
                // this.total_km_suggest /= 2;
            }
        }


        get km_additional() {
            return this._km_additional || 0;
        }

        set km_additional(value) {
            this._km_additional = value ? Number(value) : 0;
        }

        get price_additional() {
            return this._price_additional ? this._price_additional.toLocaleString('en') : 0;
        }

        set price_additional(value) {
            this._price_additional = value ? parseNumberString(value) : 0;
        }

        changePriceAdditional () {
            if (this.road.is_tanphat) {
                if(this.is_two_way) {
                    return this.total_cost_transition = ((this.driver_cost + this.depreciation) * 2) + this._price_additional;
                }

                this.total_cost_transition = (this.driver_cost + this.depreciation) + this._price_additional;

            } else {
                if(this.is_two_way) {
                    return this.total_cost_transition = (this.road_cost * 2) + this._price_additional;
                }

                // this.total_cost_transition = this.road.cost;
                this.total_cost_transition = this.road_cost + this._price_additional;
            }

            this.activities.forEach(val => {
                val.total_cost_transition = roundNumber(this.cost_need_allocation / this.activities.length, 2);
            })

        }

        get delivery_recipe_cost() {
            if (!this.road) return 0;
            if (this.road.is_tanphat) {
                return this.driver_cost + this.depreciation;
            } else {
                // if (this.is_two_way) {
                //     return this.road.cost ? this.road.cost * 2 : 0;
                // }
                return this.road.cost ? this.road.cost : 0;
            }
        }

        get diff_cost() {
            if (this.mode == 'show') return this._diff_cost;
            return Math.round((this._total_cost_transition || 0)) - Math.round(this.delivery_recipe_cost);
        }

        set diff_cost(value) {
            this._diff_cost = value;
        }

        get toll_cost() {
            return this._toll_cost? this._toll_cost.toLocaleString('en') : 0;
        }


        set toll_cost(value) {
            this._toll_cost = parseNumberString(value);
        }

        get business_trip_cost() {
            return this._business_trip_cost? this._business_trip_cost.toLocaleString('en') : 0;
        }


        set business_trip_cost(value) {
            this._business_trip_cost = parseNumberString(value);
        }

        get vehicle_category_id() {
            return this._vehicle_category_id;
        }


        set vehicle_category_id(value) {
            this._vehicle_category_id = value;
        }

        get vehicle_payload_id() {
            return this._vehicle_payload_id;
        }


        set vehicle_payload_id(value) {
            this._vehicle_payload_id = value;
        }


        get cost_delivery() {
            return this._cost_delivery ? this._cost_delivery.toLocaleString('en') : 0;
        }

        set cost_delivery(value) {
            this._cost_delivery = parseNumberString(value);

        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        set km_approved(value) {
            value = Number(value);
            this._km_approved = value;

        }

        get km_approved() {
            return this._km_approved ?? 0;
        }

        // form 4 -> tuyến ko có sẵn và là xe ngoài
        get is_form_4 () {
            return !this.vehicle.is_tanphat && this.road_not_default;
        }

        // form 3 -> tuyến ko có sẵn và là xe công ty
        get is_form_3 () {
            return this.vehicle.is_tanphat && this.road_not_default;
        }

        // form 3 -> tuyến có sẵn và là xe công ty
        get is_form_1 () {
            return this.vehicle.is_tanphat && this.road_default;
        }

        get date_start_run () {
            if (!this._date_start_run) return null;
            console.log(this._date_start_run)
            return moment(this._date_start_run, "DD/MM/YYYY HH:mm").format("HH:mm DD/MM/YYYY");
        }

        set date_start_run (value) {
            if (!value) return this._date_start_run = null;
            this._date_start_run = value;
        }

        get date_finish_run () {
            if (!this._date_finish_run) return null;
            return moment(this._date_finish_run, "DD/MM/YYYY HH:mm").format("HH:mm DD/MM/YYYY");
        }

        set date_finish_run (value) {
            if (!value) return this._date_finish_run = null;
            this._date_finish_run = value;
        }

        get submit_data() {
            return {
                activities: this.activities.map(val => val.submit_data),
                total_km_actual: this.total_km_actual,
                km: this.km,
                km_additional: this.km_additional,
                price_additional: this._price_additional,
                diff_cost: this.diff_cost,
                diff_note: this.diff_note,
                road_cost: this._road_cost || 0,
                business_trip_cost: this._business_trip_cost || 0,
                vehicle_id: this.vehicle_id,
                driver_cost: this.driver_cost || 0,
                depreciation: this.depreciation || 0,
                total_cost_transition: this._total_cost_transition,
                delivery_recipe: this.delivery_recipe,
                delivery_tax_included: this.delivery_tax_included ? 1 : 0,
                driver_type: (this.vehicle || {}).driver_type,
                company_driver_id: this.company_driver_id,
                driver_id: this.driver_id,
                driver_phone: (this.driver || {}).phone,
                driver_name: (this.driver || {}).name,
                start_point: this.start_point,
                end_point: this.end_point,
                note: this.note,
                road_id: this.road_id,
                payer_employee_id: this.payer_employee_id,
                is_two_way: this.is_two_way ? 1 : 0,
                km_start: this.km_start,
                km_finish: this.km_finish,
                toll_cost: this._toll_cost,
                cost_delivery: this._cost_delivery,
                road_default: this.road_default ? 1 : 0,
                road_not_default: this.road_not_default ? 1 : 0,
                vehicle_category_id: this.vehicle_category_id,
                vehicle_payload_id: this.vehicle_payload_id,
                is_sent: this.is_sent ? 1 : 0,
                sender_id: this.sender_id,
                sent_note: this.sent_note,
                total_km_rated: this._total_km_rated || 0,
                total_km_real: this.total_km_real || 0,
                total_km_suggest: this.total_km_suggest || 0,
                km_approved: this.km_approved || 0,
            }
        }

    }
</script>
