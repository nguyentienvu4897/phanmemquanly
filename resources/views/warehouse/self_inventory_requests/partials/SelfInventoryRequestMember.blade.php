<script>
    class SelfInventoryRequestMember {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get employee_id() {
            return this._employee_id;
        }

        set employee_id(value) {
            this._employee_id = value;
            if (!this._employee_id) this.role_id = '';
            if (this.roles) this.role_id = this.roles[0].id;
        }

        get employee() {
            if (this._employee) return this._employee;
            return this.parent.employees.find(val => val.id == this.employee_id);
        }

        set employee(value) {
            this._employee = value;
        }

        get roles() {
            if (this.employee) return this.employee.roles;
            return null;
        }

        get submit_data() {
            return {
                employee_id: this.employee_id,
                role_id: this.role_id
            }
        }
    }
</script>
