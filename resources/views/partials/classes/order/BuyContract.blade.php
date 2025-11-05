<script>
    class BuyContract {
        constructor(form, scope = null) {
			this.no_set = ['created_at', 'total_cost', 'total_product_cost', 'vat_cost', 'payed_cost', 'supplier', 'lang', 'payments'];
			this.payment_methods = BUY_CONTRACT_PAYMENT_METHODS;
			this.buy_templates = {
				1: {
					en: @json(\App\Model\Common\ReportTemplate::find(20)).template,
					vi: @json(\App\Model\Common\ReportTemplate::find(19)).template
				},
				2: {
					en: @json(\App\Model\Common\ReportTemplate::find(24)).template,
					vi: @json(\App\Model\Common\ReportTemplate::find(23)).template
				},
			};
            this.scope = scope;
            if (form) {
                this.supplier = form.supplier;
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                if (form.created_at) this._created_at = form.created_at;
                if (!this.type) this.type = 1;
                this.lang = form.lang;
                this.payments = form.payments || [new BuyContractPayment({percent: 100}, this)];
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
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        set products(value) {
            if (value) {
                this._products = value.map((val, index) => new BuyContractProduct(val, this));
            } else this._products = null;
        }

        get products() {
            return this._products;
        }

        get payments() {
            return this._payments || [];
        }

        set payments(value) {
            this._payments = (value || []).map(val => new BuyContractPayment(val, this));
        }

        get remain_percent() {
            let payed = (this.payments || []).reduce((acc, cur) => {
                return acc + cur._percent;
            }, 0);
            return 100 - payed;
        }

        checkPayment() {
            if (this.remain_percent > 0) {
                this.payments.push(new BuyContractPayment({percent: this.remain_percent}, this));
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

        get sum_cost() {
            return (this.costs || []).reduce((acc, cur) => {
                return acc + Number(cur.value || 0);
            }, 0)
        }

        get total_product_cost() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_amount;
            }, 0);
        }

        get total_cost() {
            return this.total_product_cost + this.sum_cost;
        }

        get vat_percent() {
            return this._vat_percent ? this._vat_percent.toLocaleString('en') : 0;
        }
        set vat_percent(value) {
            this._vat_percent = parseNumberString(value);
            if (this._vat_percent > 99) this._vat_percent = 99;
        }

        get vat_cost() {
            return roundNumber(this.total_cost * this._vat_percent / 100, 0);
        }

        get payed_cost() {
            return roundNumber(this.total_cost + this.vat_cost, 0);
        }

        get lang() {
            return this._lang;
        }

        set lang(value) {
            this._lang = value;
            this.template = this.buy_templates[this.type][this.lang];
            if (this.scope) this.scope.$applyAsync();
        }

        get parent_id() {
            return this._parent_id;
        }

        set parent_id(value) {
            this._parent_id = value;
            if (this.parents) {
                let parent = this.parents.find(val => val.id == this._parent_id);
                if (parent) {
                    this.lang = parent.lang;
                    this.company_account_id = parent.company_account_id;
                }
                setTimeout(() => {
                    $('.select2').trigger('change');
                })
            }
        }

        get deputy_id() {
            return this._deputy_id;
        }

        set deputy_id(value) {
            this._deputy_id = value;
            if (!this.supplier || !this.supplier.deputies.length) return;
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

        get submit_data() {
            return {
                approver_id: this.approver ? this.approver.id : null,
                approver_role_id: this.approver_role_id,
                lang: this.lang,
                type: this.type,
                parent_id: this.parent_id,
                template: this.template,
                deputy_id: this.deputy_id,
                deputy_name: this.deputy_name,
                deputy_role: this.deputy_role,
                supplier_type: this.supplier.type,
                company_account_id: this.company_account_id,
                account_number: this.account_number,
                account_name: this.account_name,
                bank_name: this.bank_name,
                bank_province_id: this.bank_province_id,
                bank_branch: this.bank_branch,
                supplier_bank_id: this.supplier_bank_id,
                payments: this.payments.map(val => val.submit_data)
            };
        }
    }
</script>
