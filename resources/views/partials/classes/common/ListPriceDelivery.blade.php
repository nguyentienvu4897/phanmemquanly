@include('partials.classes.common.DeliveryContractVehiclePayloadRoad')
@include('partials.classes.common.DeliveryContractVehiclePayload')
@include('partials.classes.common.DeliveryContractVehicle')
<script>
    class ListPriceDelivery {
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
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
                this.parent_contract = object.parent_contract;

                this._date_valid_to = object.date_valid_to;
                this._date_valid_from = object.date_valid_from;
            }
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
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

        get payloads() {
            return this.vehicles.reduce((acc, cur) => {
                return [...acc, ...cur.payloads];
            }, []);
        }

        get roads() {
            if (this.vehicles[0] && this.vehicles[0].payloads && this.vehicles[0].payloads[0]) return this.vehicles[0].payloads[0].roads;
            return [];

            // console.log(this.vehicles);
            // return this.vehicles.reduce((acc, cur) => {
            //     return [...acc, ...cur.payloads[0].roads];
            // }, []);
        }

        get supplier_name() {
            if (!this.supplier_id) return "Nhà cung cấp";
            return this.all_suppliers.find(val => val.id == this.supplier_id).fullname;
        }

    }
</script>
