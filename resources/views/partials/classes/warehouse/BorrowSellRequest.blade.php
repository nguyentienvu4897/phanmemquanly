<script>
    class BorrowSellRequest {
        constructor(obj, mode = "edit", scope = null) {
			this.no_set = ['contract', 'products', 'details', 'product_export_requests', 'vat_cost_allocated',
                'vat_percent', 'sum_amount', 'sum_amount_allocated', 'sum_amount_allocated_after_vat',
                'sum_amount_after_extra', 'sum_amount_after_extra_vat', 'sum_amount_after_extra_after_vat'
            ];
            this.scope = scope;
            this.mode = mode;
            this.firm_contract_tabs_original = [];
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
                this.type = this.type || 1;
                this.contract = obj.contract;
                this.support_accounting = obj.support_accounting;
                this.sale_invoice_percent = obj.contract?.sale_invoice_percent || 0;
                this.cost_after_commission = obj.contract?.cost_after_commission || 0;
                this.sale_invoice = obj.contract?.sale_invoice || 0;
                this.product_export_requests = obj.product_export_requests;

                this.tabs = obj.tabs || [];
                this.products = obj.products;
                // this.details = obj.details;
                // this.groupDetails();

            }
        }

        get has_rebate_price () {
            return this.contractable_type == "App\\Model\\Customers\\WrServiceContract";
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get contract() {
            return this._contract;
        }

        set contract(value) {
            this._contract = value;
            if (value) {
                this.products = value.products;
                this.vat_percent = value.vat_percent;
                this.support_accounting = value.support_accounting;
                this.sale_invoice_percent = value.sale_invoice_percent || 0;
                this.cost_after_commission = value.cost_after_commission || 0;
                this.sale_invoice = value.sale_invoice || 0;
                this.tabs = value.tabs || [];
                if (!this.firm_contract_tabs_original.length && value.tabs) {
                    this.firm_contract_tabs_original = value.tabs;
                }
            }
            this.product_export_requests = [];
        }

        set sale_invoice (value) {
            this._sale_invoice = value;
        }

        get sale_invoice () {
            if (this.has_rebate_price) {
                let _sale_invoice = 0;
                this.products.forEach (product => {
                    _sale_invoice += (Number(product.discount_price || 0)) * product.borrow_sell_qty;
                })
                this._sale_invoice = _sale_invoice;
            }
            return this._sale_invoice;
        }

        get rebate_price () {
            return this.products.reduce((acc, cur) => {
                return acc + (cur.rebate_price * cur.borrow_sell_qty);
            }, 0);
        }

        get tabs() {
            return this._tabs || [];
        }

        set tabs(value) {
            this._tabs = (value || []).map(val => new BorrowSellRequestTab(val, this))
        }

        get tab_products() {
            return this.tabs.reduce((acc, cur) => {
                return [...acc, ...cur.products];
            }, [])
        }

        set vat_percent (value) {
            this._vat_percent = value || 0;
        }

        get vat_percent() {
            return this._vat_percent;
        }

        get vat_cost_allocated() {
            return this._vat_percent / 100 * this.sum_amount_allocated;
        }

        get sum_amount_allocated() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_amount_allocated;
            }, 0);
        }

        get sum_amount_allocated_after_vat() {
            return this.sum_amount_allocated + this.vat_cost_allocated;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new BorrowSellRequestProduct(val, this));
        }

        get details() {
            return this._details || [];
        }

        set details(value) {
            this._details = (value || []);
        }

        get support_accounting() {
            return this._support_accounting || {};
        }

        set support_accounting(value) {
            this._support_accounting = (value || {});
        }

        getDetails() {
            return this.products.reduce((acc, cur) => {
                return [...acc, ...cur.details];
            }, [])
        }

        get product_export_requests() {
            return this._product_export_requests;
        }

        set product_export_requests(product_export_requests) {
            this._product_export_requests = product_export_requests;
            if (product_export_requests) {
                let old_details = this.getDetails();
                let details = product_export_requests.reduce((acc, cur) => {
                    return [...acc, ...(cur.products || [])];
                }, []);
                this.details = details;
                this.details.forEach(d => {
                    let detail = old_details.find(val => val.product_export_request.id == d.product_export_request.id && val.product_id == d.product_id);
                    if (detail) d.qty = detail.qty;
                })
                this.groupDetails();
            }
        }

        addRequest(request) {
            if (!this.product_export_requests) this.product_export_requests = [];
            let conflict = this.checkConflict(request);
            if (conflict.result) {
                swal({
                    title: "Không thể chọn yêu cầu này!",
                    text: "Nguyên nhân: " + conflict.reason,
                    type: "error",
                });
            } else {
                this.product_export_requests = [...this.product_export_requests, request];
                toastr.success('Thêm thành công');
            }
        }

        checkConflict(request) {
            let data = {
                result: false
            };
            if (request.status != 5) {
                data.result = true;
                data.reason = "Yêu cầu chưa xuất hàng.";
                return data;
            }
            if (!this.product_export_requests) this.product_export_requests = [];
            for (let i = 0; i < this.product_export_requests.length; i++) {
                if (this.product_export_requests[i].id == request.id) {
                    data.result = true;
                    data.reason = "Yêu cầu đã được chọn.";
                    return data;
                }
            }
            for (let j = 0; j < request.products.length; j++) {
                for (let i = 0; i < this.products.length; i++) {
                    if (this.products[i].isConflictWith(request.products[j])) {
                        data.result = true;
                        data.reason = `Hàng hóa ${this.products[i].product_name} có đơn vị không khớp.`;
                        return data;
                    }
                }
            }
            return data;
        }

        removeRequest(index) {
            if (!this.product_export_requests || !this.product_export_requests.length) return;
            this.product_export_requests.splice(index, 1);
            this.product_export_requests = this.product_export_requests;
        }

        groupDetails() {
            if (!this.details) return;
            this.products.forEach(product => {
                product.details = this.details.filter(val => val.product_id == product.product_id);
            })

            if (this.mode !== 'show') {
                this.tab_products.forEach(product => {
                    product.details = this.details.filter(val => val.product_id == product.product_id);
                })
            }
        }

        get is_valid() {
            return !this.products.find(val => !val.is_valid);
        }

        get has_change() {
            return this.products.find(val => val.borrow_sell_qty > 0);
        }

        get can_submit() {
            return this.is_valid && this.has_change;
        }

        get sum_amount() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_amount;
            }, 0);
        }

        get need_contract_info() {
            return this.contract && this.contract.type != 3 && !this.has_rebate_price;
        }

        get sum_amount_after_extra() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_amount_after_extra;
            }, 0);
        }

        get sum_amount_after_extra_vat() {
            if (!this.vat_percent) return 0;
            return Math.round(this.sum_amount_after_extra * (this.vat_percent || 0) / 100);
        }

        get sum_amount_after_extra_after_vat() {
            return this.sum_amount_after_extra + this.sum_amount_after_extra_vat;
        }

        get submit_data() {
            return {
                contractable_id: this.contractable_id,
                contractable_type: this.contractable_type,
                project_tab_id: this.project_tab_id,
                firm_contract_tab_id: this.firm_contract_tab_id,
                type: this.type,
                product_export_request_ids: this.product_export_requests.map(val => val.id),
                products: this.products.map(val => val.submit_data),
                note: this.note,
                vat_percent: this._vat_percent,
                vat_cost_allocated: this.vat_cost_allocated,
                sum_amount_allocated: this.sum_amount_allocated,
                sum_amount_allocated_after_vat: this.sum_amount_allocated_after_vat,
                sum_amount_after_extra: this.sum_amount_after_extra || 0,
                sum_amount_after_extra_vat: this.sum_amount_after_extra_vat || 0,
                sum_amount_after_extra_after_vat: this.sum_amount_after_extra_after_vat || 0,
                firm_tab_vat_percent: this.firm_tab_vat_percent || 0,
                firm_tab_ids: this.firm_tab_ids || [],
                tabs: this.tabs.map(val => val.submit_data)
            }
        }
    }
</script>
