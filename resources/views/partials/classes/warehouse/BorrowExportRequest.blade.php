<script>
    class BorrowExportRequest {
        constructor(obj, mode = "edit", scope = null) {
			this.no_set = ['contract', 'products', 'details', 'product_export_requests'];
            this.scope = scope;
            this.mode = mode;
            if (obj) {
                for (let key in obj) {
                    if (!this.no_set.includes(key)) this[key] = obj[key];
                }
                this.type = this.type || 1;
                this.contract = obj.contract;
                this.product_export_requests = obj.product_export_requests;
                this.products = obj.products;
                this.details = obj.details;
                this.groupDetails();
            }
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new BorrowExportRequestProduct(val, this));
        }

        addProduct(product) {
            product.unit_id = product.units[0].unit_id;
            if (!this._products) this._products = [];
            this._products.push(new BorrowExportRequestProduct(product, this));
            this.groupDetails();
        }

        removeProduct(index) {
            this.products.splice(index, 1);
        }

        get details() {
            return this._details || [];
        }

        set details(value) {
            this._details = (value || []);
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

        get submit_data() {
            return {
                product_export_request_ids: this.product_export_requests.map(val => val.id),
                products: this.products.map(val => val.submit_data),
                note: this.note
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
        }

        get is_valid() {
            return !this.products.find(val => !val.is_valid);
        }

        get has_change() {
            return this.products.find(val => val.borrow_export_qty > 0);
        }

        get can_submit() {
            return this.is_valid && this.has_change;
        }

        get sum_amount() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.total_amount;
            }, 0);
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }
    }
</script>
