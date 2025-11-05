<script>
    class InsurancePrincipleRequest {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = [];
            this.no_clear = [
                'no_set', 'no_clear', 'scope', 'mode'
            ];
            // this.step = step;
            this.mode = options.mode;
            this.scope = options.scope;
            this.insurance_number_currency_id = this.insurance_number_currency_id || 1;
            this.currency_id = this.currency_id || 1;
            this.convey = this.convey || '';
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

        set insurance_number(value) {
            this._insurance_number = value;
        }

        get insurance_number() {
            return this._insurance_number ? roundNumber(this._insurance_number, 2).toLocaleString('en') : 0;
        }

        set total_insurance_number(value) {
            this._total_insurance_number = value;
        }

        get total_insurance_number() {
            return this._total_insurance_number ? roundNumber(this._total_insurance_number, 2).toLocaleString('en') : 0;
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

        get submit_data() {
            return {
                insurance_principle_contract_id: this.insurance_principle_contract_id,
                contract_code: this.contract_code,
                contract_signing_date: this.contract_signing_date,
                note: this.note,
                supplier_id: this.supplier_id,
                account_number: this.account_number,
                tax_code: this.tax_code,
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
                lc_number: this.lc_number,
                invoice2_code: this.invoice2_code,
                buy_contract2_code: this.buy_contract2_code,
                waybill_number: this.waybill_number,
                package_number: this.package_number,
                weight: this.weight,
                product_name: this.product_name,
                insurance_number: roundNumber(this.insurance_number),
                insurance_number_currency_id: this.insurance_number_currency_id,
                currency_id: this.currency_id,
                nation_id: this.nation_id,
                warehouse_id: this.warehouse_id,
                start_port_id: this.start_port_id,
                end_port_id: this.end_port_id,
                convey: this.convey,
                packaging_label: this.packaging_label,
                queuing_method: this.queuing_method,
                shipping_method: this.shipping_method,
                vehicle_number_name: this.vehicle_number_name,
                start_date: this.start_date,
                total_insurance_number: roundNumber(this.total_insurance_number),
                address_province_id: this.address_province_id,
                dealine_date: this.dealine_date,
                buy_contract2_id: this.buy_contract2_id,
                invoice2_id: this.invoice2_id,
                invoice2_date: this.invoice2_date,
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
                    {data: 'buy_contract2_code', title: "Số hợp đồng"},
                    {data: 'created_by', title: "Người lập"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số Invoice"},
                    {data: 'contract_code', search_type: "text", placeholder: "Hợp đồng"},
                    {data: 'created_by', search_type: "select", placeholder: "Người lập",
                        column_data: EMPLOYEES
                    },
                ]
            },
            function(obj) {
                self.addInvoice2(obj);
            }).open();
        }

        addInvoice2 = (obj) => {
            let self = this;
            sendRequest({
                type: 'GET',
                url: `/admin/orders/invoice2/${obj.id}/getDataForArrivedNotify3`,
                success: function(response) {
                    if (response.success) {
                        self.invoice2_id = response.data.id;
                        self.invoice2_date = response.data.invoice_date;
                        self.invoice2_code = response.data.code;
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

        changeInsuranceNumber() {
            this.total_insurance_number = this.insurance_number;
        }
    }
</script>
