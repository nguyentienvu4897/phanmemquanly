<script>
    class InlandBuyContract2 {
        constructor(form, scope = null) {
			this.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
			this.no_set = ['created_at', 'total_cost', 'vat_cost', 'payed_cost', 'supplier', 'contract_type', 'payments'];
			this.templates = @json(App\Model\Common\ReportTemplate::getInlandBuyContract2Templates());
            this.scope = scope;
            if (form) {
                this.supplier = form.supplier;
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                if (form.created_at) this._created_at = form.created_at;
                this._contract_type = form.contract_type;
                this.payments = form.payments || [new InlandBuyContractPayment2({percent: 100}, this)];
            }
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
            return this.employee_create ? this.employee_create.info?.fullname : DEFAULT_USER.fullname;
        }

        set products(value) {
            this._products = (value || []).map((val, index) => new InlandBuyContractProduct2({...val, index: index}, this));
        }

        get products() {
            return this._products || [];
        }

        get payments() {
            return this._payments || [];
        }

        set payments(value) {
            this._payments = (value || []).map(val => new InlandBuyContractPayment2(val, this));
        }

        get summary() {
            return this._summary || {};
        }

        set summary(value) {
            this._summary = value;
            if (value && value.products) {
                let products = value.products;
                products.forEach(p => {
                    p.details = p.details.reduce((acc, cur) => {
                        return [...acc, ...cur.customers.map(val => ({...val, order_request: cur.order_request, summary_detail_id: val.id, type: 1, qty: val.adjusted_qty}))];
                    }, []);
                    if (p.addition > 0) p.details.push({qty: p.addition, type: 2});
                })
                this.products = products;
            }
        }

        get remain_percent() {
            let payed = (this.payments || []).reduce((acc, cur) => {
                return acc + cur._percent;
            }, 0);
            return 100 - payed;
        }

        checkPayment() {
            if (this.remain_percent > 0) {
                this.payments.push(new InlandBuyContractPayment2({percent: this.remain_percent}, this));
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
            this.payments = this.payments.map((val,index) => {
                return {...val, index: index + 1}
            }).filter(p => p._percent > 0)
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

        get total_cost() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_amount;
            }, 0);
        }

        get vat_percent() {
            return this._vat_percent ? this._vat_percent.toLocaleString('en') : 0;
        }
        set vat_percent(value) {
            this._vat_percent = parseNumberString(value);
            if (this._vat_percent > 99) this._vat_percent = 99;
        }

        get vat_cost() {
            return roundNumber(this.total_cost * (this._vat_percent || 0) / 100, 0);
        }

        get payed_cost() {
            return roundNumber(this.total_cost + this.vat_cost, 0);
        }

        get lang() {
            return this._lang;
        }

        set lang(value) {
            this._lang = value;
            this.template = this.buy_templates[this.lang];
            if (this.scope) this.scope.$applyAsync();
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
                this.account_number = this._supplier.account_number;
                this.account_name = this._supplier.account_name;
                this.bank_name = this._supplier.bank_name;
                this.bank_province_id  = this._supplier.bank_province_id;
                this.bank_branch = this._supplier.bank_branch;
                this.supplier_banks = value.supplier_banks;
            }
        }

        get contract_type() {
            return this._contract_type;
        }

        set contract_type(value) {
            if (value == this._contract_type) return this._contract_type = value;
            let tmp = this._contract_type;
            this._contract_type = value;
            if (!this.template) {
                this.setTemplate();
            } else {
                let self = this;
                swal({
                    title: "Thông tin mẫu in sẽ bị thay đổi!",
                    text: "Bạn có chắc chắn muốn thực hiện?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function (isConfirm) {
                    if (isConfirm) {
                        self.setTemplate();
                    } else {
                        self._contract_type = tmp;
                        if (self.scope) {
                            self.scope.$applyAsync();
                            $('.select2').trigger('change');
                        }
                    }
                })
            }
        }

        setTemplate() {
            if (!this.contract_type) this.template = '';
            else {
                let template = (this.templates.find(val => val.id == this.contract_type) || {}).template;
                this.template = template;
            }
            if (this.scope) this.scope.$applyAsync();
        }

        get submit_data() {
            return {
                inland_order_summary2_id: this.inland_order_summary2_id,
                contract_type: this.contract_type,
                template: this.template,
                deputy_id: this.deputy_id,
                deputy_name: this.deputy_name,
                deputy_role: this.deputy_role,
                supplier_id: this.supplier_id,
                supplier_type: this.supplier.type,
                company_account_id: this.company_account_id,
                account_number: this.account_number,
                account_name: this.account_name,
                bank_name: this.bank_name,
                bank_province_id: this.bank_province_id,
                bank_branch: this.bank_branch,
                supplier_bank_id: this.supplier_bank_id,
                payments: this.payments.map(val => val.submit_data),
                products: this.products.map(val => val.submit_data),
                total_cost: this.total_cost,
                vat_percent: this._vat_percent || 0,
                vat_cost: this.vat_cost,
                payed_cost: this.payed_cost,
            };
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

		updatePrice(data) {
            if (!this.products || !this.products.length) return;
            this.products.forEach(product => {
                let price = data.find(val => val && val.product_id == product.product_id && val.unit_id == product.unit_id);
                if (price) product.price = price.price;
            })
        }
    }
</script>
