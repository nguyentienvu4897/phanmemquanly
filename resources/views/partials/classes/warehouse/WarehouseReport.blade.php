<script>
    class WarehouseReport {
        constructor(object) {
			this.no_set = [];
			this.all_warehouses = @json(App\Model\Warehouse\Warehouse::getForSelect());
            this.available_houses = @json(App\Model\Warehouse\House::getForSelect());
            this.available_rows = @json(App\Model\Warehouse\Row::getForSelect());
            this.available_spaces = @json(App\Model\Warehouse\Space::getForSelect());
            this.available_positions = @json(App\Model\Warehouse\Position::getForSelect());
            this._warehouses = [];
            this._accounting_warehouses = [];
            this._accounting_warehouse_ids = [];
            this._acc_com_warehouses = [];
            this._houses = [];
            this._rows = [];
            this._spaces = [];
            this._positions = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get to_date() {
            if (!this._to_date) return '';
            return moment(this._to_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set to_date(value) {
            if (!value) return this._to_date = null;
            this._to_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get from_date() {
            if (!this._from_date) return '';
            return moment(this._from_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set from_date(value) {
            if (!value) return this._from_date = null;
            this._from_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get accounting_warehouses() {
            return this._accounting_warehouses || [];
        }

        set accounting_warehouses(value) {
            this._accounting_warehouses = [...new Set(value)];
        }

        get accounting_warehouse_ids() {
            return this._accounting_warehouse_ids || [];
        }

        set accounting_warehouse_ids(value) {
            this._accounting_warehouse_ids = [...new Set(value)];
        }

        get acc_com_warehouses() {
            return this._acc_com_warehouses || [];
        }

        set acc_com_warehouses(value) {
            this._acc_com_warehouses = [...new Set(value)];
        }

        get warehouses() {
            return this._warehouses || [];
        }

        set warehouses(value) {
            this._warehouses = [...new Set(value)];
            let house_ids = this.available_houses.filter(val => arrayInclude(this._warehouses, val.warehouse_id)).map(val => val.id);
            this.houses = this.houses.filter(val => arrayInclude(house_ids, val));
            let position_ids = this.available_positions.filter(val => arrayInclude(this._warehouses, val.warehouse_id)).map(val => val.id);
            this.positions = this.positions.filter(val => arrayInclude(position_ids, val));
        }

        get houses() {
            return this._houses || [];
        }

        set houses(value) {
            this._houses = [...new Set(value)];
            let row_ids = this.available_rows.filter(val => arrayInclude(this._houses, val.house_id)).map(val => val.id);
            this.rows = this.rows.filter(val => arrayInclude(row_ids, val));
        }

        get rows() {
            return this._rows || [];
        }

        set rows(value) {
            this._rows = [...new Set(value)];
            let space_ids = this.available_spaces.filter(val => arrayInclude(this._rows, val.row_id)).map(val => val.id);
            this.spaces = this.spaces.filter(val => arrayInclude(space_ids, val));
        }

        get spaces() {
            return this._spaces || [];
        }

        set spaces(value) {
            this._spaces = [...new Set(value)];
            let position_ids = this.available_positions.filter(val => arrayInclude(this._spaces, val.space_id) || !val.space_id).map(val => val.id);
            this.positions = this.positions.filter(val => arrayInclude(position_ids, val));
        }

        get positions() {
            return this._positions || [];
        }

        set positions(value) {
            this._positions = [...new Set(value)];
        }

        mapWarehouse() {
            let result = this.warehouses.map(val => {
                return this.all_warehouses.find(warehouse => warehouse.id == val);
            })
            result.forEach(warehouse => {
                this.mapHouse(warehouse);
                this.mapFreePosition(warehouse);
            })
            return result;
        }

        mapHouse(warehouse) {
            warehouse.houses = this.available_houses.filter(val => val.warehouse_id == warehouse.id && arrayInclude(this.houses, val.id));
            warehouse.houses.forEach(house => {
                this.mapRow(house);
            })
        }

        mapRow(house) {
            house.rows = this.available_rows.filter(val => val.house_id == house.id && arrayInclude(this.rows, val.id));
            house.rows.forEach(row => {
                this.mapSpace(row);
            })
        }

        mapSpace(row) {
            row.spaces = this.available_spaces.filter(val => val.row_id == row.id && arrayInclude(this.spaces, val.id));
            row.spaces.forEach(space => {
                this.mapPosition(space);
            })
        }

        mapPosition(space) {
            space.positions = this.available_positions.filter(val => val.space_id == space.id && arrayInclude(this.positions, val.id));
        }

        mapFreePosition(warehouse) {
            warehouse.positions = this.available_positions.filter(val => !val.space_id && val.warehouse_id == warehouse.id && arrayInclude(this.positions, val.id));
        }

        get filter() {
            let warehouses = this.mapWarehouse();
            let result = {
                warehouses: [],
                houses: [],
                rows: [],
                spaces: [],
                positions: []
            };
            for (let i = 0; i < warehouses.length; i++) {
                let warehouse = warehouses[i];
                if (!warehouse.houses.length && !warehouse.positions.length) {
                    result.warehouses.push(warehouse.id);
                    continue;
                }
                for (let j = 0; j < warehouse.houses.length; j++) {
                    let house = warehouse.houses[j];
                    if (!house.rows.length) {
                        result.houses.push(house.id);
                        continue;
                    }
                    for (let k = 0; k < house.rows.length; k++) {
                        let row = house.rows[k];
                        if (!row.spaces.length) {
                            result.rows.push(row.id);
                            continue;
                        }
                        for (let l = 0; l < row.spaces.length; l++) {
                            let space = row.spaces[l];
                            if (!space.positions.length) {
                                result.spaces.push(space.id);
                                continue;
                            }
                            for (let m = 0; m < space.positions.length; m++) {
                                let position = space.positions[m];
                                result.positions.push(position.id);
                            }
                        }
                    }

                    //
                    result.warehouses.push(warehouse.id);
                }
                for (let j = 0; j < warehouse.positions.length; j++) {
                    let position = warehouse.positions[j];
                    result.positions.push(position.id);
                    //
                    result.warehouses.push(warehouse.id);
                }
            }
            return result;
        }

        set acc_warehouses(value) {
            this._acc_warehouses = [...new Set(value)];
        }

        get acc_warehouses() {
            return this._acc_warehouses ||  [];
        }

        get submit_data() {
            return {
                filter: this.filter,
                from_date: this._from_date,
                to_date: this._to_date,
                product_name: this.product_name,
                product_code: this.product_code,
                model: this.model,
                product_id: this.product ? this.product.id : null,
                warehouse_id: this.warehouse_id,
                accounting_warehouse_ids: this.accounting_warehouse_ids,
                house_id: this.house_id,
                row_id: this.row_id,
                space_id: this.space_id,
                position_id: this.position_id,
                product_group: this.product_group,
                customer_id: this.customer_id,
                company_id: this.company_id,
                department_id: this.department_id,
                employee_id: this.employee_id,
                brand_id: this.brand_id,
                group_id: this.group_id,
                supplier_id: this.supplier_id,
                manufacture_id: this.manufacture_id,
                product_type: this.product_type,
                brand_ids: this.brand_ids,
                group_ids: this.group_ids,
                supplier_ids: this.supplier_ids,
                manufacture_ids: this.manufacture_ids,
                product_types: this.product_types,
                product_cates: this.product_cates,
                type_report: this.type_report,
                requester: this.requester,
                accounting_warehouses: this.accounting_warehouses,
                acc_com_warehouses: this.acc_com_warehouses,
                type_warehouse: this.type_warehouse,
                model: this.model,
                contract_code: this.contract_code
            }
        }
    }
</script>
