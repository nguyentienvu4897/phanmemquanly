@include('partials.classes.tech.InstallEstimateProduct')
@include('partials.classes.tech.InstallEstimateOtherCost')
<script>
    class InstallEstimate extends BaseClass {

        before(form) {
            this.no_set = [
				'ground_design_complete_date', 'construction_supervision_complete_date',
				'total_ground_design_stay_price', 'total_ground_design_living_price',
				'total_ground_design_price', 'total_construction_supervision_stay_price', 'total_construction_supervision_living_price',
				'total_construction_supervision_price', 'total_ground_design_work_price', 'total_construction_supervision_work_price'
			];
			this.company_config = @json(App\Model\Common\Company::find(Auth::user()->info->company_id));
			this.number = [
				'expected_employee_qty', 'expected_stay_qty', 'ground_design_employee_qty',
				'ground_design_moving_price', 'construction_supervision_employee_qty',
				'construction_supervision_moving_price',
			];
        }

        after(form) {
			if (this._expected_stay_qty == null) this._expected_stay_qty = this.default_expected_stay_qty;
        }

		get default_expected_stay_qty() {
			if (this.sum_product_work_norm > 2) return Math.ceil(this.sum_product_work_norm - 2);
			return 1;
		}

		get hotel_support_field() {
			let pre = "hotel_support_ticket";
			let post = "1";
			if (this._expected_employee_qty > 1) post = "2";
			return `${pre}_${post}`;
		}

		get stay_price() {
			if (this.mode == 'show') return this._stay_price;
			if (!this.moving_norm) return 0;
			return Number(this.moving_norm[this.hotel_support_field]) || 0;
		}

		set stay_price(value) {
			this._stay_price = Number(value);
		}

		get total_stay_price() {
			return this.stay_price * (this._expected_stay_qty || 0);
		}

		get living_price() {
			if (this.mode == 'show') return this._living_price;
			if (!this.moving_norm) return 0;
			return Number(this.moving_norm.move_support) || 0;
		}

		set living_price(value) {
			this._living_price = Number(value);
		}

		get total_living_price() {
			return this.living_price * (this._expected_stay_qty || 0);
		}

		get req_contract() {
			return this.contract;
		}

		//==============================================================================//

		get ground_design_time_amount() {
			if (this.mode == 'show') return this._ground_design_time_amount;
			if (this.contract) return Number(this.contract.ground_design_time_amount) || 0;
			return 0;
		}

		set ground_design_time_amount(value) {
			this._ground_design_time_amount = Number(value);
		}

		get ground_design_work() {
			if (this.mode == 'show') return this._ground_design_work;
			return this.ground_design_time_amount || 0;
		}

		set ground_design_work(value) {
			this._ground_design_work = Number(value);
		}

		get total_ground_design_work_price() {
			return this.ground_design_work * this.work_price;
		}

		get ground_design_date() {
			if (this.mode == 'show') return this._ground_design_date;
			if (this.contract) return this.contract.ground_design_date;
			return null;
		}

		set ground_design_date(value) {
			this._ground_design_date = value;
		}

		get ground_design_complete_date() {
			if (this.ground_design_date && this._ground_design_employee_qty) {
				return moment(this.ground_design_date)
					.add(Math.round(this.ground_design_work / this._ground_design_employee_qty), 'days')
					.format('YYYY-MM-DD');
			}
		}

		get ground_design_hotel_support_field() {
			let pre = "hotel_support_ticket";
			let post = "1";
			if (this._ground_design_employee_qty > 1) post = "2";
			return `${pre}_${post}`;
		}

		get ground_design_stay_price() {
			if (this.mode == 'show') return this._ground_design_stay_price;
			if (!this.moving_norm) return 0;
			return Number(this.moving_norm[this.ground_design_hotel_support_field]) || 0;
		}

		set ground_design_stay_price(value) {
			this._ground_design_stay_price = Number(value);
		}

		get total_ground_design_stay_price() {
			return this.ground_design_stay_price * this.ground_design_time_amount;
		}

		get ground_design_living_price() {
			if (this.mode == 'show') return this._ground_design_living_price;
			if (!this.moving_norm) return 0;
			return Number(this.moving_norm.move_support) || 0;
		}

		set ground_design_living_price(value) {
			this._ground_design_living_price = Number(value);
		}

		get total_ground_design_living_price() {
			return this.ground_design_living_price * this.ground_design_time_amount;
		}

		get total_ground_design_price() {
			return (this._ground_design_moving_price || 0) +
				this.total_ground_design_stay_price +
				this.total_ground_design_living_price +
				this.total_ground_design_work_price;
		}

		//======================================================================//

		get construction_supervision_time_amount() {
			if (this.mode == 'show') return this._construction_supervision_time_amount;
			if (this.contract) return Number(this.contract.construction_supervision_time_amount) || 0;
			return 0;
		}

		set construction_supervision_time_amount(value) {
			this._construction_supervision_time_amount = Number(value);
		}

		get construction_supervision_work() {
			if (this.mode == 'show') return this._construction_supervision_work;
			return this.construction_supervision_time_amount || 0;
		}

		set construction_supervision_work(value) {
			this._construction_supervision_work = Number(value);
		}

		get total_construction_supervision_work_price() {
			return this.construction_supervision_work * this.work_price;
		}

		get construction_supervision_date() {
			if (this.mode == 'show') return this._construction_supervision_date;
			if (this.contract) return this.contract.construction_supervision_date;
			return null;
		}

		set construction_supervision_date(value) {
			this._construction_supervision_date = value;
		}

		get construction_supervision_complete_date() {
			if (this.construction_supervision_date && this._construction_supervision_employee_qty) {
			 	return moment(this.construction_supervision_date)
					.add(Math.round(this.construction_supervision_work / this._construction_supervision_employee_qty), 'days')
					.format('YYYY-MM-DD');
			}
		}

		get construction_supervision_hotel_support_field() {
			let pre = "hotel_support_ticket";
			let post = "1";
			if (this._construction_supervision_employee_qty > 1) post = "2";
			return `${pre}_${post}`;
		}

		get construction_supervision_stay_price() {
			if (this.mode == 'show') return this._construction_supervision_stay_price;
			if (!this.moving_norm) return 0;
			return Number(this.moving_norm[this.construction_supervision_hotel_support_field]) || 0;
		}

		set construction_supervision_stay_price(value) {
			this._construction_supervision_stay_price = Number(value);
		}

		get total_construction_supervision_stay_price() {
			return this.construction_supervision_stay_price * this.construction_supervision_time_amount;
		}

		get construction_supervision_living_price() {
			if (this.mode == 'show') return this._construction_supervision_living_price;
			if (!this.moving_norm) return 0;
			return Number(this.moving_norm.move_support) || 0;
		}

		set construction_supervision_living_price(value) {
			this._construction_supervision_living_price = Number(value);
		}

		get total_construction_supervision_living_price() {
			return this.construction_supervision_living_price * this.construction_supervision_time_amount;
		}

		get total_construction_supervision_price() {
			return (this._construction_supervision_moving_price || 0) +
				this.total_construction_supervision_stay_price +
				this.total_construction_supervision_living_price +
				this.total_construction_supervision_work_price;
		}

		//==================================================================================//

		useContract(contract) {
			this.type = 1;
			this.contract_id = contract.id;
			this.contract = contract;
			this.customer = contract.customer;
			this.products = contract.extimate_products;
		}

		get work_price() {
			if (this.mode == 'show') return this._work_price;
			if (!this.company_config) return 0;
			return Number(this.company_config.work_price) || 0;
		}

		set work_price(value) {
			this._work_price = Number(value);
		}

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new InstallEstimateProduct(val, this));
        }

		get sum_product_qty() {
			return this.products.reduce((acc, cur) => {
				return acc + Number(cur.qty);
			}, 0)
		}

		get sum_product_work_norm() {
			return this.products.reduce((acc, cur) => {
				return acc + cur.recipe_total_work_norm;
			}, 0)
		}

		get sum_product_work_price() {
			return this.products.reduce((acc, cur) => {
				return acc + cur.total_work_norm_price;
			}, 0)
		}

        get other_costs() {
            return this._other_costs || [];
        }

        set other_costs(value) {
            this._other_costs = (value || []).map(val => new InstallEstimateOtherCost(val, this));
        }

        addOtherCost() {
            if (!this._other_costs) this._other_costs = [];
            this._other_costs.push(new InstallEstimateOtherCost({}, this));
        }

        removeOtherCost(index) {
            this._other_costs.splice(index, 1);
        }

		get sum_other_cost_qty() {
			return this.other_costs.reduce((acc, cur) => {
				return acc + (cur._qty || 0);
			}, 0)
		}

		get sum_other_cost_price() {
			return this.other_costs.reduce((acc, cur) => {
				return acc + cur.total_price;
			}, 0)
		}

        get submit_data() {
            let data = {
				contract_id: this.contract_id,
				expected_employee_qty: this._expected_employee_qty,
				expected_stay_qty: this._expected_stay_qty,
				stay_price: this.stay_price,
				living_price: this.living_price,
				work_price: this.work_price,
				products: this.products.map(val => val.submit_data),
				other_costs: this.other_costs.map(val => val.submit_data),

				ground_design_time_amount: this.ground_design_time_amount,
				ground_design_work: this.ground_design_work,
				ground_design_employee_qty: this._ground_design_employee_qty,
				ground_design_moving_price: this._ground_design_moving_price,
				total_ground_design_work_price: this.total_ground_design_work_price,
				ground_design_date: this.ground_design_date,
				ground_design_complete_date: this.ground_design_complete_date,
				ground_design_stay_price: this.ground_design_stay_price,
				total_ground_design_stay_price: this.total_ground_design_stay_price,
				ground_design_living_price: this.ground_design_living_price,
				total_ground_design_living_price: this.total_ground_design_living_price,
				total_ground_design_price: this.total_ground_design_price,

				construction_supervision_time_amount: this.construction_supervision_time_amount,
				construction_supervision_work: this.construction_supervision_work,
				construction_supervision_employee_qty: this._construction_supervision_employee_qty,
				construction_supervision_moving_price: this._construction_supervision_moving_price,
				total_construction_supervision_work_price: this.total_construction_supervision_work_price,
				construction_supervision_date: this.construction_supervision_date,
				construction_supervision_complete_date: this.construction_supervision_complete_date,
				construction_supervision_stay_price: this.construction_supervision_stay_price,
				total_construction_supervision_stay_price: this.total_construction_supervision_stay_price,
				construction_supervision_living_price: this.construction_supervision_living_price,
				total_construction_supervision_living_price: this.total_construction_supervision_living_price,
				total_construction_supervision_price: this.total_construction_supervision_price
            };

            // data = jsonToFormData(data);

            return data;
        }
    }
</script>
