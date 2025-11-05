<script>
    class InsurancePrincipleAdditional {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['release_time', 'total_insurance_number', 'total_insurance_country_number', 'insurance_fee', 'insurance_vat_money'];
            this.no_clear = [
                'no_set', 'no_clear', 'scope', 'mode'
            ];
            // this.step = step;
            this.mode = options.mode;
            this.scope = options.scope;
            this.insurance_number_currency_id = this.insurance_number_currency_id || 1;
            this.currency_id = this.currency_id || 1;
            this.convey = this.convey || 1;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this._release_time = form.release_time;
            }
        }

        get note() {
            return this._note;
        }

        set note(value) {
            this._note = value;
        }

        set insurance_number(value) {
            this._insurance_number = value;
        }

        get insurance_number() {
            return this._insurance_number ? roundNumber(this._insurance_number).toLocaleString('en') : 0;
        }

        // set currency_rate(value) {
        //     this._currency_rate = value;
        // }

        // get currency_rate() {
        //     return this._currency_rate ? roundNumber(this._currency_rate).toLocaleString('en') : 0;
        // }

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

        set nation_id(value) {
            this._nation_id = value;
        }

        get nation_id() {
            return this._nation_id;
        }


        get supplier_id() {
            return this._supplier_id;
        }

        set supplier_id(value) {
            this._supplier_id = value;
        }

        get release_time() {
            if (!this._release_time) return '';
            return moment(this._release_time, "YYYY-MM-DD HH:mm").format("HH:mm DD/MM/YYYY");
        }

        set release_time(value) {
            if (!value) return this._release_time = null;
            this._release_time = moment(value, "HH:mm DD/MM/YYYY").format("YYYY-MM-DD HH:mm");
        }

        set total_insurance_foreign_number(value) {
            this._total_insurance_foreign_number = value;
        }

        get total_insurance_foreign_number() {
            return this._total_insurance_foreign_number ? roundNumber(this._total_insurance_foreign_number).toLocaleString('en') : 0;
        }

        get total_insurance_country_number() {
            let number =  roundNumber(this.total_insurance_foreign_number, 2) * roundNumber(this.currency_rate, 2);
            return number ? roundNumber(number).toLocaleString('en') : 0;
        }

        get insurance_fee() {
            let number =  roundNumber(this.total_insurance_country_number, 2) * roundNumber(this.premium_rate, 2);
            return number ? roundNumber(number).toLocaleString('en') : 0;
        }

        set insurance_vat_percent(value) {
            this._insurance_vat_percent = value;
        }

        get insurance_vat_percent() {
            return this._insurance_vat_percent ? this._insurance_vat_percent : '';
        }

        get insurance_vat_money() {
            let number =  (roundNumber(this.insurance_vat_percent, 2) * roundNumber(this.insurance_fee, 2)) / 100;
            return number ? roundNumber(number).toLocaleString('en') : 0;
        }

        set deductible_level(value) {
            this._deductible_level = value;
        }

        get deductible_level() {
            return this._deductible_level ? roundNumber(this._deductible_level).toLocaleString('en') : '';
        }

        get total_insurance_number() {
            let number =  (roundNumber(this.insurance_fee, 2) + roundNumber(this.insurance_vat_money, 2)) - roundNumber(this.deductible_level, 2);
            return number ? roundNumber(number).toLocaleString('en') : 0;
        }

        get submit_data() {
            return {
                additional_code: this.additional_code,
                insurance_principle_contract_id: this.insurance_principle_contract_id,
                contract_code: this.contract_code,
                insurance_principle_form_id: this.insurance_principle_form_id,
                insurance_principle_form_code: this.insurance_principle_form_code,
                insurance_principle_form_after_id: this.insurance_principle_form_after_id,
                insurance_principle_form_after_code: this.insurance_principle_form_after_code,
                revision_date: this.revision_date,
                note: this.note,
                supplier_id: this.supplier_id,
                account_number: this.account_number,
                tax_code: this.tax_code,
                premium_rate: this.premium_rate,
                account_name: this.account_name,
                business_address: this.business_address,
                bank_name: this.bank_name,
                customer_mobile: this.customer_mobile,
                bank_province_id: this.bank_province_id,
                bank_branch: this.bank_branch,
                customer_contact_name: this.customer_contact_name,
                customer_contact_phone: this.customer_contact_phone,
                customer_contact_email: this.customer_contact_email,
                customer_agent_name: this.customer_agent_name,
                customer_agent_position: this.customer_agent_position,
                company_account_id: this.company_account_id,
                insurance_principle_request_id: this.insurance_principle_request_id,
                insurance_principle_request_code: this.insurance_principle_request_code,
                buy_contract2_id : this.buy_contract2_id,
                invoice2_id : this.invoice2_id,
                invoice2_date : this.invoice2_date,
                lc_number: this.lc_number,
                invoice2_code: this.invoice2_code,
                buy_contract2_code: this.buy_contract2_code,
                waybill_number: this.waybill_number,
                product_name: this.product_name,
                insurance_number: this._insurance_number,
                insurance_number_currency_id: this.insurance_number_currency_id,
                currency_id: this.currency_id,
                weight: this.weight,
                nation_id: this.nation_id,
                warehouse_id: this.warehouse_id,
                start_port_id: this.start_port_id,
                end_port_id: this.end_port_id,
                convey: this.convey,
                packaging_label: this.packaging_label,
                vehicle_number_name: this.vehicle_number_name,
                start_date: this.start_date,
                currency_rate: this.currency_rate,
                insurance_condition: this.insurance_condition,
                release_time: this._release_time,
                release_address: this.release_address,
                total_insurance_foreign_number: roundNumber(this.total_insurance_foreign_number),
                total_insurance_country_number: roundNumber(this.total_insurance_country_number),
                insurance_fee: roundNumber(this.insurance_fee),
                insurance_vat_percent: this.insurance_vat_percent,
                insurance_vat_money: roundNumber(this.insurance_vat_money),
                deductible_level: roundNumber(this.deductible_level),
                total_insurance_number: roundNumber(this.total_insurance_number),
                inspection_agency: this.inspection_agency,
                compensation_agency: this.compensation_agency,
                address_province_id: this.address_province_id,
                dealine_date: this.dealine_date,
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

        invoice2Modal = () => {
            let self = this;
            new BaseSearchModal({
                title: "Danh sách invoice",
                ajax: {
                    url: "{!! route('invoice2.searchData') !!}",
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d._type = 'all';
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Số Invoice"},
                    {data: 'created_by', title: "Người lập"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số Invoice"},
                    {data: 'created_by', search_type: "select", placeholder: "Người lập",
                        column_data: EMPLOYEES
                    },
                ]
            },
            function(obj) {
                self.addInvoice2(obj);
            }).open();
        }

        insurancePrincipleFormAfterModal = () => {
            let self = this;
            new BaseSearchModal({
                title: "Thông tin yêu cầu",
                ajax: {
                    url: "{!! route('insurance.principleFormAfter.searchData') !!}",
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.type = 'accept';
                        d.supplier_id = self.supplier_id;
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Mã phiếu"},
                    {data: 'invoice2_code', title: "Số Invoice"},
                    {data: 'contract_code', title: "Số hợp đồng"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                    {data: 'invoice2_code', search_type: "text", placeholder: "Số Invoice"},
                    {data: 'contract_code', search_type: "text", placeholder: "Số Hợp đồng"},
                ]
            },
            function(obj) {
                self.addinsurancePrincipleFormAfter(obj);
            }).open();
        }

        addInvoice2 = (obj) => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/orders/invoice2/${obj.id}/getDataForArrivedNotify3`,
                success: function(response) {
                    if (response.success) {
                        self.invoice2_code = response.data.code;
                        self.invoice2_id = response.data.id;
                        self.buy_contract2_id = response.data.buy_contract2_id;
                        self.buy_contract2_code = response.data.buy_contract2_code;
                        self.nation_id = response.data.nation_id;
                        self.start_port_id = response.data.start_port_id;
                        self.end_port_id = response.data.end_port_id;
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

        addinsurancePrincipleFormAfter = (obj) => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/insurance/additional-insurance/${obj.id}/getDataForPrincipleAdditional`,
                success: function(response) {
                    if (response.success) {
                        self.insurance_principle_form_after_id = response.data.id;
                        self.insurance_principle_form_after_code = response.data.code;
                        self.lc_number = response.data.lc_number;
                        self.invoice2_code = response.data.invoice2_code;
                        self.buy_contract2_code = response.data.buy_contract2_code;
                        self.buy_contract2_id = response.data.buy_contract2_id,
                        self.invoice2_id = response.data.invoice2_id,
                        self.waybill_number = response.data.waybill_number;
                        self.invoice2_date = response.data.invoice2_date;
                        self.product_name = response.data.product_name;
                        self.insurance_number_currency_id = response.data.insurance_number_currency_id;
                        self.insurance_number = response.data.insurance_number;
                        self.nation_id = response.data.nation_id;
                        self.warehouse_id = response.data.warehouse_id;
                        self.start_port_id = response.data.start_port_id;
                        self.end_port_id = response.data.end_port_id;
                        self.convey = response.data.convey;
                        self.packaging_label = response.data.packaging_label;
                        self.vehicle_number_name = response.data.vehicle_number_name;
                        self.start_date = response.data.start_date;
                        self.address_province_id = response.data.address_province_id;
                        self.release_address = response.data.supplier.fullname;
                        self.currency_id = response.data.currency_id;
                        self.inspection_agency = response.data.supplier.fullname;
                        self.compensation_agency = response.data.supplier.fullname + ' - ' + response.data.business_address + ' - ' + response.data.customer_mobile;
                        self.weight = response.data.weight;
                        self.total_insurance_foreign_number = response.data.total_insurance_foreign_number;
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
