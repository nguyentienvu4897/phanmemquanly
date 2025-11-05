<script>
    class RootOrderRequestProductDetail {
        constructor(obj, parent) {
        	this.no_set = ['date_needed'];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    this[key] = obj[key];
                }
                this._date_needed = obj.date_needed;
            }
            if (this.parent.parent.status == 3) this.qty = this.request_qty;
        }

        get qty() {
            return this._qty || 0;
        }

        set qty(value) {
            if (value > this._request_qty) value = this._request_qty;
            this._qty = Number(value);
        }

        get request_qty() {
            return this._request_qty || 0;
        }

        set request_qty(value) {
            this._request_qty = Number(value);
        }

        // get qty() {
        //     if (this.qty_dot) return !isUndefined(this._qty) ? this._qty + this.qty_dot : 0;
        //     return !isUndefined(this._qty) ? numberWithCommas(roundNumber(this._qty, 2)) : 0;
        // }

        // set qty(value) {
        //     if (value < 0) value = 0;
        //     let match_dot = (value || '').toString().match(/\.0*$/);
        //     this.qty_dot = match_dot ? match_dot[0] : null;
        //     this._qty = value ? roundNumber(parseNumberString(value), 2) : 0;
        // }

        // get request_qty() {
        //     if (this.request_qty_dot) return !isUndefined(this._request_qty) ? this._request_qty + this.request_qty_dot : 0;
        //     return !isUndefined(this._request_qty) ? numberWithCommas(roundNumber(this._request_qty, 2)) : 0;
        // }

        // set request_qty(value) {
        //     if (value < 0) value = 0;
        //     let match_dot = (value || '').toString().match(/\.0*$/);
        //     this.request_qty_dot = match_dot ? match_dot[0] : null;
        //     this._request_qty = value ? roundNumber(parseNumberString(value), 2) : 0;
        // }

        get adjusted_qty() {
            return this._adjusted_qty;
        }

        set adjusted_qty(value) {
            this._adjusted_qty = Number(value);
        }

        get date_needed() {
            if (!this._date_needed) return null;
            return moment(this._date_needed, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date_needed(value) {
            if (!value) return this._date_needed = null;
            if (moment(value, "DD/MM/YYYY").format("YYYY-MM-DD") <= moment().format("YYYY-MM-DD")) {
                toastr.warning('Ngày không hợp lệ');
                return false;
            }
            this._date_needed = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get is_adjusted() {
            return this.parent.parent.status == 4 && this.qty != this.adjusted_qty;
        }

        applyAll = () => {
            let self = this;
            if (self.apply_all) { // được check áp dụng cho tất cả hàng hóa
                self.parent.parent.products.forEach(function (product) {
                    if (product != self.parent) {
                        //không tìm thấy khách hàng ở các hàng hóa khác thì tự động push khách hàng vào
                        if (!product._customers.find(val => val.customer_id == self.customer_id)) {
                            let pushed = false;
                            // ưu tiên ghi đè lên các dòng có sẵn mà ko có khách hàng
                            product._customers.forEach(function (customer) {
                                if (!customer.customer_id) {
                                    customer.customer_id = self.customer_id;
                                    customer.customer_name = self.customer_name;
                                    customer.customer_code = self.customer_code;
                                    customer.request_qty = self.request_qty;
                                    customer.date_needed = self.date_needed;
                                    customer.customer_copy_id = self.customer_id;
                                    pushed = true;
                                    return false;
                                }
                            });
                            // nếu vẫn chưa được push vào thì bây giờ push
                            if (!pushed) {
                                product._customers.push(new RootOrderRequestProductDetail({
                                    ...self.submit_data,
                                    customer_copy_id: self.customer_id
                                }, product));
                            }
                        } else { // đối với TH tìm thấy khách hàng ở hàng hóa khác thì ghi đè lên dòng đó
                            let objIndex = product._customers.findIndex(val => val.customer_id == self.customer_id)
                            if (objIndex != -1) {
                                product._customers[objIndex] = new RootOrderRequestProductDetail({
                                    ...self.submit_data,
                                    customer_copy_id: self.customer_id
                                }, product);
                            }
                        }
                    }
                })
            } else { // bỏ check thì xóa khách hàng ở tất cả các hàng hóa
                self.parent.parent.products.forEach(function (product) {
                    if (product != self.parent) {
                        let objIndex = product._customers.findIndex(val => val.customer_id == self.customer_id)
                        if (objIndex != -1) {
                            product._customers.splice(objIndex, 1);
                        }
                    }
                })
            }
        }

        autoFillDateNeed = (productIndex, customerindex) => {
            let self = this;
            if (productIndex == 0 && customerindex == 0) {
                self.parent.parent.products.forEach(function (product) {
                    product.customers.forEach(function (customer) {
                        customer.date_needed = self.date_needed;
                    })
                })
            }
        }

        get submit_data() {
            return {
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                customer_code: this.customer_code,
                qty: this.qty,
                request_qty: this.request_qty,
                date_needed: this._date_needed,
                note: this.note,
                comment: this.comment
            }
        }
    }
</script>
