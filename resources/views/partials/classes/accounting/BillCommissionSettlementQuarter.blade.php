    @include('partials.classes.accounting.BillCommissionSettlementQuarterEmployee');
<script>
    class BillCommissionSettlementQuarter extends BaseClass {
        before(form) {
            this.no_set = ['sum_actual_sale', 'sum_diff_employee_amount', 'sum_commission_month_contract', 'sum_commission_cost',
                'sum_commission_month_employee', 'sum_commission_quarter_employee', 'sum_commission_quarter_contract', 'sum_commission_contract', 'sum_commission_employee',
                'sum_commission_bonus_employee', 'sum_commission_bonus_contract', 'sum_income_quarter']
            this._employees = [];
        }

        after(form) {
            if (!this.type_object) {
                this.type_object = 1;
            }
        }


        get isSendApprove() {
            let status = false;
            this.employees.forEach(function (item) {
               if (item.isSendApprove) {
                   status = true;
                   return;
               }
            });
            return status;
        }

        set check_all(bool) {
            this.employees.map(val => val.need_settlement = bool);
        }

        get check_all() {
            let status = true;
            this.employees.map(val => {
                if (!val.need_settlement) {
                    status = false;
                    return;
                }
            })
            return status;
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        set date_to (value) {
            this._date_to = value;
            this.date_accounting = this._date_to;

            // if (!this.date_accounting) {
            //     this.date_accounting = this._date_to;
            // }
        }

        get date_to () {
            return this._date_to;
        }

        set employees (value) {
            this._employees = (value || []).map(val => new BillCommissionSettlementQuarterEmployee(val, this));
        }

        get employees () {
            return this._employees.filter(val => val.sum_commission_employee > 0);
        }
        get sum_actual_sale () {
            return this._employees.reduce((acc, cur) => {
                return acc + (cur.need_settlement ? (cur.sum_actual_sale ?  parseFloat(cur.sum_actual_sale) : 0) : 0)
            }, 0);
        }

        get sum_diff_employee_amount () {
            return this._employees.reduce((acc, cur) => {
                return acc + (cur.need_settlement ? (cur.sum_diff_employee_amount ? parseFloat(cur.sum_diff_employee_amount) : 0) : 0)
            }, 0);
        }

        get sum_commission_cost () {
            return this._employees.filter(val => val.sum_commission_employee > 0).reduce((acc, cur) => {
                return acc + (cur.need_settlement ? (cur.sum_commission_cost ? parseFloat(cur.sum_commission_cost) : 0) : 0)
            }, 0);
        }

        get sum_commission_month_contract () {
            return this._employees.reduce((acc, cur) => {
                return acc + (cur.need_settlement ? (cur.sum_commission_month_contract ? parseFloat(cur.sum_commission_month_contract) : 0) : 0)
            }, 0);
        }

        get sum_commission_month_employee () {
            return this._employees.reduce((acc, cur) => {
                return acc + (cur.need_settlement ? (cur.sum_commission_month_employee ? parseFloat(cur.sum_commission_month_employee) : 0) : 0)
            }, 0);
        }

        get sum_commission_quarter_contract () {
            return this._employees.reduce((acc, cur) => {
                return acc + (cur.need_settlement ? (cur.sum_commission_quarter_contract ? parseFloat(cur.sum_commission_quarter_contract) : 0) : 0)
            }, 0);
        }

        get sum_commission_quarter_employee () {
            return this._employees.reduce((acc, cur) => {
                return acc + (cur.need_settlement ? (cur.sum_commission_quarter_employee ? parseFloat(cur.sum_commission_quarter_employee) : 0) : 0)
            }, 0);
        }

        get sum_commission_contract () {
            return this._employees.reduce((acc, cur) => {
                return acc + (cur.need_settlement ? (cur.sum_commission_contract ? parseFloat(cur.sum_commission_contract) : 0) : 0);
            }, 0);
        }

        get sum_commission_employee () {
            return this._employees.reduce((acc, cur) => {
                return acc + (cur.need_settlement ? (cur.sum_commission_employee ? parseFloat(cur.sum_commission_employee) : 0) : 0);
            }, 0);
        }

        get sum_commission_bonus_contract () {
            return this._employees.reduce((acc, cur) => {
                return acc + (cur.need_settlement ? (cur.sum_commission_bonus_contract ? parseFloat(cur.sum_commission_bonus_contract) : 0) : 0);
            }, 0);
        }

        get sum_commission_bonus_employee () {
            return this._employees.reduce((acc, cur) => {
                return acc + (cur.need_settlement ? (cur.sum_commission_bonus_employee ? parseFloat(cur.sum_commission_bonus_employee) : 0) : 0);
            }, 0);
        }

        get sum_income_quarter () {
            return this._employees.reduce((acc, cur) => {
                return acc + (cur.need_settlement ? (cur.sum_income_quarter ? parseFloat(cur.sum_income_quarter) : 0) : 0);
            }, 0);
        }

        get submit_data() {
            return {
                year: this.year,
                period: this.period,
                type_object: this.type_object,
                date_from: this.date_from,
                date_to: this.date_to,
                department_id: this.department_id,
                part_id: this.part_id,
                date_accounting: this.date_accounting ? this.date_accounting : this.date_to,
                note: this.note,
                sum_actual_sale: this.sum_actual_sale,
                sum_diff_employee_amount: this.sum_diff_employee_amount,
                sum_commission_cost: this.sum_commission_cost,
                sum_commission_month_contract: this.sum_commission_month_contract,
                sum_commission_month_employee: this.sum_commission_month_employee,
                sum_commission_quarter_contract: this.sum_commission_quarter_contract,
                sum_commission_quarter_employee: this.sum_commission_quarter_employee,
                sum_commission_contract: this.sum_commission_contract,
                sum_commission_employee: this.sum_commission_employee,
                sum_commission_bonus_contract: this.sum_commission_bonus_contract,
                sum_commission_bonus_employee: this.sum_commission_bonus_employee,
                sum_income_quarter: this.sum_income_quarter,
                status: this.status,
                save_and_approve: this.save_and_approve || 0,
                employees: JSON.stringify(this.employees.filter(val => val.need_settlement).map(val => val.submit_data))
            }
        }

        validateRequest () {
            let self = this;
            let status = true;
            let arr = ['date_from', 'date_to', 'department_id'];
            arr.forEach(function (item) {
                if (!self[item]) {
                    status = false;
                    self.scope.errors[item] = 'Bắt buộc nhập';
                }
            });
            return status;
        }

        get data_calculate_settlement() {
            return {
                date_from: this.date_from,
                date_to: this.date_to,
                department_id: this.department_id,
                type_object: this.type_object
            }
        }


        calculateSettlement = () => {
            let self = this;
            this.loading_calculate = true;
            sendRequest({
                type: 'POST',
                url: `/admin/accounting/bill_commission_settlement_quarters/calculate-settlement`,
                data: self.data_calculate_settlement,
                success: function(response) {
                    if (response.success) {
                        self.scope.errors = [];
                        self.employees = response.data;
                        if (self.employees.length == 0) {
                            toastr.warning('Không có dữ liệu tạo quyết toán');
                        } else {
                            toastr.success('Lấy dữ liệu thành công');
                        }
                    } else {
                        self.scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                },
            }, self.scope);
            this.loading_calculate = false;
        }

        changeObject () {
            this._employees = [];
        }




    }
</script>
