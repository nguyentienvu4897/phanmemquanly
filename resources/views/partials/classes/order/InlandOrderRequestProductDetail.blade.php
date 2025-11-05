<script>
    class InlandOrderRequestProductDetail {
        constructor(obj, parent) {
        	this.no_set = ['date_needed'];
            this.parent = parent;
            if (obj) {
                for (let key in obj) {
                    this[key] = obj[key];
                }
                this._date_needed = obj.date_needed;
            }
            if (this.parent.parent.status == 3) this.qty = this.qty;
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            this._qty = Number(value);
        }

        get date_needed() {
            if (!this._date_needed) return null;
            return moment(this._date_needed, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date_needed(value) {
            if (!value) return this._date_needed = null;
            this._date_needed = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get submit_data() {
            return {
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                customer_code: this.customer_code,
                qty: this.qty,
                date_needed: this._date_needed,
                note: this.note
            }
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
                                product._customers.push(new InlandOrderRequestProductDetail({
                                    ...self.submit_data,
                                    customer_copy_id: self.customer_id
                                }, product));
                            }
                        } else { // đối với TH tìm thấy khách hàng ở hàng hóa khác thì ghi đè lên dòng đó
                            let objIndex = product._customers.findIndex(val => val.customer_id == self.customer_id)
                            if (objIndex != -1) {
                                product._customers[objIndex] = new InlandOrderRequestProductDetail({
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
    }
</script>
