
<script>
    class Accounting extends BaseClass {
        before(form) {
            this.no_set = ['created_at'];
        }

        after(form) {
            if (form.created_at) this._created_at = form.created_at;
            this.is_account_follow_dept = !!this.is_account_follow_dept
        }

        get created_at() {
            if (!this._created_at) return moment().format("DD/MM/YYYY");
            return moment(this._created_at, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set created_at(value) {
            if (!value) return this._created_at = null;
            this._created_at = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }


        set identify_number (value) {
            this._identify_number = value;
            if (value.length > 3) {
                this.identify_number_parent = value.trim().slice(0, -1);
            } else {
                this.identify_number_parent = ''
            }
            if (value.length == 3) this.level = 1
            if (value.length == 4) this.level = 2
            if (value.length == 5) this.level = 3
        }

        get identify_number () {
            return this._identify_number;
        }


        get submit_data() {
            return {
                identify_number: this.identify_number,
                name: this.name,
                type: this.type,
                is_account_follow_dept: this.is_account_follow_dept ? 1 : 0,
                identify_number_parent: this.identify_number_parent,
                level: this.level,
                note: this.note
            }
        }

    }
</script>
