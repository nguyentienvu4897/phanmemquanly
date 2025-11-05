<script>
    class WarehouseReportDetail {
        constructor(object) {
			this.no_set = [];
			this.all_warehouses = @json(App\Model\Warehouse\Warehouse::getForSelect());
            this.available_houses = @json(App\Model\Warehouse\House::getForSelect());
            this.available_rows = @json(App\Model\Warehouse\Row::getForSelect());
            this.available_spaces = @json(App\Model\Warehouse\Space::getForSelect());
            this.available_positions = @json(App\Model\Warehouse\Position::getForSelect());
            this._warehouses = '';
            this._acc_warehouses = [];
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
            return this._accounting_warehousess || [];
        }

        set accounting_warehouses(value) {
            this._accounting_warehousess = [...new Set(value)];
        }

        get warehouses() {
            return this._warehouses || '';
        }

        set acc_warehouses(value) {
            this._acc_warehouses = [...new Set(value)];
        }

        get acc_warehouses() {
            return this._acc_warehouses ||  [];
        }

        set warehouses(value) {
            this._warehouses = value;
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

        get submit_data() {
            return {
                to_date: this._to_date,
                product_name: this.product_name,
                product_code: this.product_code,
                model: this.model,
                product_id: this.product ? this.product.id : null,
                warehouse_id: this.warehouses,
                acc_warehouses: this.acc_warehouses,
                group_ids: this.group_ids,
                product_types: this.product_types,
                product_cates: this.product_cates,
                brand_ids: this.brand_ids,
                manufacture_ids: this.manufacture_ids,
                contract_code: this.contract_code,
            }
        }
    }
</script>
