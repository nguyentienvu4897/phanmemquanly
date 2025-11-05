
<script>
    class MarketPlanReport {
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
                from_month: this.from_month,
                to_month: this.to_month,
                customer_id: this.customer_id,
                customers: this.customers,
                company_id: this.company_id,
                department_id: this.department_id,
                employee_id: this.employee_id,
                part_id: this.part_id,
                province_id: this.province_id,
                province_ids: this.province_ids,
                customer_groups: this.customer_groups,
                customer_group_id: this.customer_group_id,
            }
        }
    }
</script>
