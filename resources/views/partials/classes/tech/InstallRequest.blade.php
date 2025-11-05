<script>
    class InstallRequest {
        constructor(form, mode = 'edit') {
        	this.no_set = ['hand_over_date'];
            this.mode = mode;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this._hand_over_date = form.hand_over_date;
            }
            this.calculateProduct();
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get submit_data() {
            return {
                product_export_request_ids: (this.product_export_requests || []).map(val => val.id),
                work_content: this.work_content,
                plan: this.plan,
                note: this.note,
                hand_over_date: this._hand_over_date
            }
        }

        get hand_over_date() {
            if (!this._hand_over_date) return '';
            return moment(this._hand_over_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set hand_over_date(value) {
            if (!value) return this._hand_over_date = null;
            this._hand_over_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get contract() {
            if (this.mode == 'show') return this._contract || this.service_contract;
            if (!this.product_export_requests || !this.product_export_requests.length) return {};
            return this.product_export_requests[0].contract || this.product_export_requests[0].service_contract;
        }

        set contract(value) {
            this._contract = value;
        }

        get customer() {
            if (this.mode == 'show') return this._customer;
            if (!this.product_export_requests || !this.product_export_requests.length) return {};
            return this.product_export_requests[0].customer;
        }

        set customer(value) {
            this._customer = value;
        }

        get delivery_place() {
            if (this.mode == 'show') return this._delivery_place
            if (!this.product_export_requests || !this.product_export_requests.length) return '';
            return this.product_export_requests[0].delivery_place;
        }

        set delivery_place(value) {
            this._delivery_place = value;
        }

        addRequest(request) {
            if (!this.product_export_requests) this.product_export_requests = [];
            this.product_export_requests.push(request);
            this.calculateProduct();
        }

        removeRequest(index) {
            this.product_export_requests.splice(index, 1);
            this.calculateProduct();
        }

        checkConflict(request) {
            let obj = {
                result: false
            };
            if (!this.product_export_requests) return obj;
            for (let i = 0; i < this.product_export_requests.length; i++) {
                let req = this.product_export_requests[i];
                if (req.contract_id != request.contract_id || req.customer_id != request.customer_id || req.service_contract_id != request.service_contract_id) {
                    obj.result = true;
                    obj.reason = "Thông tin không khớp";
                    return obj;
                }
                if (req.id == request.id) {
                    obj.result = true;
                    obj.reason = "Đã tồn tại";
                    return obj;
                }
            }
            return obj;
        }

        calculateProduct() {
            this.products = [];
            (this.product_export_requests || []).forEach(req => {
                req.products.forEach(product => {
                    let exist = this.products.find(val => val.product_id == product.product_id && val.unit_id == val.unit_id);
                    if (!exist) this.products.push({...product});
                    else {
                        exist.qty = Number(exist.qty) + Number(product.qty);
                        exist.exported_qty = Number(exist.exported_qty) + Number(product.exported_qty);
                    }
                })
            })
        }

        get sum_qty() {
            return (this.products || []).reduce((acc, cur) => {
                return acc + Number(cur.qty);
            }, 0);
        }
    }
</script>
