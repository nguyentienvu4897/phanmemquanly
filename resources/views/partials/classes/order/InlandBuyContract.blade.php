<script>
    class InlandBuyContract {
        constructor(form, scope = null, mode = 'edit') {
			this.no_set = ['created_at', 'total_cost', 'vat_cost', 'payed_cost', 'payments', 'buyer_groups', 'contract_type', 'date', 'total_sum_qty', 'total_sum_vat', 'total_sum_promotion_qty', 'total_cost_promotion', 'total_amount_after_discount_promotion', 'total_root_value_cost', 'total_discount_value_cost', 'total_after_value_vat_cost'];
			this.no_set_buyer_group = [...this.no_set, 'products'];
			this.templates = @json(\App\Model\Common\ReportTemplate::whereIn('id', \App\Model\Common\ReportTemplate::getInlandBuyContractTemplates())->get());
            this.all_costs = @json(\App\Model\Accounting\Cost::where('status', 1)->get());
            this.scope = scope;
            this.mode = mode;
            if (form) {
                this.contract_type = form.contract_type;
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this.buyer_groups = form.buyer_groups;
                if (form.created_at) this._created_at = form.created_at;
                this.payments = form.payments || [new InlandBuyContractPayment({percent: 100}, this)];
                if (form.products) this.syncStatus(form.products);
                this.signer = form.signer || {};
            }
            if (!this._date) this._date = form.date ? form.date : moment().format("YYYY-MM-DD");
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

        get costs() {
            return this._costs || [];
        }

        set costs(value) {
            this._costs = (value || []).map(val => new PurchaseInvoiceCost(val, this));
        }

        addCost() {
            if (!this._costs) this._costs = [];
            this._costs.push(new PurchaseInvoiceCost({}, this));
        }

        get deliveries() {
            return this._deliveries || [];
        }

        set deliveries(value) {
            this._deliveries = (value || []).map(val => new InlandBuyContractDelivery(val, this));
        }

        addDeliveries() {
            if (!this._deliveries) this._deliveries = [];
            this._deliveries.push(new InlandBuyContractDelivery({}, this));
        }

        removeDelivery(index) {
            this._deliveries.splice(index, 1);
        }

        set date (value) {
            this._date = value ? moment(value, 'DD/MM/YYYY').format("YYYY-MM-DD") : null;
        }

        get date () {
            return moment(this._date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        get buyer_groups() {
            return this._buyer_groups || [];
        }

        set buyer_groups(buyer_groups) {
            this._buyer_groups = buyer_groups;
            if (this.mode == 'show') return;
            if (buyer_groups && buyer_groups.length) {
                let buyer_group = buyer_groups[0];
                for (let key in buyer_group) {
                    if (!this.no_set_buyer_group.includes(key)) this[key] = buyer_group[key];
                }
                let products = buyer_groups.reduce((acc, cur) => {
                    cur.products.forEach(p => {
                        p.details = [];
                        if (p.product.product_detail) {
                            p.product.product_detail.forEach(q => {
                            p.details.push({
                                    buyer_group: p.buyer_group,
                                    request_qty: q.qty,
                                    customer_name: q.customer_name,
                                    customer_id: q.customer.id,
                                    customer_code: q.customer.code,
                                    inland_order_request_product_detail_id: q.id,
                                    qty_in_contract: p.qty_in_contract,
                                    qty: q.qty - p.qty_in_contract,
                                    date_needed: q.date_needed,
                                    request_note: q.note,
                                });
                            });
                        }
                    })
                    return [...acc, ...cur.products];
                }, []);
                if (this.mode != 'edit') {
                    this.products = products;
                }
            }
        }

        set products(value) {
            let old_products = this._products;
            value = (value || []).map(val => new InlandBuyContractProduct({...val, need_contract: true}, this));
            let products = this.groupProducts(value);
            products.forEach(p => {
                let exist = (old_products || []).find(val => val.product_id == p.product_id && val.unit_id == p.unit_id);
                if (exist) {
                    p.need_contract = exist.need_contract;
                    p.details.forEach(d => {
                        let exist_detail = (exist.details || []).find(val => val.buyer_group.id == d.buyer_group.id);
                        if (exist_detail) {
                            d.qty = exist_detail.qty;
                        }
                    })
                }
            });
            this._products = products;
        }

        get products() {
            return this._products || [];
        }

        get payments() {
            return this._payments || [];
        }

        set payments(value) {
            this._payments = (value || []).map(val => new InlandBuyContractPayment(val, this));
        }

        get remain_percent() {
            let payed = (this.payments || []).reduce((acc, cur) => {
                return acc + cur._percent;
            }, 0);
            return 100 - payed;
        }

        checkPayment() {
            if (this.remain_percent > 0) {
                this.payments.push(new InlandBuyContractPayment({percent: this.remain_percent}, this));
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

        get promotions() {
            return this._promotions || [];
        }

        set promotions(value) {
            this._promotions = (value || []).map(val => new InlandBuyContractPromotion(val, this));
        }

        addPromotion(product) {
            if (!this._promotions) this._promotions = [];
            this._promotions.push(new InlandBuyContractPromotion(product, this));
        }

        removePromotion(index) {
            this._promotions.splice(index, 1);
        }

        get total_cost() {
            return this.products.filter(val => val.need_contract).reduce((acc, cur) => {
                return acc + cur.total_amount;
            }, 0);
        }

        get total_cost_promotion() {
            return this.promotions.reduce((acc, cur) => {
                return acc + cur.amount;
            }, 0);
        }

        get total_amount_after_discount_promotion() {
            return this.promotions.reduce((acc, cur) => {
                return acc + cur.amount_after_discount;
            }, 0);
        }

        get total_amount_vat2_promotion() {
            return this.promotions.reduce((acc, cur) => {
                return acc + cur.total_amount_vat2;
            }, 0);
        }

        get total_root_value_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + cur.root_value;
            }, 0);
        }

        get total_discount_value_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + cur.discount_value;
            }, 0);
        }

        get total_value_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + cur.value;
            }, 0);
        }

        get total_amount_vat3_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + cur.total_amount_vat3;
            }, 0);
        }

        get total_after_value_vat_cost() {
            return this.costs.reduce((acc, cur) => {
                return acc + cur.after_value_vat;
            }, 0);
        }

        get big_total_cost() {
            return roundNumber(this.total_cost + this.total_amount_after_discount_promotion, 0);
        }

        get big_total_vat() {
            return roundNumber(this.total_sum_vat + this.total_amount_vat2_promotion + this.total_amount_vat3_cost, 0);
        }

        get big_total() {
            return roundNumber(this.big_total_cost + this.big_total_vat + this.total_value_cost, 0);
        }


        get vat_percent() {
            return this._vat_percent ? this._vat_percent.toLocaleString('en') : 0;
        }

        set vat_percent(value) {
            this._vat_percent = parseNumberString(value);
            if (this._vat_percent > 99) this._vat_percent = 99;
        }

        get total_sum_qty() {
            return this.products.filter(val => val.need_contract).reduce((acc, cur) => {
                return acc + cur.contract_qty;
            }, 0);
        }

        get total_sum_promotion_qty() {
            return this.promotions.reduce((acc, cur) => {
                return acc + cur.qty;
            }, 0);
        }

        get total_sum_vat() {
            return this.products.filter(val => val.need_contract).reduce((acc, cur) => {
                return acc + cur.total_amount_vat;
            }, 0);
        }

        get vat_cost() {
            return roundNumber(this.total_cost * this._vat_percent / 100, 0);
        }

        get payed_cost() {
            return roundNumber(this.big_total_cost + this.big_total_vat + this.total_value_cost, 0);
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

        removeCost(index) {
            this._costs.splice(index, 1);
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
                this.deputy_role = value.deputies[0]?.role;
                this.deputy_id = value.deputies[0]?.id;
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
                    title: "Nếu bạn thay đổi loại hợp đồng, thông tin mẫu in sẽ bị thay đổi!",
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
                        self.triggerChange();
                    }
                })
            }
        }

        setTemplate() {
            if (!this.contract_type) this.template = '';
            else this.template = this.templates.find(val => val.id == this.contract_type).template;
            if (this.scope) this.scope.$applyAsync();
        }

        get submit_data() {
            return {
                code: this.code || null,
                date: this._date,
                buyer_groups: this.buyer_groups.map(val => val.id),
                approver_id: this.approver ? this.approver.id : null,
                approver_role_id: this.approver_role_id,
                contract_type: this.contract_type,
                template: this.template,
                deputy_id: this.deputy_id,
                deputy_name: this.deputy_name,
                deputy_role: this.deputy_role,
                supplier_id: this.supplier_id,
                supplier_type: this.supplier ? this.supplier.type : null,
                company_account_id: this.company_account_id,
                account_number: this.account_number,
                account_name: this.account_name,
                bank_name: this.bank_name,
                bank_province_id: this.bank_province_id,
                bank_branch: this.bank_branch,
                supplier_bank_id: this.supplier_bank_id,
                total_cost: this.total_cost,
                total_sum_qty: this.total_sum_qty || 0,
                total_sum_vat: this.total_sum_vat || 0,
                vat_percent: this._vat_percent || 0,
                total_sum_promotion_qty: this.total_sum_promotion_qty || 0,
                total_cost_promotion: this.total_cost_promotion || 0,
                total_amount_after_discount_promotion: this.total_amount_after_discount_promotion,
                total_amount_vat_promotion: this.total_amount_vat2_promotion,
                total_root_value_cost: roundNumber(this.total_root_value_cost, 0),
                total_discount_value_cost: roundNumber(this.total_discount_value_cost, 0),
                total_amount_vat_cost: this.total_amount_vat3_cost,
                total_after_value_vat_cost: this.total_after_value_vat_cost || 0,
                vat_cost: this.big_total_vat,
                payed_cost: this.big_total,
                payments: this.payments.map(val => val.submit_data),
                products: this.products.map(val => val.submit_data),
                promotions: this.promotions.map(val => val.submit_data),
                costs: this.costs.map(val => val.submit_data),
                deliveries: this.deliveries.map(val => val.submit_data),
                signer_id: this.signer.id,
                signer_role_id: this.signer_role_id,
                note: this.note,
            };
        }

        addBuyerGroup(buyer_group) {
            if (!this.buyer_groups) this.buyer_groups = [];
            let conflict = this.checkConflict(buyer_group);
            if (conflict.result) {
                swal({
                    title: "Không thể chọn đề xuất này!",
                    text: "Nguyên nhân: " + conflict.reason,
                    type: "error",
                });
            } else {
                this.buyer_groups = [...this.buyer_groups, buyer_group];
                toastr.success('Thêm thành công');
                if (this.scope) this.scope.$applyAsync();
            }
        }

        checkConflict(buyer_group) {
            let data = {
                result: false
            };
            if (!this.buyer_groups) this.buyer_groups = [];
            if (!this.buyer_groups.length) return data;
            for (let i = 0; i < this.buyer_groups.length; i++) {
                if (this.buyer_groups[i].id == buyer_group.id) {
                    data.result = true;
                    data.reason = "Đề xuất đã tồn tại trong hợp đồng.";
                    return data;
                }
            }
            for (let j = 0; j < buyer_group.products.length; j++) {
                for (let i = 0; i < this._products.length; i++) {
                    if (this._products[i].isConflictWith(buyer_group.products[j])) {
                        data.result = true;
                        data.reason = `Hàng hóa ${this._products[i].product_name} có sự chênh lệch về giá.`;
                        return data;
                    }
                }
            }
            return data;
        }

        removeBuyerGroup(index) {
            if (!this.buyer_groups || this.buyer_groups.length <= 1) return;
            this.buyer_groups.splice(index, 1);
            this.buyer_groups = this.buyer_groups;
        }

        groupProducts(products) {
            let result = [];
            if (!products) return result;
            for (let i = 0; i < products.length; i++) {
                let exists = false;
                for (let j = 0; j < result.length; j++) {
                    if (products[i].isSameWith(result[j])) {
                        result[j].details = [...result[j].details, ...products[i].details];
                        exists = true;
                        break;
                    }
                }
                if (!exists) result.push(products[i]);
            }
            return result;
        }

        syncStatus(products) {
            if (!this.products) return;
            this.products.forEach(p => {
                let product = products.find(val => val.product_id == p.product_id);
                if (product) {
                    p.need_contract = !!product.need_contract;
                    p.vat_percent1 = product.vat_percent1;
                }
            })
        }

        triggerChange() {
            if (this.scope) this.scope.$applyAsync();
            $('.select2').trigger('change');
        }
    }
</script>
