<script>
    class WarehouseExport {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['warehouse_export_request', 'total_money'];
			this.set_on_parent = [
                'products', 'warehouse_id', 'type', 'contract', 'customer_type', 'customer_name',
				'customer_address', 'customer_mobile', 'customer_contact_name', 'contact_address',
				'customer_contact_phone', 'delivery_place', 'warehouse', 'customer', 'product_export_request',
                'tabs'
            ];
			this.roads = @json(\App\Model\Common\PriceListValidDelivery::getRoadsValid());
			this.vehicles = @json(App\Model\Common\Vehicle::getWithDrivers());
			this.packages = @json(App\Model\Warehouse\Package::getForSelect());
			this.delivery_types = @json(\App\Model\Warehouse\ExportModel::getHasDeliveryTypes());
            this.mode = options.mode;
            this.scope = options.scope;
            this._arrange_delivery =  new WarehouseExportArrangeDelivery({}, this);
            if (form) {
                this.warehouses = form.warehouses;
                this.warehouse_export_request = form.warehouse_export_request || {};
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this.delivery_tax_included = !!form.delivery_tax_included;
            }
        }

        get loading_cost() {
            return this._loading_cost ? this._loading_cost.toLocaleString('en') : '';
        }

        set loading_cost(value) {
            value = parseNumberString(value);
            this._loading_cost = value;
        }

        get warehouse_export_request() {
            return this._warehouse_export_request;
        }

        set warehouse_export_request(value) {
            this._warehouse_export_request = value;
            this.set_on_parent.forEach((key) => {
                if (value[key]) this[key] = value[key];
            })
        }

        get note() {
            if (this._note == null && this.warehouse_export_request) return this.warehouse_export_request.note;
            return this._note;
        }

        set note(value) {
            this._note = value;
        }

        get product_export_request() {
            return this._product_export_request;
        }

        set product_export_request(value) {
            this._product_export_request = value;
            if (value.transition_type) this.transition_type = value.transition_type;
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

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get tabs() {
            return this._tabs || [];
        }

        set tabs(value) {
            this._tabs = (value || []).map(val => new WarehouseExportTab(val, this))
        }

        get tab_products() {
            return this.tabs.reduce((acc, cur) => {
                return [...acc, ...cur.products];
            }, [])
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new WarehouseExportLot(val, this));
        }

        get is_bulky() {
            return this._is_bulky;
        }

        set is_bulky(value) {
            this._is_bulky = !!value;
        }

        get can_export() {
            let check = true;
            this.products.forEach(function (product) {
                let exist = product.details.find(val => {
                    if (val.import_lot) {
                        return val.import_lot.unit_qty < val.qty;
                    }
                });
                if(exist) check = false;
            })

            this.products.forEach(function (product) {
                if (!product.can_export){
                    check = false;
                }
            })

            return check;
        }

        get submit_data() {
            return {
                warehouse_export_request_id: this. warehouse_export_request.id,
                note: this.note,
                type: this.type,
                receiver_id: this.receiver_id,
                lots: this.products.map(val => val.submit_data),
                tabs: this.tabs.map(val => val.submit_data),
                total_km_actual: this.total_km_actual,
                transition_note: this.transition_note,
                total_cost_transition: this._total_cost_transition,
                driver_cost: this.driver_cost,
                vehicle_id: this.vehicle_id,
                trip_id: this.trip_id,
                transition_type: this.transition_type,
                total_km_expected: this.total_km_expected,
                delivery_tax_included: this.delivery_tax_included ? 1 : 0,
                driver_type: (this.vehicle || {}).driver_type,
                company_driver_id: this.company_driver_id,
                driver_id: this.driver_id,
                driver_phone: (this.driver || {}).phone,
                driver_name: (this.driver || {}).name,
                total_packages: this.total_packages,
                loading_cost: this._loading_cost,
                loading_note: this.loading_note,
                road_id: this.road_id,
                is_bulky: this.is_bulky ? 1 : 0,
                trips: this.trips.map(val => val.submit_data),
                arrange_delivery: this.arrange_delivery.submit_data,
                executors: this.executors.map(val => val.submit_data)
            }
        }

        get data_to_get_stock() {
            return this.products.reduce((acc, cur) => {
                return [...acc, ...cur.data_to_get_stock];
            }, [])
        }

        get total_km_expected() {
            return this._total_km_expected || 0;
        }

        set total_km_expected(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._total_km_expected = value;
        }

        get total_km_actual() {
            return this._total_km_actual || 0;
        }

        set total_km_actual(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._total_km_actual = value;
        }

        get total_cost_transition() {
            return !isUndefined(this._total_cost_transition) ? this._total_cost_transition.toLocaleString('en') : '';
        }

        set total_cost_transition(value) {
            this._total_cost_transition = parseNumberString(value);
        }

        updateInStock(details) {
            this.products.forEach(product => {
                product.details.forEach(d => {
                    let detail = details.find(val => val.position_id == d.position_id && val.import_lot_id == d.import_lot_id);
                    if (detail) d.import_lot.unit_qty = detail.unit_qty;
                })
            })
        }

        clearParent() {
            this.warehouse_export_request = {};
            this.set_on_parent.forEach((key) => {
                this[key] = null;
            })
        }

        get has_customer() {
            return this.type == 1 || this.type == 2 || this.type == 8;
        }

        get has_contract() {
            return this.type == 1 || this.type == 2 || this.type == 8;
        }

        get has_delivery() {
            return arrayInclude(this.delivery_types, this.type);
        }

        get reduce_qty() {
            return !!this.products.find(val => val.reduce_qty);
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get type_name() {
            let type = findType(ALL_EXPORT_TYPES, this.type);
            return type ? type.name : 'Thông tin chung';
        }

        get sum_request_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + Number(cur.request_qty || 0) ;
            }, 0)
        }

        get sum_export_unit_request_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + Number(cur.export_unit_request_qty || 0) ;
            }, 0)
        }

        get sum_export_unit_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + Number(cur.export_unit_qty || 0) ;
            }, 0)
        }

        get sum_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + Number(cur.qty || 0) ;
            }, 0)
        }

        get sum_stock() {
            return this.products.reduce((acc, cur) => {
                return acc + Number(cur.in_stock || 0) ;
            }, 0)
        }

        get vehicle_supplier() {
            if (this.vehicle_owner) return this.vehicle_owner.fullname;
            if (this.vehicle_company) return this.vehicle_company.name;
        }

        get total_packages() {
            return this.all_packages.length;
        }

        set total_packages(value) {
            this._total_packages = Number(value);
        }

        get all_packages() {
            let all = this.products.reduce((acc, cur) => {
                return [...acc, ...(cur.packages || [])];
            }, []);
            all = [...new Set(all)].sort();
            return all;
        }

        get package_valid() {
            if (!this.all_packages.length) return true;
            return this.all_packages.length == this.packages.find(val => val.id == this.all_packages[this.all_packages.length - 1]).index;
        }

        get trips() {
            return this._trips || [];
        }

        set trips(value) {
            this._trips = (value || []).map(val => new ActivityDeliveryTrip(val, this));
        }

        addTrip() {
            if (!this._trips) this._trips = [];
            this._trips.push(new ActivityDeliveryTrip({}, this));
        }

        removeTrip(index) {
            this._trips.splice(index, 1);
        }

        get can_edit_road() {
            return this.trips.every(val => val.trip.status != 1 && val.trip.status != 4);
        }

        set arrange_delivery (value) {
            this._arrange_delivery =  new WarehouseExportArrangeDelivery(value, this);
        }

        get arrange_delivery () {
            return this._arrange_delivery || {};
        }

        set executors (value) {
            this._executors = (value || []).map(val => new WarehouseExportExecutor(val, this));
        }

        get executors () {
            return this._executors || [];
        }

        chooseEmployee = () => {
            let self = this;
            new BaseSearchModal({
                title: "Nhân viên",
                ajax: {
                    url: "{!! route('searchEmployee') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.role_by_company_current = false;
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Mã nhân viên"},
                    {data: 'name', title: "Tên nhân viên"},
                    {data: 'department_name', title: "Phòng ban"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã nhân viên"},
                    {data: 'keyword', search_type: "text", placeholder: "Tên nhân viên"},
                ]
            },
            function(obj) {
                self.choosesExecutor(obj);
                self.scope.$applyAsync();
            }).open();
        };

        choosesExecutor = (obj) => {
            let self = this;
            let status = true;
            self.executors.forEach(function (item) {
                if (item.employee_id == obj.id) {
                    status = false;
                }
            });

            if (!status) {
                toastr.warning('Nhân viên đã tồn tại!');
                return false;
            } else {
                self.addExecutor({
                    employee_id: obj.id,
                    employee_code: obj.code,
                    employee_name: obj.name,
                });
                toastr.success('Thêm nhân viên thành công!');
            }
        }

        addExecutor (value) {
            if (!this._executors) this._executors = [];
            this._executors.push(new WarehouseExportExecutor(value, this));
        }

        removeExecutor (index) {
            this._executors.splice(index, 1);
        }

    }
</script>
