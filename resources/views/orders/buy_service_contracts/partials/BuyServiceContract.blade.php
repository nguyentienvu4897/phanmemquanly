<script>
    class BuyServiceContract {
        constructor(form, options = {mode: 'edit'}) {
            this.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
            this.no_set = ['created_at', 'payed_cost', 'lang', 'payments', 'date', 'summary'];
            this.templates = @json(\App\Model\Common\ReportTemplate::getBuyContract2Templates());
            this.payment_methods = INLAND_PAYMENT_METHODS;
            this.scope = options.scope;
            this.mode = options.mode;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                if (form.created_at) this._created_at = form.created_at;
                this.lang = form.lang;
                this.payments = form.payments || [new BuyServiceContractPayment({percent: 100}, this)];
                this.signer = form.signer || {};
            }

            if (!this._date) this._date = form.date ? moment(form.date, 'YYYY-MM-DD').format("YYYY-MM-DD") : moment().format("YYYY-MM-DD");
            if (!this.buy_service_requests) this.buy_service_requests = [];
        }

        set date (value) {
            this._date = value ? moment(value, 'DD/MM/YYYY').format("YYYY-MM-DD") : null;
        }

        get date () {
            return moment(this._date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        get created_at() {
            if (!this._created_at) return moment().format("DD/MM/YYYY");
            return moment(this._created_at, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set created_at(value) {
            if (!value) return this._created_at = null;
            this._created_at = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }


        // set buy_service_request (value)
        // {
        //     if (value) {
        //         this.note = value.note;
        //         this.vat_percent = value.vat_percent;
        //         this.details = value.details;
        //     }
        // }

        set details(value) {
            this._details = (value || []).map((val, index) => new BuyServiceContractDetail({...val, index: index}, this));
            console.log(this._details);
        }

        get details() {
            if (this.mode != 'show') {
                return (this._details || []).filter(val => val.available_qty > 0);
            }
            return this._details || [];

        }


        get payments() {
            return this._payments || [];
        }

        set payments(value) {
            this._payments = (value || []).map(val => new BuyServiceContractPayment(val, this));
        }

        get remain_percent() {
            let payed = (this.payments || []).reduce((acc, cur) => {
                return acc + cur._percent;
            }, 0);
            return 100 - payed;
        }

        checkPayment() {
            if (this.remain_percent > 0) {
                this.payments.push(new BuyServiceContractPayment({percent: this.remain_percent}, this));
            } else {
                let temp = [];
                for (let i = 0; i < this.payments.length; i++) {
                    let payment = this.payments[i];
                    let remain = this.getRemainPercent(payment);
                    if (remain < payment._percent) {
                        if (remain > 0) {
                            payment.percent = remain;
                            temp.push(payment);
                        }
                        break;
                    } else temp.push(payment);
                }
                this._payments = temp;
            }
        }

        getRemainPercent(current_payment) {
            let payed = 0;
            if (!this.payments) return 100;
            for (let i = 0; i < this.payments.length; i++) {
                if (this.payments[i] == current_payment) break;
                payed += this.payments[i]._percent;
            }
            return 100 - payed;
        }

        getRemainPayment(current_payment) {
            let payed = 0;
            if (!this.payments) return this.payed_cost;
            for (let i = 0; i < this.payments.length; i++) {
                if (this.payments[i] == current_payment) break;
                payed += this.payments[i]._amount;
            }
            return this.payed_cost - payed;
        }


        get vat_percent() {
            return this._vat_percent ? this._vat_percent.toLocaleString('en') : 0;
        }
        set vat_percent(value) {
            this._vat_percent = parseNumberString(value);
            if (this._vat_percent > 100) this._vat_percent = 100;
        }



        get payed_cost() {
            return roundNumber(this.summary.amount_after_vat, 4);
        }

        get deputy_id() {
            return this._deputy_id;
        }

        set deputy_id(value) {
            this._deputy_id = value;
            if (!this.supplier || !this.supplier.deputies || !this.supplier.deputies.length) return;
            let deputy = this.supplier.deputies.find(val => val.id == this.deputy_id);
            if (deputy) {
                this.deputy_name = deputy.name;
                this.deputy_role = deputy.role;
            } else {
                this.deputy_name = '';
                this.deputy_role = '';
            }
        }

        get supplier() {
            return this._supplier;
        }

        set supplier(value) {
            this._supplier = value;
            if (this._supplier) {
                this.supplier_phone = value.mobile;
                if (this._supplier.deputies && this._supplier.deputies.length == 1) {
                    this.deputy_id = this._supplier.deputies[0]?.id;
                }
            }
        }

        get lang() {
            return this._lang;
        }

        set lang(value) {
            this._lang = value;
            this.template = this.templates.find(val => val.code == value)?.template;

        }

        get summary () {
            let amount = (this._details || []).reduce((acc, cur) => {
                return acc + Number(cur.amount || 0);
            }, 0);

            let vat_cost = (this.vat_percent || 0) * amount / 100;

            let amount_after_vat = amount + vat_cost;

            return {
                vat_cost: vat_cost,
                amount: amount,
                amount_after_vat: amount_after_vat,
            }
        }

        buyServiceRequestModal () {
            let self = this;
            new BaseSearchModal({
                title: 'Phiếu yêu cầu mua dịch vụ',
                ajax: {
                    url: "{!! route('buyServiceRequest.searchData') !!}",
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.type = 'can_create_contract'
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', orderable: false, title: "Mã phiếu"},
                    {data: 'created_at', orderable: true, title: "Ngày tạo"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                ]
            },
            function(obj) {
                self.addBuyServiceRequest(obj);
            }).open();
        }

        addBuyServiceRequest (obj) {
            let self = this;
            if (!this.buy_service_requests) this.buy_service_requests = [];
            if ((self.buy_service_requests || []).find(val => val.id == obj.id)) {
                toastr.warning('Phiếu yêu cầu đã được chọn');
                return false;
            }
            sendRequest({
                type: 'get',
                url: `/admin/orders/buy-service-request/${obj.id}/getDataForContract`,
                success: function(response) {
                    if (response.success) {
                        self.buy_service_requests.push(response.data);
                        self.getAddData();
                        toastr.success(response.message);
                    } else {
                        self.scope.errors = response.errors;
                        toastr.warning(response.message);
                        self.scope.loading = false;
                    }
                },
            }, self.scope)
        }

        getAddData() {
            let count = this.buy_service_requests.length;
            if (count == 1) {
                this.vat_percent = this.buy_service_requests[0].vat_percent;
            }
            let details = [];
            const detailsMap = new Map();
            (this.buy_service_requests || []).forEach(item => {
                if (item && item.details) {
                    item.details.forEach(detail => {
                        const key = `${detail.cost_id}-${detail.price}`;

                        if (detailsMap.has(key)) {
                            let existingDetail = detailsMap.get(key);
                            existingDetail.qty += detail.qty;
                            existingDetail.requests.push(detail);
                        } else {
                            detailsMap.set(key, { ...detail, requests: [
                                {
                                    ...detail,
                                    buy_service_request_detail_id: detail.id,
                                    buy_service_request_id: detail.buy_service_request.id,
                                    buy_service_request_code: detail.buy_service_request.code
                                }
                            ] });
                        }
                    });
                }
            });
            this.detailsMap = detailsMap;
            details = Array.from(detailsMap.values());
            this.details = details;
        }

        removeRequest (index, request) {
            this.buy_service_requests.splice(index, 1);
            if (request && request.details) {
                request.details.forEach(reqDetail => {
                    const key = `${reqDetail.cost_id}-${reqDetail.price}`;
                    if (this.detailsMap.has(key)) {
                        let existingDetail = this.detailsMap.get(key);
                        existingDetail.qty -= reqDetail.qty;
                        existingDetail.requests = existingDetail.requests.filter(detail => detail !== reqDetail);
                        if (existingDetail.qty <= 0 || existingDetail.requests.length === 0) {
                            this.detailsMap.delete(key);
                        } else {
                            this.detailsMap.set(key, existingDetail);
                        }
                    }
                });
                this.details = Array.from(this.detailsMap.values());
            }
        }

        get buy_service_request_ids () {
            return this.buy_service_requests.map(val => val.buy_service_request_id);
        }

        get submit_data() {
            return {
                code: this.code,
                date: this._date,
                supplier_type: this.supplier_type,
                supplier_id: this.supplier_id,
                supplier_name: this.supplier_name,
                supplier_phone: this.supplier_phone,
                account_number: this.account_number,
                account_name: this.account_name,
                bank_name: this.bank_name,
                bank_province_id: this.bank_province_id,
                branch_province_name: this.branch_province_name,
                bank_branch: this.bank_branch,
                deputy_id: this.deputy_id,
                deputy_name: this.deputy_name,
                deputy_role: this.deputy_role,
                currency: this.currency,
                currency_id: this.currency_id,
                lang: this.lang,
                template: this.template,
                payments: this.payments.map(val => val.submit_data),
                details: this.details.map(val => val.submit_data),
                payed_cost: this.payed_cost,
                note: this.note,
                type: this.type,
                summary: this.summary,
                buy_service_request_ids: this.buy_service_request_ids,
                signer_id: this.signer.id,
                signer_role_id: this.signer_role_id,
                // approver_id: this.approver_id,
                company_account_id: this.company_account_id,
                vat_percent: this.vat_percent,
            };
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }




    }
</script>
