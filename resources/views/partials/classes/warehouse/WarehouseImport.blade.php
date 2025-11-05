<script>
    class WarehouseImport {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['warehouse_import_request', 'total_money'];
			this.set_on_parent = ['products', 'warehouse_id', 'type', 'product_import_request', 'warehouse', 'tabs'];
			this.roads = @json(App\Model\Common\Road::getForSelect());
			this.delivery_types = @json(\App\Model\Warehouse\ImportModel::getHasDeliveryTypes());
            // this.step = step;
            this.mode = options.mode;
            this.scope = options.scope;
            this._arrange_delivery =  new WarehouseImportArrangeDelivery({}, this);

            if (form) {
                this.warehouses = form.warehouses;
                this.warehouse_import_request = form.warehouse_import_request || {};
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get warehouse_import_request() {
            return this._warehouse_import_request;
        }

        set warehouse_import_request(value) {
            this._warehouse_import_request = value;
            this.set_on_parent.forEach((key) => {
                if (value[key]) this[key] = value[key];
            })
        }

        get note() {
            if (this._note == null && this.warehouse_import_request) return this.warehouse_import_request.note;
            return this._note;
        }

        set note(value) {
            this._note = value;
        }

        get product_import_request() {
            return this._product_import_request;
        }

        set product_import_request(value) {
            this._product_import_request = value;
            if (value.transition_type) this.transition_type = value.transition_type;
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = value ? value.map(val => new WarehouseImportLot(val, this.step)) : null;
        }

        get tabs() {
            return this._tabs || [];
        }

        set tabs(value) {
            this._tabs = (value || []).map(val => new WarehouseImportTab(val, this))
        }

        get tab_products() {
            return this.tabs.reduce((acc, cur) => {
                return [...acc, ...cur.products];
            }, [])
        }

        get documents() {
            console.log(this.attachments);
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get submit_data() {
            return {
                warehouse_import_request_id: this.warehouse_import_request.id,
                note: this.note,
                shipper: this.shipper,
                lots: this.products.map(val => val.submit_data),
                tabs: this.tabs.map(val => val.submit_data),
                transition_type: this.transition_type,
                total_km_actual: this.total_km_actual,
                transition_note: this.transition_note,
                road_id: this.road_id,
                trips: this.trips.map(val => val.submit_data),
                arrange_delivery: this.arrange_delivery.submit_data,
                executors: this.executors.map(val => val.submit_data)
            }
        }

        get barcode_data() {
            return {
                lots: this.products.map(val => val.barcode_data)
            }
        }

        clearParent() {
            this.warehouse_import_request = {};
            this.set_on_parent.forEach((key) => {
                this[key] = null;
            })
        }

        get has_request() {
            return this.type != 5;
        }

        get type_name() {
            let type = findType(ALL_IMPORT_TYPES, this.type);
            return type ? type.name : 'Thông tin chung';
        }

        get sum_request_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + Number(cur.request_qty || 0) ;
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

        get has_delivery() {
            return arrayInclude(this.delivery_types, this.type);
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
            this._arrange_delivery =  new WarehouseImportArrangeDelivery(value, this);
        }

        get arrange_delivery () {
            return this._arrange_delivery || {};
        }

        set executors (value) {
            this._executors = (value || []).map(val => new WarehouseImportExecutor(val, this));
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
            this._executors.push(new WarehouseImportExecutor(value, this));
        }

        removeExecutor (index) {
            this._executors.splice(index, 1);
        }
    }
</script>
