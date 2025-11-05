@include('partials.classes.common.DeliveryContractVehiclePayloadRoad')
@include('partials.classes.common.DeliveryContractVehiclePayload')
@include('partials.classes.common.DeliveryContractVehicle')
<script>
    class DeliveryContract {
        constructor(object, parent = null) {
			this.all_vehicle_categories = @json(\App\Model\Common\VehicleCategory::getForSelect());
			this.all_payloads = @json(\App\Model\Common\VehiclePayload::getForSelect());
			this.all_roads = @json(\App\Model\Common\Road::getForSelect());
			this.suppliers = @json(\App\Model\Sale\Supplier::getForSelect([\App\Model\Sale\Supplier::CA_NHAN, \App\Model\Sale\Supplier::TO_CHUC]));
			this.all_suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
			this.all_warehouses = @json(\App\Model\Warehouse\Warehouse::getForSelect());
			this.provinces = @json(\App\Model\Common\Province::getForSelect());
			this.accounts =  @json(\App\Model\Common\CompanyAccount::getForSelect());
			this.no_set = ['parent_contract', 'date_valid_to', 'date_valid_form'];
			this.HOP_DONG_TO_CHUC = @json(\App\Model\Common\ReportTemplate::find(\App\Model\Common\ReportTemplate::HOP_DONG_VAN_CHUYEN_TO_CHUC)->template);
			this.HOP_DONG_CA_NHAN = @json(\App\Model\Common\ReportTemplate::find(\App\Model\Common\ReportTemplate::HOP_DONG_VAN_CHUYEN)->template);
			this.PHU_LUC = @json(\App\Model\Common\ReportTemplate::find(\App\Model\Common\ReportTemplate::PHU_LUC_HOP_DONG_VAN_CHUYEN)->template);
            this.parent = parent;
            if (object) {
				this.type = object.type;
				this.setTemplate();
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                this.parent_contract = object.parent_contract;

                this._date_valid_to = object.date_valid_to;
                this._date_valid_from = object.date_valid_from;
            }
        }

		setTemplate() {
			if (this.type == 2) {
				this.template = this.PHU_LUC;
			} else {
				if (this.supplier) {
					if (this.supplier.type == 1) {
						this.template = this.HOP_DONG_CA_NHAN;
					} else this.template = this.HOP_DONG_TO_CHUC;
				} else this.template = this.HOP_DONG_TO_CHUC;
			}
		}

		useSupplier(supplier) {
			this.supplier = supplier;
			this.identity_card_number = this.supplier.identity_card_number;
			this.tax_code = this.supplier.tax_code;
		}

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get parent_contract() {
            return this._parent_contract || {};
        }

        set parent_contract(value) {
            this._parent_contract = value;
            if (!this.id && this._parent_contract) {
                this.min_extra_km = this._parent_contract.final_min_extra_km;
                this.warehouses = this._parent_contract.warehouses.map(val => val.id);
                this.vehicles = [];
            }
        }

        get min_extra_km() {
            return this._min_extra_km || 0;
        }

        set min_extra_km(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._min_extra_km = value;
        }

        get vehicles() {
            return this._vehicles || [];
        }

        set vehicles(value) {
            this._vehicles = (value || []).map(val => new DeliveryContractVehicle(val, this));
        }

        addVehicle() {
            if (!this._vehicles) this._vehicles = [];
            this._vehicles.push(new DeliveryContractVehicle({}, this));
        }

        removeVehicle(index) {
            this._vehicles.splice(index, 1);
        }

        get payloads() {
            return this.vehicles.reduce((acc, cur) => {
                return [...acc, ...cur.payloads];
            }, []);
        }

        get roads() {
            if (this.vehicles[0] && this.vehicles[0].payloads && this.vehicles[0].payloads[0]) return this.vehicles[0].payloads[0].roads;
            return [];
        }

        addRoad() {
            this.payloads.forEach(p => {
                p.addRoad();
            })
        }

        removeRoad(index) {
            this.payloads.forEach(p => {
                p.removeRoad(index);
            })
        }

        updateRoad(index, key) {
            this.payloads.forEach(p => {
                p.roads[index][key] = this.roads[index][key];
            })
            console.log('index: '+index);
            console.log('key: '+key);
            console.log(this.roads);
            console.log(this.payloads);

        }

        get supplier_name() {
            if (!this.supplier_id) return "Nhà cung cấp";
            return this.all_suppliers.find(val => val.id == this.supplier_id).fullname;
        }

		get deputy_id() {
            return this._deputy_id;
        }

        set deputy_id(value) {
            this._deputy_id = value;
            if (!this.supplier || !this.supplier.deputies.length) return;
            let deputy = this.supplier.deputies.find(val => val.id == this.deputy_id);
            if (deputy) {
                this.deputy_name = deputy.name;
                this.deputy_role = deputy.role;
            } else {
                this.deputy_name = '';
                this.deputy_role = '';
            }
        }

        get date_valid_to() {
            if (!this._date_valid_to) return '';
            return moment(this._date_valid_to, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date_valid_to(value) {
            if (!value) return this._date_valid_to = null;
            this._date_valid_to = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get date_valid_from() {
            if (!this._date_valid_from) return '';
            return moment(this._date_valid_from, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date_valid_from(value) {
            if (!value) return this._date_valid_from = null;
            this._date_valid_from = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get submit_data() {
            return {
                template: this.template,
                parent_contract_id: this.parent_contract.id,
                delivery_cost_summary_quotation_id: this.delivery_cost_summary_quotation_id,
                min_extra_km: this.min_extra_km,
                supplier_id: this.supplier_id,
                warehouses: this.warehouses,
                note: this.note,
                date_valid_from: this._date_valid_from,
                date_valid_to: this._date_valid_to,
                price_list_valid_id: this.price_list_valid_id,
                km_actual: this.km_actual,
                vehicles: this.vehicles.map(val => val.submit_data),
                roads: this.roads.map(val => ({
                    road_id: val.road_id,
                    km: val.km
                })),
				identity_card_number: this.identity_card_number,
				identity_card_date: this.identity_card_date,
				identity_card_place: this.identity_card_place,
				tax_code: this.tax_code,
				deputy_id: this.deputy_id,
				deputy_name: this.deputy_name,
				deputy_role: this.deputy_role,
				company_account_id: this.company_account_id
            }
        }

        get submit_data_with_out_road() {
            return {
                template: this.template,
                parent_contract_id: this.parent_contract.id,
                delivery_cost_summary_quotation_id: this.delivery_cost_summary_quotation_id,
                min_extra_km: this.min_extra_km,
                supplier_id: this.supplier_id,
                warehouses: this.warehouses,
                note: this.note,
                date_valid_from: this._date_valid_from,
                date_valid_to: this._date_valid_to,
                price_list_valid_id: this.price_list_valid_id,
                km_actual: this.km_actual,
                identity_card_number: this.identity_card_number,
                identity_card_date: this.identity_card_date,
                identity_card_place: this.identity_card_place,
                tax_code: this.tax_code,
                deputy_id: this.deputy_id,
                deputy_name: this.deputy_name,
                deputy_role: this.deputy_role,
                company_account_id: this.company_account_id
            }
        }

        get approve_data() {
            return {
                roads: this.roads.map(val => val.approve_data)
            }
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }
    }
</script>
