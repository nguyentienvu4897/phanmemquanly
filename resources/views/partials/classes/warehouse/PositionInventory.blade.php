<script>
    class PositionInventory extends BaseClass {
        before(object) {
            this.no_set = ['created_at', 'items', 'warehouses', 'houses', 'rows', 'spaces', 'positions'];
            this.available_warehouses = @json(\App\Model\Warehouse\Warehouse::getForSelect());
			this.available_houses = @json(\App\Model\Warehouse\House::getForSelect());
			this.available_rows = @json(\App\Model\Warehouse\Row::getForSelect());
			this.available_spaces = @json(\App\Model\Warehouse\Space::getForSelect());
			this.available_positions = @json(\App\Model\Warehouse\Position::getForSelect());
            this._warehouses = (object.warehouses || []).map(obj => obj.id);
            this._houses = (object.houses || []).map(obj => obj.id);
            this._rows = (object.rows || []).map(obj => obj.id);
            this._spaces = (object.spaces || []).map(obj => obj.id);
            this._positions = (object.positions || []).map(obj => obj.id);
        }

        after(object) {
            this.items = object.items;
            this._created_at = object.created_at;
            this.employees = @json(App\Employee::getForSelect());
        }

        get canTransfer () {
            let status = false;
            this.items.forEach (item => {
                item.products.forEach (pro => {
                    pro.companies.forEach (com => {
                        com.details.forEach (de => {
                            de.results.forEach (res => {
                                if (res.diff_qty < 0 && !res.inventory_all && Math.abs(res.diff_qty) != res.handled_qty && !res.status) {
                                    status = true;
                                }
                            })
                        })
                    })
                })
            })
            return status;
        }


        validateResult () {
            let status = true;
            let mes = '';
            this.items.forEach (item => {
                item.products.forEach (pro => {
                    pro.companies.forEach (com => {
                        com.details.forEach (de => {
                            de.results.forEach (res => {
                                if (res.diff_qty != 0 && !res.note) {
                                    status = false;
                                    mes = 'Thao tác thất bại!';
                                }
                            })
                        })
                    })
                })
            })
            return {status: status, message: mes};
        }

        get needTransfer () {
            let status = false;
            this.items.forEach (item => {
                item.products.forEach (pro => {
                    pro.companies.forEach (com => {
                        com.details.forEach (de => {
                            de.results.forEach (res => {
                                if (res.diff_qty < 0 && !res.status) {
                                    status = true;
                                }
                            })
                        })
                    })
                })
            });
            return status;
        }


        get created_at() {
            if (!this._created_at) return moment().format('DD/MM/YYYY');
            return moment(this._created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        set created_at(value) {
            if (!value) return this._created_at = null;
            this._created_at = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get items() {
            return this._items || [];
        }

        set items(value) {
            this._items = (value || []).map(val => new PositionInventoryItem(val, this));
        }

        get members() {
            return this._members || [];
        }

        set members(value) {
            this._members = (value || []).map(val => new PositionInventoryMember(val, this));
        }

        get employees() {
            return this._employees || [];
        }

        set employees(value) {
            this._employees = (value || []);
        }

        addMember() {
            if (!this._members) this._members = [];
            this._members.push(new PositionInventoryMember({}, this));
        }

        removeMember(index) {
            this._members.splice(index, 1);
        }

        get warehouses() {
            return this._warehouses || [];
        }

        set warehouses(value) {
            // this._warehouses = [...new Set(value)];
            this._warehouses = [value];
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
                return this.available_warehouses.find(warehouse => warehouse.id == val);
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
                warehouses: this.warehouses,
                houses: this.houses,
                rows: this.rows,
                spaces: this.spaces,
                positions: this.positions
            };
            // for (let i = 0; i < warehouses.length; i++) {
            //     let warehouse = warehouses[i];
            //     if (!warehouse.houses.length && !warehouse.positions.length) {
            //         result.warehouses.push(warehouse.id);
            //         continue;
            //     }
            //     for (let j = 0; j < warehouse.houses.length; j++) {
            //         let house = warehouse.houses[j];
            //         if (!house.rows.length) {
            //             result.houses.push(house.id);
            //             continue;
            //         }
            //         for (let k = 0; k < house.rows.length; k++) {
            //             let row = house.rows[k];
            //             if (!row.spaces.length) {
            //                 result.rows.push(row.id);
            //                 continue;
            //             }
            //             for (let l = 0; l < row.spaces.length; l++) {
            //                 let space = row.spaces[l];
            //                 if (!space.positions.length) {
            //                     result.spaces.push(space.id);
            //                     continue;
            //                 }
            //                 for (let m = 0; m < space.positions.length; m++) {
            //                     let position = space.positions[m];
            //                     result.positions.push(position.id);
            //                 }
            //             }
            //         }
            //     }
            //     for (let j = 0; j < warehouse.positions.length; j++) {
            //         let position = warehouse.positions[j];
            //         result.positions.push(position.id);
            //     }
            // }
            return result;
        }

        get submit_data() {
            return {
                approver_id: this.approver_id,
                warehouses: this.warehouses,
                filter: JSON.stringify(this.filter),
                note: this.note,
                items: JSON.stringify(this.items.map(val => val.submit_data)),
                members: this.members.map(val => val.submit_data)
            }
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get result_documents() {
            return (this.result_attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }
    }
</script>
