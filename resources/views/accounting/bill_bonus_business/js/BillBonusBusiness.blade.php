@include('partials.classes.accounting.BillCommissionSettlementMonthEmployee');
<script>
    class BillBonusBusiness{
        constructor(form, options = {mode: 'edit', scope}) {
			this.no_set = ['total_bonus'];
            this.scope = options.scope;
            this.mode = options.mode;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
            if (form.created_at) this._created_at = form.created_at;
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

        set contract_code(value) {
            this._contract_code = value;
        }


        get contract_code() {
            return this._contract_code;
        }

        get date_to() {
            if (!this._date_to) return null;
            return moment(this._date_to, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date_to(value) {
            if (!value) return this._date_to = null;
            this._date_to = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get accounting_date() {
            if (!this._accounting_date) return null;
            return moment(this._accounting_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set accounting_date(value) {
            if (!value) return this._accounting_date = null;
            this._accounting_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        set bill_contracts (value) {
            this._bill_contracts = (value || []).map(val => new BillBonusBusinessContract(val, this));
        }

        get bill_contracts () {
            return this._bill_contracts || [];
        }

        get settlement_number () {
            return this._bill_contracts.reduce((acc, cur) => {
                return acc + (cur._settlement_number)
            }, 0);
        }

        get month_bonus_number () {
            return this._bill_contracts.reduce((acc, cur) => {
                return acc + roundNumber(cur.month_bonus_number)
            }, 0);
        }

        get quarterly_bonus_number () {
            return this._bill_contracts.reduce((acc, cur) => {
                return acc + roundNumber(cur.quarterly_bonus_number)
            }, 0);
        }

        get total_bonus () {
            return this._bill_contracts.reduce((acc, cur) => {
                return acc + roundNumber(cur.total_bonus)
            }, 0);
        }

        get cost_debt() {
            return this._cost_debt;
        }

        set cost_debt(value) {
            this._cost_debt = value;
        }

        get submit_data() {
            return {
                date_to: this._date_to,
                type: this.type,
                employee_id: this.employee_id,
                department_settlement_id: this.department_settlement_id,
                accounting_obj_id: (this.type == 1) ? this.employee_id : this.accounting_obj_id,
                accounting_date: this._accounting_date,
                month_percent: this.month_percent,
                quarterly_percent: this.quarterly_percent,
                month_work_id: this.month_work_id,
                quarterly_work_id: this.quarterly_work_id,
                debt_account: this.debt_account,
                has_account: this.has_account,
                cost_debt: this.cost_debt,
                note: this.note,
                total_bonus: this.total_bonus,
                bill_contracts: JSON.stringify(this.bill_contracts.map(val => val.submit_data))
            }
        }

        changeDateTo = () => {
            this.employee_id = '';
            this.department_settlement_id = '';
            this.bill_contracts = [];
            setTimeout(() => {
                $('.employee_id').val(null).trigger('change');
            })
        }


        get data_settlement() {
            return {
                date_to: this.date_to,
                type: this.type,
                employee_id: this.employee_id
            }
        }

        get data_settlement_department() {
            return {
                date_to: this.date_to,
                type: this.type,
                department_settlement_id: this.department_settlement_id
            }
        }


        contractSettlement = () => {
            let self = this;
            let datas = {};
           this.loading_calculate = true;
            if (!self.date_to) {
                this.employee_id = '';
                this.department_settlement_id = '';
                toastr.warning('Vui lòng chọn hạch toán đến ngày');
            } else {
                if (this.type == 1) {
                    datas = self.data_settlement;
                } else {
                    datas = self.data_settlement_department;
                }
                

                sendRequest({
                    type: 'POST',
                    url: `/admin/accounting/bill_bonus_business/contract-settlement`,
                    data: datas,
                    success: function(response) {
                        if (response.success) {
                            self.scope.errors = [];
                            self.bill_contracts = response.data;
                            toastr.success('Thêm thành công');
                        } else {
                            // self.scope.errors = response.errors;
                            //toastr.warning(response.message);
                            toastr.warning('Có lỗi xảy ra');
                        }
                    },
                }, self.scope);
            }
           this.loading_calculate = false;
        }

        getContractLink = (contract) => {
            let link = '';
            if (contract.contractable_type == @json(\App\Contract::class)) {
                if (contract.contractable_type == 1) {
                    link = '/admin/contracts/' + contract.contractable_id + '/show';
                } else if (contract.contractable_type == 2) {
                    link = '/admin/sale/sale_orders/' + contract.contractable_id + '/show';
                } else if (contract.contractable_type == 3) {
                    link = '/admin/sale/rule_contracts/' + contract.contractable_id + '/show';
                } else if (contract.contractable_type == 4) {
                    link = '/admin/sale/liquidation_contracts/' + contract.contractable_id + '/show';
                } else if (contract.contractable_type == 5) {
                    link = '/admin/sale/liquidation_orders/' + contract.contractable_id + '/show';
                } else if (contract.contractable_type == 6) {
                    link = '/admin/sale/contract_addition_annexes/' + contract.contractable_id + '/show';
                } else if (contract.contractable_type == 7) {
                    link = '/admin/sale/rule_contract_annexes/' + contract.contractable_id + '/show';
                } else {
                    link = '#';
                }
            } else if (contract.contractable_type == @json(\App\Model\Sale\ServiceContract::class)) {
                link = '/admin/sale/service_contracts/' + contract.contractable_id + '/show';
            } else if (contract.contractable_type == @json(\App\Model\Sale\Firm\Contract\FirmContract::class)) {
                link = '/admin/sale/firm-contracts/' + contract.contractable_id;
            }
            return `<a href="${link}" title="Xem" target="_blank" >${contract.contractable_code}</a>`;
        }

        getExportableLink = (contract) => {
            let link = '';
            if (contract.exportable_type == @json(\App\Model\Warehouse\ProductExport::class)) {
                link = '/admin/warehouse/product_exports/' + contract.exportable_id + '/show';
            } else if (contract.exportable_type == @json(\App\Model\Warehouse\BorrowSell::class)) {
                link = '/admin/warehouse/borrow_sells/' + contract.exportable_id + '/show';
            }
            return `<a href="${link}">${contract.exportable_code}</a>`;
        }

        getExportableRequestLink = (contract) => {
            let link = '';
            if (contract.exportable_type == @json(\App\Model\Warehouse\ProductExport::class)) {
                link = '/admin/warehouse/product_export_requests/' + contract.exportable_request_id + '/show';
            } else if (contract.exportable_type == @json(\App\Model\Warehouse\BorrowSell::class)) {
                link = '/admin/warehouse/borrow_sell_requests/' + contract.exportable_request_id + '/show';
            }
            return `<a href="${link}">${contract.exportable_request_code}</a>`;
        }

    }
</script>
