@include('partials.classes.sale.ManufactureCost')
@include('partials.classes.sale.ManufactureKpiOrder')
@include('partials.classes.sale.ProductCompanyCoefficient')
<script>
    class Manufacture extends BaseClass {

        before(form) {
            this.no_set = [];
			this.number = ['position'];
			this.boolean = ['has_vat'];
        }

        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new ManufactureCost(val, this));
        }

		addCost() {
			if (!this._costs) this._costs = [];
			this._costs.push(new ManufactureCost({}, this));
		}

		removeCost(index) {
			this._costs.splice(index, 1);
		}

		get company_coefficients() {
            return this._company_coefficients || [];
        }

        set company_coefficients(value) {
            this._company_coefficients = (value || []).map(val => new ProductCompanyCoefficient(val, this));
        }

        addCompanyCoefficient(product) {
            if (!this._company_coefficients) this._company_coefficients = [];
            this._company_coefficients.push(new ProductCompanyCoefficient({coefficient: 1}, this));
        }

        removeCompanyCoefficient(index) {
            this._company_coefficients.splice(index, 1);
        }

        set kpi_orders(value) {
            this._kpi_orders = (value || []).map(val => new ManufactureKpiOrder(val, this));
        }

        get kpi_orders () {
            return this._kpi_orders || [];
        }

        addKpi () {
            if (!this._kpi_orders) this._kpi_orders = [];
            this._kpi_orders.push(new ManufactureKpiOrder({}, this));
        }

        removeKpi (index) {
            this._kpi_orders.splice(index, 1);
        }

        get sum_date() {
            return this.since_delivery_time + this.since_approved_time + this.since_PO_time + this.since_PI_time;
        }

        get submit_data() {
            return {
				name: this.name,
				code: this.code,
				position: this._position,
				status: this.status,
				buyer_id: this.buyer_id,
				deputy_id: this.deputy_id,
                represent_id: this.represent_id,
				has_vat: this.has_vat,
                // since_delivery_time: this.since_delivery_time,
                // since_approved_time: this.since_approved_time,
                // since_PO_time: this.since_PO_time,
                // since_PI_time: this.since_PI_time,
				costs: this.costs.map(val => val.submit_data),
				company_coefficients: this.company_coefficients.map(val => val.submit_data),
                // kpi_orders: this.kpi_orders.map(val => val.submit_data)
            }
        }
    }
</script>
