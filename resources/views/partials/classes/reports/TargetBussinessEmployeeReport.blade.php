
<script>
    class TargetBussinessEmployeeReport {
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
                year: this.year,
                type: this.type,
                company_id: this.company_id,
                department_id: this.department_id,
                employee_id: this.employee_id,
                part_id: this.part_id,
                province_id: this.province_id,
                province_ids: this.province_ids,
            }
        }
    }
</script>
