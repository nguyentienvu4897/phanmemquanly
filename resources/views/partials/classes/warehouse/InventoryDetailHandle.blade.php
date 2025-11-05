<script>
    class InventoryDetailHandle {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get handle() {
            switch(this.handle_type) {
                case 1: return "Xuất";
                case 2: return "Nhập";
                case 3: return "Điều chuyển đi";
                case 4: return "Điều chuyển đến";
            }
        }

        get handle_link() {
            switch(this.handle_type) {
                case 1: return "/admin/warehouse/inventory_exports/" + this.inventory_export.id + "/show";
                case 2: return "/admin/warehouse/inventory_imports/" + this.inventory_import.id + "/show";
                case 3: return "/admin/warehouse/position_transfers/" + this.position_transfer.id + "/show";
                case 4: return "/admin/warehouse/position_transfers/" + this.position_transfer.id + "/show";
            }
        }

        get handle_code() {
            switch(this.handle_type) {
                case 1: return this.inventory_export.code;
                case 2: return this.inventory_import.code;
                case 3: return this.position_transfer.code;
                case 4: return this.position_transfer.code;
            }
        }
    }
</script>
