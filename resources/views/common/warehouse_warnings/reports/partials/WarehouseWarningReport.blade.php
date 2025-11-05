<script>
    class WarehouseWarningReport {
        constructor(object) {
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get rows() {
            return this._rows || [];
        }

        set rows(value) {
            this._rows = [...new Set(value)];
            let space_ids = this.available_spaces.filter(val => arrayInclude(this._rows, val.row_id)).map(val => val.id);
            this.spaces = this.spaces.filter(val => arrayInclude(space_ids, val));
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
                status:this.status
            }
        }
    }
</script>
