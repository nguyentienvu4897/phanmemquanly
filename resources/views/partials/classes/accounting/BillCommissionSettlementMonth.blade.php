    @include('partials.classes.accounting.BillCommissionSettlementMonthEmployee');
<script>
    class BillCommissionSettlementMonth extends BaseClass {
        before(form) {
            this.no_set = ['sum_commission_month', 'date_to', 'date_accounting']
            this._employees = [];
        }

        after(form) {
            if (!this._date_to) this._date_to = form.date_to;
            if (!this._date_accounting) this._date_accounting = form.date_accounting;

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

        get date_to() {
            if (!this._date_to) return null;
            return moment(this._date_to, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date_to(value) {
            if (!value) return this._date_to = null;
            this._date_to = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
            this._date_accounting = this._date_to;
        }

        get date_accounting() {
            if (!this._date_accounting) return null;
            return moment(this._date_accounting, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date_accounting(value) {
            if (!value) return this._date_accounting = null;
            this._date_accounting = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        set employees (value) {
            console.log(value);
            this._employees = (value || []).map(val => new BillCommissionSettlementMonthEmployee(val, this));
        }

        get employees () {
            return this._employees;
        }

        get sum_commission_month () {
            return this._employees.reduce((acc, cur) => {
                return acc + (cur.sum_commission_month ?  parseFloat(cur.sum_commission_month) : 0)
            }, 0);
        }

        get submit_data() {
            return {
                date_to: this._date_to,
                department_settlement_id: this.department_settlement_id,
                part_settlement_id: this.part_settlement_id,
                date_accounting: this._date_accounting ? this._date_accounting : this._date_to,
                note: this.note,
                sum_commission_month: this.sum_commission_month,

                status: this.status,
                employees: JSON.stringify(this.employees.map(val => val.submit_data))
            }
        }

        changeDateTo = () => {
            this.employees = [];
        }


        get data_calculate_settlement() {
            return {
                date_to: this.date_to,
                department_settlement_id: this.department_settlement_id,
                part_settlement_id: this.part_settlement_id
            }
        }


        calculateSettlement = () => {
            let self = this;
            this.loading_calculate = true;
            sendRequest({
                type: 'POST',
                url: `/admin/accounting/bill_commission_settlement_months/calculate-settlement`,
                data: self.data_calculate_settlement,
                success: function(response) {
                    if (response.success) {
                        self.scope.errors = [];
                        self.employees = response.data;
                        console.log(self);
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
