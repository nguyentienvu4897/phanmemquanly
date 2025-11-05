@include('partials.classes.IncomeExpenditure.BillPaymentRequestDetail')
<script>

    class BillPaymentRequest extends BaseClass {

        before(form) {
            this.no_set = ['to_date'];
            this._details = [];
            this.type_money_id = 1;
        }

        after(form) {
            if (this.has_contract == undefined) {
                this.has_contract = 1;
            }
            this._to_date = form.to_date ? moment(form.to_date, "YYYY-MM-DD").format("YYYY-MM-DD") : null;
        }

        get disabled_work() {
            return ![1,2,3,4,5].includes(this.status);
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator_id () {
            return this.employee_create ? this.employee_create.id : DEFAULT_USER.id;
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get is_foreign() {
            return this.type_money_id && this.type_money_id != 1;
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

        set type_money_id(value) {
            this._type_money_id = value;
            let objectIndex = TYPE_MONEYS.findIndex(obj => obj.id == this.type_money_id);
            if (objectIndex === -1) return '';
            this._exchange_rate = TYPE_MONEYS[objectIndex].exchange_rate;
        }

        get type_money_id() {
            return this._type_money_id;
        }

        set details(value) {
            this._details = (value || []).map(obj => new BillPaymentRequestDetail(obj, this));
        }

        get details() {
            return this._details;
        }

        set exchange_rate(value) {
            this._exchange_rate = value ? parseNumberString(value) : 0;
        }

        get exchange_rate() {
            return this._exchange_rate ? roundNumber(this._exchange_rate).toLocaleString('en') : 0;
        }

        addDetail(object = {}) {
            let objIndex = this._details.findIndex(val => val.contract_id && object.id === val.contract_id);
            if (objIndex === -1) {
                this._details.push(new BillPaymentRequestDetail(object, this));
            }
        }

        removeDetail(index) {
            this._details.splice(index, 1);
        }

        get type_supplier_has_contract() {
            return this.type == 1 && this.has_contract == 1;
        }

        get type_supplier_not_contract() {
            return this.type == 1 && this.has_contract == 0;
        }

        get type_supplier () {
            return this.type == 1 || (this.type == 10 && this.type_object == 3);
        }

        get type_supplier_cash() {
            return this.type_supplier && this.type_payment == 1;
        }

        get type_supplier_transfer() {
            return this.type_supplier && this.type_payment == 2;
        }

        get type_supplier_transfer_foreign () {
            return this.type_supplier && this.type_payment == 2 && this.supplier_type == 3;
        }

        get type_supplier_transfer_inland () {
            return this.type_supplier && this.type_payment == 2 && this.supplier_type && this.supplier_type != 3;
        }

        get type_customer() {
            return this.type == 2 || this.type == 3 || (this.type == 10 && this.type_object == 1) ;
        }

        get type_customer_has_contract() {
            return this.type == 2 || this.type == 3 ;
        }

        get type_customer_cash() {
            return this.type_customer && this.type_payment == 1;
        }

        get type_customer_transfer() {
            return this.type_customer && this.type_payment == 2;
        }

        get type_employee () {
            return (this.type == 10 && this.type_object == 2);
        }

        get type_employee_has_contract () {
            return this.type == 6;
        }

        get type_employee_has_contract_transfer () {
            return this.type_employee_has_contract && this.type_payment == 2;
        }

        get type_employee_cash () {
            return this.type_employee && this.type_payment == 1;
        }

        get type_employee_transfer() {
            return this.type_employee && this.type_payment == 2;
        }

        get type_has_debt () {
            return this.type == 1 || this.type == 2 || this.type == 3 || this.type == 6 || this.type == 12;
        }

        get type_not_action () {
            return (this.type_supplier_transfer && this.type_supplier_not_contract) || (this.type == 10 && this.type_payment == 2) || this.type_delivery;
        }


        // chi vận chuyển
        get type_delivery () {
            return (this.type == 12);
        }

        get type_delivery_transfer () {
            return this.type_delivery && this.type_payment == 2;
        }

        get type_money_name () {
            let objectIndex = TYPE_MONEYS.findIndex(obj => obj.id == this.type_money_id);
            if (objectIndex === -1) return '';
            return TYPE_MONEYS[objectIndex].name;
        }

        get total_payment_money_request() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._payment_money_request || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get total_payment_money_manage() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._payment_money_manage || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get total_payment_money_accountant_debt() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._payment_money_accountant_debt || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get total_payment_money_chief_accountant() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._payment_money_chief_accountant || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get count_total_cost_transition() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._total_cost_transition || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get count_money_payed() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._money_payed || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get total_payment_money() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._payment_money || 0)
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get total_payment_money_request_exchange() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._payment_money_request_exchange || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get total_payment_money_real() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat (cur._payment_money_real || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        get total_payment_money_real_exchange() {
            let total = this._details.reduce((acc, cur) => {
                return acc + parseFloat(cur._payment_money_real_exchange || 0);
            }, 0);
            return total ? roundNumber(total, 2).toLocaleString('en') : 0;
        }

        changeBank = () => {
            let bank = this.banks.find(val => val.id == this.bank_id);
            if (bank) {
                this.account_name = bank.account_name ;
                this.account_number = bank.account_number;
                this.bank_name = bank.bank_name;
                this.swift_code = bank.swift_code;
                this.iban_number = bank.iban;
                this.bank_address = bank.address;
            } else {
                this.account_name = '';
                this.account_number = '';
                this.bank_name = '';
                this.swift_code = '';
                this.iban_number = '';
                this.bank_address = '';
            }

        }

        changeMidBank = () => {
            let bank = this.mid_banks.find(val => val.id == this.mid_bank_id);
            if (bank) {
                this.mid_account_name = bank.account_name;
                this.mid_account_number = bank.account_number;
                this.mid_bank_name = bank.bank_name;
                this.mid_swift_code = bank.swift_code;
                this.mid_iban_number = bank.iban;
                this.mid_bank_address = bank.address;
            } else {
                this.mid_account_name = '';
                this.mid_account_number = '';
                this.mid_bank_name = '';
                this.mid_swift_code = '';
                this.mid_iban_number = '';
                this.mid_bank_address = '';
            }
        }

        clearInfoBank = () => {
            let array = ['supplier_id','supplier_name','supplier_code','bank_id', 'mid_bank_id', 'account_number', 'account_name', 'bank_name', 'swift_code', 'iban_number', 'bank_address',
                'mid_account_number', 'mid_account_name', 'mid_bank_name', 'mid_swift_code', 'mid_iban_number', 'mid_bank_address'
            ];
            this.banks = [];
            this.mid_banks = [];
            let self = this;
            array.forEach(function (val) {
                self[val] = ''
            });
        }

        changeForm = () => {
            if (!this.type_delivery) {
                this.details = [new BillPaymentRequestDetail({}, this)]
            } else {
                this.details = [];
            }
            this.clearInfoBank();
            if (this.type_employee_has_contract_transfer) {
                this.scope.addInfoEmployee({id: this.creator_id});
            }
        }

        get is_valid_money() {
            let status = true;
            this._details.forEach((val) => {
                if (!val.is_valid_money) {
                    status = false;
                    return;
                }
            })
            return status;
        }

        //
        get need_payment_details() {
            return this.details.filter(val => val.need_payment);
        }

        get check_all() {
            return this.need_payment_details.length == this.details.length;
        }

        set check_all(value) {
            this.details.forEach(val => {
                val.need_payment = !!value;
            });
        }

        get to_date() {
            if (!this._to_date) return '';
            return moment(this._to_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set to_date(value) {
            if (!value) return this._to_date = null;
            this._to_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get total_details() {
            let total_payment_money = this.details.reduce((acc, cur) => {
                return acc + Number(cur._payment_money || 0);
            }, 0)

            let total_payment_money_request = this.details.reduce((acc, cur) => {
                return acc + Number(cur._payment_money_request || 0);
            }, 0)

            let total_payment_money_request_exchange = this.details.reduce((acc, cur) => {
                return acc + Number(cur._payment_money_request_exchange || 0);
            }, 0)

            let total_payment_money_manage = this.details.reduce((acc, cur) => {
                return acc + Number(cur._payment_money_manage || 0);
            }, 0)

            let total_payment_money_manage_exchange = this.details.reduce((acc, cur) => {
                return acc + Number(cur._payment_money_manage_exchange || 0);
            }, 0)

            let total_payment_money_accountant_debt = this.details.reduce((acc, cur) => {
                return acc + Number(cur._payment_money_accountant_debt || 0);
            }, 0)

            let total_payment_money_accountant_debt_exchange = this.details.reduce((acc, cur) => {
                return acc + Number(cur._payment_money_accountant_debt_exchange || 0);
            }, 0)

            let total_payment_money_chief_accountant = this.details.reduce((acc, cur) => {
                return acc + Number(cur._payment_money_chief_accountant || 0);
            }, 0)

            let total_payment_money_chief_accountant_exchange = this.details.reduce((acc, cur) => {
                return acc + Number(cur._payment_money_chief_accountant_exchange || 0);
            }, 0)

            let total_money_approve = this.details.reduce((acc, cur) => {
                return acc + Number(cur._money_approve || 0);
            }, 0)

            let total_money_approve_exchange = this.details.reduce((acc, cur) => {
                return acc + Number(cur._money_approve_exchange || 0);
            }, 0)

            return {
                total_payment_money : total_payment_money,
                total_payment_money_request : total_payment_money_request,
                total_payment_money_request_exchange : total_payment_money_request_exchange,
                total_payment_money_manage : total_payment_money_manage,
                total_payment_money_manage_exchange : total_payment_money_manage_exchange,
                total_payment_money_accountant_debt : total_payment_money_accountant_debt,
                total_payment_money_accountant_debt_exchange : total_payment_money_accountant_debt_exchange,
                total_payment_money_chief_accountant : total_payment_money_chief_accountant,
                total_payment_money_chief_accountant_exchange : total_payment_money_chief_accountant_exchange,
                total_money_approve : total_money_approve,
                total_money_approve_exchange : total_money_approve_exchange,
            }
        }

        get submit_data() {
            return {
                supplier_type: this.supplier_type,
                type: this.type,
                type_payment: this.type_payment,
                reason: this.reason,
                note: this.note,
                note_accountant_dept: this.note_accountant_dept,
                note_chief_accountant: this.note_chief_accountant,
                note_board_of_manager: this.note_board_of_manager,
                type_money_id: this.type_money_id,
                exchange_rate: this._exchange_rate,
                status: this.status,
                has_contract: this.has_contract,
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                customer_code: this.customer_code,

                supplier_id: this.supplier_id,
                supplier_code: this.supplier_code,
                supplier_name: this.supplier_name,

                employee_id: this.employee_id,
                employee_code: this.employee_code,
                employee_name: this.employee_name,

                account_number: this.account_number,
                account_name: this.account_name,
                bank_name: this.bank_name,
                bank_branch: this.bank_branch,
                bank_province_id: this.bank_province_id,
                bank_province_name: this.bank_province_name,

                bank_id: this.bank_id,
                bank_address: this.bank_address,
                swift_code: this.swift_code,
                iban_number: this.iban_number,

                mid_bank_id: this.mid_bank_id,
                mid_account_name: this.mid_account_name,
                mid_account_number: this.mid_account_number,
                mid_bank_name: this.mid_bank_name,
                mid_bank_address: this.mid_bank_address,
                mid_swift_code: this.mid_swift_code,
                mid_iban_number: this.mid_iban_number,
                cost: this.cost,
                type_object: this.type_object,
                to_date: this._to_date,
                details: this._details.map(val => val.submit_data)
            }
        }
    }
</script>
