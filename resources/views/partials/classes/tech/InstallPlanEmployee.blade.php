<script>
    class InstallPlanEmployee {
        constructor(form, parent) {
			this.no_set = [];
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                if (form.is_leader != null) this.is_leader = !!Number(form.is_leader);
            }
        }

        get submit_data() {
            return {
                employee_id: this.employee_id,
                is_leader: this.is_leader
            }
        }

        get available_employees() {
            let used = this.parent.employees.reduce((acc, cur) => {
                if (cur != this) acc.push(cur.employee_id);
                return acc;
            }, []);
            return this.parent.all_employees.filter(val => !arrayInclude(used, val.id));
        }

        get is_leader() {
            return !!this._is_leader;
        }

        set is_leader(value) {
            this._is_leader = !!value;
            if (this._is_leader) {
                this.parent.employees.forEach(e => {
                    if (e != this) e.is_leader = false;
                })
            }
        }
    }
</script>
