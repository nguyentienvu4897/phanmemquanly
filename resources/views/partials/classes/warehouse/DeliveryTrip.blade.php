<script>
    class DeliveryTrip {
        constructor(form, mode = 'edit') {
			this.no_set = [ 'delivery_recipe', 'total_km_real'];
			this.vehicles = @json(App\Model\Common\Vehicle::getWithDrivers());
			this.vehicleCategories = @json(\App\Model\Common\VehicleCategory::getForSelect());
			this.roads = @json(\App\Model\Common\Road::getForSelect(@$data['road_ids'] ?? []));
			this.priceList = @json($priceList);
			{{--this.config = @json(App\Model\Common\Config::getConfig());--}}
            this.config = @json(App\Model\Common\Company::find(Auth::user()->info->company_id));
            this.sentEmployees = @json(\App\Employee::getAll());
            this.mode = mode;
            if (form) {

                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                // this._total_cost_transition = form.total_cost_transition;
                this.total_cost_shipping = form.total_cost_transition;

                // if(this.status == 1) {
                //     this.delivery_tax_included = !!form.delivery_tax_included;
                // } else {
                //     this.delivery_tax_included = 1;
                // }
            }

            this.action = getParam('type');
        }

        get loading_cost() {
            return this._loading_cost ? this._loading_cost.toLocaleString('en') : 0;
        }

        set loading_cost(value) {
            value = parseNumberString(value);
            this._loading_cost = value;
        }

        get delivery_tax_included() {
            return this.road && this.road.is_tanphat ? false : this._delivery_tax_included;
        }

        set delivery_tax_included(value) {
            this._delivery_tax_included = !!value;
        }

        get vehicle_id() {
            return this._vehicle_id;
        }

        set vehicle_id(value) {
            this._vehicle_id = value;
            if (value) this.vehicle = this.vehicles.find(val => val.id == this._vehicle_id);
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

        get activities() {
            return this._activities || [];
        }

        set activities(value) {
            this._activities = (value || []).map(val => new DeliveryTripActivity(val, this));
        }

        get is_two_way() {
            return this._is_two_way;
        }

        set is_two_way(value) {
            this._is_two_way= !!value;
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


        calculateTransitionCost() {
            if (!this.road) return;
            if (this.road.is_tanphat) {
                this.driver_cost = Number(this.road.road_cost) +
                    this.road.bribery_cost * this.total_km_actual +
                    this.road.driver_salary * this.total_km_actual +
                    this.road.fuel * this.road.fuel_price * this.total_km_actual;
                this.depreciation = this.road.depreciation * this.total_km_actual;
                this.total_cost_transition = this.driver_cost + this.depreciation;
            } else {
                let _price_additional = 0;
                if(this._price_additional) {
                    _price_additional = this._price_additional;
                }

                //
                if(this.is_two_way) {
                    return this.total_cost_transition = ((this.road_cost) * 2) + _price_additional;
                }

                // this.total_cost_transition = this.road.cost;
                this.total_cost_transition = ((this.road_cost)) + _price_additional;
                console.log(this.total_cost_transition);
            }
        }

        go2Way () {
            if(this.is_two_way) {
                this._total_km_rated *= 2
                // this.total_km_suggest *= 2
            } else {
                this._total_km_rated /= 2
                // this.total_km_suggest /= 2

            }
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


        }

        get total_km_rated() {
            return this._total_km_rated;
        }

        set total_km_rated(value) {
            this._total_km_rated = value ? value : this.total_km_actual;
        }

        get total_km_actual() {
            return this._total_km_actual;

        }

        set total_km_actual(value) {
            value = Number(value);
            if (value < 0) value = 0;

            this._total_km_actual = value;
            // this._total_km_rated = value;
        }

        // thay đổi km theo tuyến
        // km định mức = km theo tuyến
        // reset lại đi 2 chiều thành ko tick
        changeKmActual = function () {
            this._total_km_rated = this._total_km_actual;
            this.is_two_way = false
        }

        set km_start(value) {
            value = Number(value);
            this._km_start = value;

        }

        get km_start() {
            return this._km_start ?? 0;
        }

        set km_finish(value) {
            value = Number(value);
            this._km_finish = value;

        }

        get km_finish() {
            return this._km_finish ?? 0;
        }

        set total_km_suggest(value) {
            let val = Number(value);
            this._total_km_suggest = val;

        }

        get total_km_suggest() {
            if(! this._total_km_suggest) {
                return this._total_km_rated;
            }

            return this._total_km_suggest ?? 0;
        }

        set km_approved(value) {
            value = Number(value);
            this._km_approved = value;

        }

        get km_approved() {
            return this._km_approved ?? 0;
        }

        get total_km_real() {
            if(this.action == 'start') return 0;

            return Math.abs(this.km_finish - this.km_start) || 0;
        }
        // 17/5/23

        get company_pay() {
            if (this.mode == 'show') return this._company_pay;

            let is_bulky = false;

            this.activities.forEach(val => {
                if(val.is_bulky == 1) {
                    is_bulky = true;
                    return;
                }
            });

            // nếu đi 2 chiều
            if (this.is_two_way) {
                // Khoảng cách 1 chiều <=30 km (Hoặc khoảng cách 2 chiều <=60 km)
                if ( ((this.total_km_actual * 2) <= (this.config.company_pay_km * 2))) {
                    // phiếu xuất kho tích vào ô cồng kềnh hàng hóa

                    if(is_bulky) {
                        return this._total_cost_transition;
                    } else {
                        return 0;
                    }


                }

                return 0;
            } else {
                if ( this.total_km_actual <= this.config.company_pay_km ) {
                    // phiếu xuất kho tích vào ô cồng kềnh hàng hóa
                    if(is_bulky) {
                        return this._total_cost_transition;
                    } else {
                        return 0;
                    }
                }
                return 0;
            }
            //
            // return this.total_km_actual <= this.config.company_pay_km ? this._total_cost_transition : 0;
        }

        set company_pay(value) {
            this._company_pay = Number(value);
        }


        get total_cost_transition() {
            return this._total_cost_transition ? this._total_cost_transition.toLocaleString('en') : 0;
        }

        set total_cost_transition(value) {
            value = parseNumberString(value);
            this._total_cost_transition = value;

            let delivery_recipe = (this.road_cost) + this._price_additional;

            if(this._total_cost_transition > delivery_recipe) {
                this._total_cost_transition = parseNumberString(delivery_recipe);
            }
        }

        get total_cost_shipping() {
            return this._total_cost_shipping ? this._total_cost_shipping.toLocaleString('en') : 0;
        }

        set total_cost_shipping(value) {
            value = parseNumberString(value);
            this._total_cost_shipping = value;
        }

        changeTotalCostTransition = function () {
            // set cho các phiếu ở dưới cho trường hợp duyệt xe xuất phát
            this.activities.forEach(val => {
                val.total_cost_transition = roundNumber(this.cost_need_allocation / this.activities.length, 2);
            })
        }

        get cost_need_allocation() {
            if (this.mode == 'show') return this._cost_need_allocation;
            return this._total_cost_transition;
        }

        set cost_need_allocation(value) {
            this._cost_need_allocation = Number(value);
        }

        get sum_transition_cost() {
            let sum_transition_cost = this.activities.reduce((acc, cur) => {
                return acc + cur._total_cost_transition;
            }, 0);

            let delivery_recipe = (this.road_cost) + this._price_additional;

            if(sum_transition_cost > delivery_recipe) {
               return delivery_recipe;
            } else {
                return sum_transition_cost;
            }
        }

        get is_valid() {
            return Math.round(this.cost_need_allocation) == Math.round(this.sum_transition_cost);
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get road_cost() {
            if (!this.road) return 0;
            return Number(this.road.cost);
        }

        get min_extra_km() {
            return this._total_km_actual + this.priceList.km_actual;
        }

        get extra_km() {
            if (!this.road || this.total_km_actual <= Number(this.road.km) + Number(this.road.min_extra_km)) return 0;
            return this.total_km_actual - this.road.km - this.road.min_extra_km;
        }

        get extra_price() {
            if (!this.road) return 0;
            return Number(this.road.extra_price);
        }

        get vehicle_supplier() {
            if (this.vehicle_owner) return this.vehicle_owner.fullname;
            if (this.vehicle_company) return this.vehicle_company.name;
        }

        get delivery_recipe() {
            if (!this.road) return '';
            if (this.road.is_tanphat) {
                return `${formatCurrency(this.driver_cost)}(chi phí trả lái xe) + ${formatCurrency(this.road.depreciation)}(hao mòn) x ${this.total_km_actual} = ${formatCurrency(this.driver_cost + this.road.depreciation * this.total_km_actual)}`;
            } else {
                return this.road.cost ?? 0;

            }
        }

        get delivery_recipe_cost() {
            if (!this.road) return 0;
            if (this.road.is_tanphat) {
                return this.driver_cost + this.depreciation;
            } else {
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

        get driver_recipe() {
            if (!this.road) return '';
            if (this.road.is_tanphat) {
                return `${formatCurrency(this.road.road_cost)}(cầu đường) + ${formatCurrency(this.road.bribery_cost)}(mãi lộ) x ${this.total_km_actual} + ${formatCurrency(this.road.driver_salary)}(công lái xe) x ${this.total_km_actual} + ${formatCurrency(this.road.fuel)}(xăng) x ${formatCurrency(this.road.fuel_price)} x ${this.total_km_actual} = ${formatCurrency(Number(this.road.road_cost) + this.road.bribery_cost * this.total_km_actual + this.road.driver_salary * this.total_km_actual + this.road.fuel * this.road.fuel_price * this.total_km_actual)}`;
            } else {
                return ``;
            }
        }

        get toll_cost() {
            return this._toll_cost? this._toll_cost.toLocaleString('en') : 0;
        }

        set toll_cost(value) {
            this._toll_cost = parseNumberString(value);
        }

        get business_trip_cost() {
            return this._business_trip_cost ? this._business_trip_cost.toLocaleString('en') : 0;
        }

        set business_trip_cost(value) {
            this._business_trip_cost = parseNumberString(value);
        }

        get date_start_run () {
            if (!this._date_start_run) return null;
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
                note: this.note,
                activities: this.activities.map(val => val.submit_data),
                total_km_actual: this.total_km_actual,
                total_cost_transition: this._total_cost_transition,
                total_cost_shipping: this._total_cost_shipping,
                delivery_recipe: this.delivery_recipe,
                km_additional: this.km_additional,
                price_additional: this._price_additional,
                diff_cost: this.diff_cost,
                diff_note: this.diff_note,
                driver_cost: this.driver_cost,
                depreciation: this.depreciation,
                delivery_tax_included: this.delivery_tax_included ? 1 : 0,
                driver_type: (this.vehicle || {}).driver_type,
                company_driver_id: this.company_driver_id,
                driver_id: this.driver_id,
                driver_phone: (this.driver || {}).phone,
                driver_name: (this.driver || {}).name,
                loading_cost: this._loading_cost || 0,
                loading_note: this.loading_note,
                road_id: this.road_id,
                is_two_way: this.is_two_way ? 1 : 0,
                km_start: this.km_start,
                km_finish: this.km_finish,
                toll_cost: this._toll_cost,
                business_trip_cost: this._business_trip_cost,
                sender_id: this.sender_id,
                sent_note: this.sent_note,
                total_km_rated: this._total_km_rated || 0,
                total_km_real: this.total_km_real || 0,
                total_km_suggest: this.total_km_suggest || 0,
                km_approved: this.km_approved || 0,
                ischeck: this.ischeck || 0,
            }
        }

    }
</script>
