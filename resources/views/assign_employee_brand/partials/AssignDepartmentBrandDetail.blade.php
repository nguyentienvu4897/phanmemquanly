<script>
    class AssignDepartmentBrandDetail {
        constructor(object, parent) {
            this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get submit_data() {
            return {
                manufactures_id: this.manufactures_id,
                manufactures_name: this.manufactures_name,
                brand_employee_id: this.brand_employee_id,
                buy_employee_id: this.buy_employee_id,
                brand_department_id: this.brand_department_id,
                buy_department_id: this.buy_department_id
            }
        }

    }
</script>
