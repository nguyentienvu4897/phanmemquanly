<script>
    class BaseClass {
        constructor(form, option = {}) {
			this.no_set = [];
            if (option) {
                this.mode = option.mode || 'edit';
                this.scope = option.scope;
            }
            this.before(form);

			initGetSet(this);

            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
            this.after(form);
        }

        before(form) {

        }

        after(form) {

        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get department_creator() {
            return this.department ? this.department.name : DEFAULT_USER.department_name;
        }
    }
</script>
