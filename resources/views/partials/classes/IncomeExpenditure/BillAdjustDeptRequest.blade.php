@include('partials.classes.IncomeExpenditure.BillAdjustDeptRequestDetail')
<script>

    class BillAdjustDeptRequest extends BaseClass {

		before(form) {
            this._details = [new BillAdjustDeptRequestDetail({}, this)];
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

        get is_valid () {
            let status = true;
            this._details.forEach(function (detail) {
                if (!detail.is_valid) {
                    status = false;
                }
            });
            return status;
        }

        set details(value) {
            this._details = (value || []).map(val => new BillAdjustDeptRequestDetail(val, this));
        }

        get details() {
            return this._details;
        }

        set created_by_name(value) {
            this._created_by_name = value;
        }

        get created_by_name() {
            return this._created_by_name || DEFAULT_USER.fullname;
        }

        set department_name(value) {
            this._department_name = value;
        }

        get department_name() {
            return this._department_name || DEFAULT_USER.department_name;
        }

        addDetail() {
            this._details.push(new BillAdjustDeptRequestDetail({}, this));
        }

        removeDetail(index) {
            this._details.splice(index, 1);
        }

        get validateBeginMoney()
        {
            let status = true;
            let message = '';
            this._details.forEach(val => {
                if (!val.validateBeginMoneyFrom) {
                    message = 'Số tiền điều chỉnh từ vượt quá số dư có đầu kì của hợp đồng';
                    status = false;
                    return;
                }
                if (!val.validateDebtMoneyTo) {
                    message = 'Số tiền điều chỉnh đến vượt quá số dư nợ đầu kì của hợp đồng';
                    status = false;
                    return;
                }
            })
            return [message, status];
        }

        get submit_data() {
            return {
                note: this.note,
                status: this.status,
                bill_income_report_id: this.bill_income_report_id,
                bill_income_report_code: this.bill_income_report_code,
                note_reject: this.note_reject,
                details: this._details.map(val => val.submit_data)
            }
        }
    }
</script>
