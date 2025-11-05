
<script>
    class AssignEmployeeBrandReport {
        constructor(object) {
			this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get submit_data() {
            return {
                company_id: this.company_id,
                department_id: this.department_id,
                brand_employee_id: this.brand_employee_id,
                brand_id: this.brand_id,
                manufacture_id: this.manufacture_id,
                buy_employee_id: this.buy_employee_id,
                type: this.type,
            }
        }
    }
</script>
