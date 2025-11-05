@include('partials.classes.tech.InstallSummaryEmployee')
@include('partials.classes.tech.InstallSummaryMember')
@include('partials.classes.tech.InstallSummaryProduct')
@include('partials.classes.tech.InstallSummaryOtherCost')
@include('partials.classes.tech.InstallSummaryIncurredWork')
@include('partials.classes.tech.InstallSummaryStay')
@include('partials.classes.tech.InstallPlan')
<script>
    class InstallSummary extends BaseClass {
        options = CHECKSHEET_DETAIL_OPTIONS;
        roads = @json(\App\Model\Common\Road::getForSelect());
        transport_types = @json(\App\Model\Common\TransportType::getForSelect());
        all_other_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->where('type', 5)->get()).map(val => ({...val, cost_id: val.id}));
        all_employees = EMPLOYEES;

        before(form) {
            this.no_set = ['products', 'start_date', 'end_date', 'employees', 'install_plans', 'products'];
            this.products = form.products;
        }

        after(form) {
            this._start_date = form.start_date;
            this._end_date = form.end_date;
            this.employees = form.employees;
            this.products = form.products;
            this.install_plans = form.install_plans;
            this.calculateProducts();
            this.calculateTimeKeeping();
        }

        get install_plans() {
            return this._install_plans || [];
        }

        set install_plans(value) {
            this._install_plans = (value || []).map(val => new InstallPlan(val, 'show'));
            this.calculateProducts();
        }

        addInstallPlan(plan) {
            if (!this._install_plans) this._install_plans = [];
            this._install_plans.push(new InstallPlan(plan, 'show'));
            this.calculateProducts();
        }

        removeInstallPlan(index) {
            this._install_plans.splice(index, 1);
            this.calculateProducts();
            if (!this._install_plans.length) {
                this.contract = null;
                this.service_contract = null;
                this.employee = null;
                this.customer = {};
                this.delivery_place = null;
            }
        }

        checkConflictPlan(plan) {
            let conflict = {
                result: false,
            };
            if (!plan.contract_id && !plan.service_contract_id) {
                conflict.result = true;
                conflict.reason = "Lịch không có hợp đồng";
                return conflict;
            }
            for (let i = 0; i < this.install_plans.length; i++) {
                let p = this.install_plans[i];
                if (p.id == plan.id) {
                    conflict.result = true;
                    conflict.reason = "Lịch đã được chọn";
                    return conflict;
                }
                if ((p.contract_id && p.contract_id != plan.contract_id) ||
                    (p.service_contract_id && p.service_contract_id != plan.service_contract_id)) {
                    conflict.result = true;
                    conflict.reason = "Không cùng hợp đồng";
                    return conflict;
                }
            }
            return conflict;
        }

        addManager(obj) {
            if (!this.managers) this.managers = [];
            this.managers.push(obj);
        }

        removeManager(index) {
            this.managers.splice(index, 1);
        }

        get start_date() {
            return dateGetter(this._start_date);
        }

        set start_date(value) {
            this._start_date = dateSetter(value);
            this.calculateTimeKeeping();
        }

        get end_date() {
            return dateGetter(this._end_date);
        }

        set end_date(value) {
            this._end_date = dateSetter(value);
            this.calculateTimeKeeping();
        }

        get can_time_keeping() {
            return this._start_date && this._end_date && this._start_date <= this._end_date;
        }

        get employee() {
            if (this._employee) return this._employee;
            if (this.contract) return this.contract.employee_create;
            if (this.service_contract) return this.service_contract.employee_create;
        }

        set employee(value) {
            this._employee = value;
        }

        get contract() {
            if (this._contract) return this._contract;
            if (this.install_plans.length) return this.install_plans[0].contract;
            return null;
        }

        set contract(value) {
            this._contract = value;
        }

        get service_contract() {
            if (this._service_contract) return this._service_contract;
            if (this.install_plans.length) return this.install_plans[0].service_contract;
            return null;
        }

        set service_contract(value) {
            this._service_contract = value;
        }

        get customer() {
            if (this._customer) return this._customer;
            if (this.install_plans.length) return this.install_plans[0].customer;
            return {};
        }

        set customer(value) {
            this._customer = value;
        }

        get req_contract() {
            return this.contract || this.service_contract || {};
        }

        get delivery_place() {
            if (this._delivery_place) return this._delivery_place;
            if (this.install_plans.length) return this.install_plans[0].delivery_place;
            return '';
        }

        set delivery_place(value) {
            this._delivery_place = value;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            let old = this.products;
            this._products = (value || []).map(val => new InstallSummaryProduct(val, this));
            this.products.forEach(p => {
                let exist = old.find(val => val.product_id == p.product_id && val.unit_id == p.unit_id);
                if (exist) {
                    p.installed_qty = exist.installed_qty;
                    p.completed_qty = exist.completed_qty;
                    p.real_work_norm = exist.real_work_norm;
                    p.real_work = exist.real_work;
                    p._checksheet_indexes = exist.checksheet_indexes;
                }
            })
        }

        get checksheet_added_products() {
            return this.products.filter(val => val.checksheet_indexes.length);
        }

        calculateProducts() {
            if (this.mode == 'show') return;
            let products = [];
            this.install_plans.forEach(plan => {
                plan.products.forEach(p => {
                    let exist = products.find(val => val.product_id == p.product_id && val.unit_id == p.unit_id);
                    if (!exist) products.push({...p});
                    else exist.exported_qty = Number(exist.exported_qty) + Number(p.exported_qty);
                })
            })
            this.products = products;
            this.calculateInstallAccessories();
        }

        calculateInstallAccessories() {
            if (this.mode == 'show') return;
            let install_accessories = [];
            this.products.forEach(p => {
                p.product.install_accessories.forEach(a => {
                    let exist = install_accessories.find(val => val.product_id == a.product_id && val.unit_id == a.unit_id);
                    let qty = a.qty * p.exported_qty * p.unit_coefficient;
                    if (!exist) install_accessories.push({...a, qty: qty});
                    else exist.qty = Number(exist.qty) + qty;
                })
            })
            this.install_accessories = install_accessories;
        }

        get base_dates() {
            if (!this.members.length) return [];
            return this.members[0].dates;
        }

        calculateTimeKeeping() {
            if (this.mode == 'show') return;
            let dates = [];
            if (this.can_time_keeping) {
                dates = getDates(this._start_date, this._end_date);
            }
            dates = dates.map(val => ({day: val}));
            this.raw_base_date = dates;
            this.members.forEach(e => {
                e.dates = dates;
            })
        }

        get max_checksheet_index() {
            if (!this.products.length) return 0;
            return Math.max(...this.products.map(val => val.checksheet_indexes.length));
        }

        get employees() {
            return this._employees || [];
        }

        set employees(value) {
            this._employees = (value || []).map(val => new InstallSummaryEmployee(val, this));
        }

        addEmployee() {
            if (!this._employees) this._employees = [];
            this._employees.push(new InstallSummaryEmployee({}, this));
        }

        removeEmployee(index) {
            this._employees.splice(index, 1);
        }

		get sum_road_qty() {
			return this.employees.reduce((acc, cur) => {
				return acc + cur.sum_road_qty;
			}, 0);
		}

		get sum_road_price() {
			return this.employees.reduce((acc, cur) => {
				return acc + cur.sum_road_price;
			}, 0);
		}

		get sum_move_work() {
			return this.employees.reduce((acc, cur) => {
				return acc + cur.move_work;
			}, 0);
		}

		get sum_road_hour() {
			return this.employees.reduce((acc, cur) => {
				return acc + cur.sum_road_hour;
			}, 0);
		}

        get members() {
            return this._members || [];
        }

        set members(value) {
            this._members = (value || []).map(val => new InstallSummaryMember(val, this));
        }

        addMember() {
            if (!this._members) this._members = [];
            this._members.push(new InstallSummaryMember({dates: this.raw_base_date || []}, this));
        }

        removeMember(index) {
            this._members.splice(index, 1);
        }

		get sum_calculated_work_days() {
			return this.members.reduce((acc, cur) => {
				return acc + cur.calculated_work_days;
			}, 0);
		}

        // calculateEmployees() {
        //     if (this.mode == 'show') return;
        //     let employees = [];
        //     this.install_plans.forEach(plan => {
        //         plan.employees.forEach(e => {
        //             let exist = employees.find(val => val.employee_id == e.employee_id);
        //             if (!exist) employees.push({...e, parent: this});
        //             else {};
        //         })
        //     })
        //     this.employees = employees;
        // }

        get sum_exported_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + Number(cur.exported_qty);
            }, 0)
        }

        get sum_installed_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.installed_qty;
            }, 0)
        }

        get sum_completed_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.completed_qty || 0);
            }, 0)
        }

		get sum_product_work_norm() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.real_total_work_norm;
            }, 0)
        }

		get sum_product_real_work() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.real_work;
            }, 0)
        }

        get other_costs() {
            return this._other_costs || [];
        }

        set other_costs(value) {
            this._other_costs = (value || []).map(val => new InstallSummaryOtherCost(val, this));
        }

        addOtherCost() {
            if (!this._other_costs) this._other_costs = [];
            this._other_costs.push(new InstallSummaryOtherCost({}, this));
        }

        removeOtherCost(index) {
            this._other_costs.splice(index, 1);
        }

		get sum_other_cost_qty() {
			return this.other_costs.reduce((acc, cur) => {
				return acc + cur.qty;
			}, 0)
		}

		get sum_other_cost_price() {
			return this.other_costs.reduce((acc, cur) => {
				return acc + cur.total_price;
			}, 0)
		}

		get incurred_works() {
            return this._incurred_works || [];
        }

        set incurred_works(value) {
            this._incurred_works = (value || []).map(val => new InstallSummaryIncurredWork(val, this));
        }

        addIncurredWork() {
            if (!this._incurred_works) this._incurred_works = [];
            this._incurred_works.push(new InstallSummaryIncurredWork({}, this));
        }

        removeIncurredWork(index) {
            this._incurred_works.splice(index, 1);
        }

		get sum_incurred_work_qty() {
			return this.incurred_works.reduce((acc, cur) => {
				return acc + (cur._work || 0);
			}, 0)
		}

		get sum_incurred_work_price() {
			return this.incurred_works.reduce((acc, cur) => {
				return acc + (cur._price || 0);
			}, 0)
		}

		get sum_advances() {
            return (this.advances || []).reduce((acc, cur) => {
                return acc + Number(cur.money);
            }, 0)
        }

		get stays() {
            return this._stays || [];
        }

        set stays(value) {
            this._stays = (value || []).map(val => new InstallSummaryStay(val, this));
        }

        addStay() {
            if (!this._stays) this._stays = [];
            this._stays.push(new InstallSummaryStay({}, this));
        }

        removeStay(index) {
            this._stays.splice(index, 1);
        }

		get stay_employee_qty() {
			let employees = this.stays.map(val => Number(val.employee_id)).filter(val => val);
			return [...new Set(employees)].length;
		}

		get sum_stay_qty() {
			return this.stays.reduce((acc, cur) => {
				return acc + cur.qty;
			}, 0) * 2;
		}

		get sum_stay_price() {
			return this.stays.reduce((acc, cur) => {
				return acc + cur.total_price + cur.total_living_price;
			}, 0);
		}

        get submit_data() {
            let data = {
                managers: (this.managers || []).map(val => val.id),
                start_date: this._start_date,
                end_date: this._end_date,
                install_plan_ids: this.install_plans.map(val => val.id),
                products: this.products.map(val => val.submit_data),
                employees: this.employees.map(val => val.submit_data),
                members: this.members.map(val => val.submit_data),
                other_costs: this.other_costs.map(val => val.submit_data),
				stays: this.stays.map(val => val.submit_data),
				incurred_works: this.incurred_works.map(val => val.submit_data),
                install_accessories: (this.install_accessories || []).map(val => ({
                    product_id: val.product_id,
                    unit_id: val.unit_id,
                    qty: val.qty,
                    buy_price: val.buy_price
                }))
            };

            data = jsonToFormData(data);

            return data;
        }
    }
</script>
