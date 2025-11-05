@include('partials.classes.tech.InstallRequest')
@include('partials.classes.tech.InstallPlanEmployee')
<script>
    class InstallPlan {
        constructor(form, mode = 'edit') {
			this.no_set = ['support_time', 'expect_time'];
			this.all_employees = @json(\App\Employee::getAll());
            this.mode = mode;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this._support_time = form.support_time;
                this._expect_time = form.expect_time;
            }
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get submit_data() {
            return {
                install_request_id: this.install_request.id,
                note: this.note,
                support_time: this._support_time,
                expect_time: this._expect_time,
                employees: this.employees.map(val => val.submit_data)
            }
        }

        get support_time() {
            if (!this._support_time) return '';
            return moment(this._support_time, "YYYY-MM-DD HH:mm").format("HH:mm DD/MM/YYYY");
        }

        set support_time(value) {
            if (!value) return this._support_time = null;
            this._support_time = moment(value, "HH:mm DD/MM/YYYY").format("YYYY-MM-DD HH:mm");
        }

        get expect_time() {
            if (!this._expect_time) return '';
            return moment(this._expect_time, "YYYY-MM-DD HH:mm").format("HH:mm DD/MM/YYYY");
        }

        set expect_time(value) {
            if (!value) return this._expect_time = null;
            this._expect_time = moment(value, "HH:mm DD/MM/YYYY").format("YYYY-MM-DD HH:mm");
        }

        get employees() {
            return this._employees || [];
        }

        set employees(value) {
            this._employees = (value || []).map(val => new InstallPlanEmployee(val, this));
        }

        addEmployee() {
            if (!this._employees) this._employees = [];
            this._employees.push(new InstallPlanEmployee({}, this));
        }

        removeEmployee(index) {
            this._employees.splice(index, 1);
        }

        get install_request() {
            return this._install_request || {};
        }

        set install_request(value) {
            this._install_request = new InstallRequest(value, 'show');
        }

        get products() {
            if (!this.install_request) return [];
            return this.install_request.products;
        }
    }
</script>
