<script>
    class ZTCollaborator {
        constructor(object, parent) {
            this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        set collaborator_employee_id(value) {
            this._collaborator_employee_id = value;
        }

        get collaborator_employee_id() {
            return this._collaborator_employee_id;
        }

        set collaborator_employee_address(value) {
            this._collaborator_employee_address = value;
        }

        get collaborator_employee_address() {
            return this._collaborator_employee_address;
        }

        set collaborator_employee_phone(value) {
            this._collaborator_employee_phone = value;
        }

        get collaborator_employee_phone() {
            return this._collaborator_employee_phone;
        }

        changeCollaborator(employees) {
            let self = this;
            let emp = employees.find(val => val.id == self.collaborator_employee_id);
            if (emp) {
                this.collaborator_employee_address = emp.address;
                this.collaborator_employee_phone = emp.telephone;
            }
        }

        get submit_data() {
            return {
                collaborator_employee_id: this.collaborator_employee_id,
                collaborator_employee_address: this.collaborator_employee_address,
                collaborator_employee_phone: this.collaborator_employee_phone
            }
        }

    }
</script>
