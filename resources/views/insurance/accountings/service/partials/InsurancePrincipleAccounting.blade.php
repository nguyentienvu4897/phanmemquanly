<script>
    class InsurancePrincipleAccounting {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = [ 'total_before_tax', 'total_after_tax'];
            this.no_clear = [
                'no_set', 'no_clear', 'scope', 'mode'
            ];
            // this.step = step;
            this.mode = options.mode;
            this.scope = options.scope;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get note() {
            return this._note;
        }

        set note(value) {
            this._note = value;
        }

        get work_id() {
            return this._work_id;
        }

        set work_id(value) {
            this._work_id = value;
        }

        get cost_debt_id() {
            return this._cost_debt_id;
        }

        set cost_debt_id(value) {
            this._cost_debt_id = value;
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

        get customer() {
            return this._customer || [];
        }

        set customer(value) {
            this._customer = value;
        }

        get total_before_tax() {
            let number =  (roundNumber(this.insurance_fee, 2) - roundNumber(this.deductible_level, 2));
            return number ? roundNumber(number, 2).toLocaleString('en') : 0;
        }

        get total_after_tax() {
            let number =  (roundNumber(this.total_before_tax, 2) + roundNumber(this.insurance_vat_money, 2));
            return number ? roundNumber(number, 2).toLocaleString('en') : 0;
        }

        get supplier_id() {
            return this._supplier_id;
        }

        set supplier_id(value) {
            this._supplier_id = value;
        }

        get submit_data() {
            return {
                type: this.type,
                invoice_vat: this.invoice_vat,
                note: this.note,
                insurance_principle_accounting_request_code: this.insurance_principle_accounting_request_code,
                insurance_principle_accounting_request_id: this.insurance_principle_accounting_request_id,
                insurance_principle_contract_id: this.insurance_principle_contract_id,
                insurance_principle_contract_code: this.insurance_principle_contract_code,
                insurance_principle_form_code: this.insurance_principle_form_code,
                insurance_principle_form_id: this.insurance_principle_form_id,
                insurance_principle_additional_code: this.insurance_principle_additional_code,
                insurance_principle_additional_id: this.insurance_principle_additional_id,
                buy_contract2_code: this.buy_contract2_code,
                buy_contract2_id: this.buy_contract2_id,
                supplier_id: this.supplier_id,
                supplier_code: this.supplier_code,
                supplier_name: this.supplier_name,
                account_number: this.account_number,
                tax_code: this.tax_code,
                account_name: this.account_name,
                business_address:   this.business_address,
                bank_name: this.bank_name,
                customer_mobile: this.customer_mobile,
                bank_province_id: this.bank_province_id,
                bank_province_name: this.bank_province_name,
                bank_branch: this.bank_branch,
                customer_contact_name: this.customer_contact_name,
                customer_contact_phone: this.customer_contact_phone,
                customer_contact_email: this.customer_contact_email,
                customer_agent_name:  this.customer_agent_name,
                customer_agent_position: this.customer_agent_position,
                insurance_fee: roundNumber(this.insurance_fee, 2),
                deductible_level: roundNumber(this.deductible_level, 2),
                total_insurance_number: roundNumber(this.total_insurance_number, 2),
                insurance_vat_percent: roundNumber(this.insurance_vat_percent, 2),
                insurance_vat_money: roundNumber(this.insurance_vat_money, 2),
                total_before_tax: roundNumber(this.total_before_tax,2),
                total_after_tax: roundNumber(this.total_after_tax,2),
                account_dept: this.account_dept,
                account_has: this.account_has,
                cost_debt_id: this.cost_debt_id,
                work_id: this.work_id
            }
        }

        reset() {
            for (let key in this) {
                if (!this.no_clear.includes(key)) delete this[key];
            }
            this.triggerChange();
        }

        triggerChange() {
            if (this.scope) this.scope.$applyAsync();
            $('.select2').val('').trigger('change');
        }

        insurancePrincipleAccountingModal = () => {
            let self = this;
            new BaseSearchModal({
                title: "Tìm kiếm thông tin",
                ajax: {
                    url: "{!! route('insurance.principleAccountingRequest.searchDataAccouting') !!}",
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d._type = 'all';                 }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'insurance_principle_form_code', title: "Số đơn"},
                    {data: 'insurance_principle_additional_code', title: "Số phục lục"},
                    {data: 'buy_contract2_code', title: "Số hợp đồng mua"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã phiếu yêu cầu"},
                    {data: 'insurance_principle_additional_code', search_type: "text", placeholder: "Số đơn/PLBS"},
                    {data: 'buy_contract2_code', search_type: "text", placeholder: "Số Hợp đồng mua"},
                ]
            },
            function(obj) {
                self.addinsurancePrincipleAccounting(obj);
            }).open();
        }

        addinsurancePrincipleAccounting = (obj) => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/insurance/accounting-requests-insurance/${obj.id}/getDataForPrincipleAccounting`,
                success: function(response) {
                    if (response.success) {
                        self.insurance_principle_accounting_request_code = response.data.insurance_principle_accounting_request_code;
                        self.insurance_principle_accounting_request_id = response.data.insurance_principle_accounting_request_id;
                        self.insurance_principle_form_code = response.data.insurance_principle_form_code;
                        self.insurance_principle_form_id = response.data.insurance_principle_form_id;
                        self.insurance_principle_additional_code = response.data.insurance_principle_additional_code;
                        self.insurance_principle_additional_id = response.data.insurance_principle_additional_id;
                        self.insurance_principle_contract_id = response.data.insurance_principle_contract_id;
                        self.insurance_principle_contract_code = response.data.insurance_principle_contract_code;
                        self.buy_contract2_code = response.data.buy_contract2_code;
                        self.buy_contract2_id = response.data.buy_contract2_id;
                        self.supplier_id = response.data.supplier_id;
                        self.supplier_code = response.data.supplier_code;
                        self.supplier_name = response.data.supplier_name;
                        self.account_number = response.data.account_number;
                        self.tax_code = response.data.tax_code;
                        self.account_name = response.data.account_name;
                        self.business_address =   response.data.business_address;
                        self.bank_name = response.data.bank_name;
                        self.customer_mobile = response.data.customer_mobile;
                        self.bank_province_id = response.data.bank_province_id;
                        self.bank_province_name =  response.data.bank_province_name;
                        self.bank_branch =   response.data.bank_branch;
                        self.customer_contact_name = response.data.customer_contact_name;
                        self.customer_contact_phone = response.data.customer_contact_phone;
                        self.customer_contact_email = response.data.customer_contact_email;
                        self.customer_agent_name =   response.data.customer_agent_name;
                        self.customer_agent_position = response.data.customer_agent_position;
                        self.insurance_fee = response.data.insurance_fee;
                        self.deductible_level = response.data.deductible_level;
                        self.total_insurance_number = response.data.total_insurance_number;
                        self.insurance_vat_percent = response.data.insurance_vat_percent;
                        self.insurance_vat_money = response.data.insurance_vat_money;
                        toastr.success('Thêm thành công');
                        setTimeout(() => {
                            $('.select2').trigger('change');
                            $('.select-currency').trigger('change');
                        })

                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, self.scope);
        }
    }
</script>
