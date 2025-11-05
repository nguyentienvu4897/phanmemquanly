<script>
    class ZTInformationOrder {
        constructor(object, parent) {
            this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get medicals() {
            return this._medicals || [];
        }

        set medicals(value) {
            this._medicals = [...new Set(value)];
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
