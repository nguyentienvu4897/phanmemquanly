
<script>
    class HandoverRecord {
        constructor(handoverRecord, mode = "edit", scope = null) {
            this.scope = scope;
            this.mode = mode;
            this.warehouse_exports = handoverRecord.warehouse_exports || [];
            this.products = handoverRecord.products || [];
            this.approver = handoverRecord.approver || {};
            this.attachments = handoverRecord.attachments || [];
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            value = (value || []).map(val => new HandoverRecordProduct(val, this));
            this._products = this.groupProducts(value);
        }

        get warehouse_exports() {
            return this._warehouse_exports;
        }

        set warehouse_exports(warehouse_exports) {
            this._warehouse_exports = warehouse_exports;
            if (warehouse_exports && warehouse_exports.length) {
                let _products = warehouse_exports.reduce((acc, cur) => {
                    return [...acc, ...cur.products];
                }, []);
                this.products = _products;
            }
        }

        groupProducts(products) {
            let result = [];
            if (!products) return result;
            for (let i = 0; i < products.length; i++) {
                let exists = false;
                for (let j = 0; j < result.length; j++) {
                    if (products[i].isSameWith(result[j])) {
                        result[j].quantity += products[i].quantity;
                        exists = true;
                        break;
                    }
                }
                if (!exists) result.push(products[i]);
            }
            return result;
        }

        addWarehouseExport(warehouse_export) {
            if (!this.warehouse_exports) this.warehouse_exports = [];
            let conflict = this.checkConflict(warehouse_export);
            if (conflict.result) {
                swal({
                    title: "Không thể chọn phiếu xuất kho này!",
                    text: "Nguyên nhân: " + conflict.reason,
                    type: "error",
                });
            } else {
                this.warehouse_exports = [...this.warehouse_exports, warehouse_export];
                toastr.success('Thêm thành công');
            }
        }

        removeWarehouseExport(index) {
            if (!this.warehouse_exports || !this.warehouse_exports.length) return;
            if (this.warehouse_exports.length > 1) {
                this.warehouse_exports.splice(index, 1);
                this.warehouse_exports = this.warehouse_exports;
            } else {
                let self = this;
                swal({
                    title: "Nếu bạn hủy tất cả phiếu xuất kho, các thông tin đã nhập sẽ bị hủy!",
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
                        self.products = [];
                        self.warehouse_exports = [];
                        self.triggerChange();
                    }
                })
            }
        }

        triggerChange() {
            if (this.scope) this.scope.$applyAsync();
        }

        checkConflict(warehouse_export) {
            let data = {
                result: false
            };
            if (warehouse_export.status !== 1 && warehouse_export.status !== 7) {
                data.result = true;
                data.reason = "Phiếu xuất chưa được duyệt.";
                return data;
            }
            if (!this.warehouse_exports) this.warehouse_exports = [];
            for (let i = 0; i < this.warehouse_exports.length; i++) {
                if (this.warehouse_exports[i].id == warehouse_export.id) {
                    data.result = true;
                    data.reason = "Phiếu xuất đã tồn tại.";
                    return data;
                }
                if (this.warehouse_exports[i].customer_id !== warehouse_export.customer_id) {
                    data.result = true;
                    data.reason = "Không cùng khách hàng với các phiếu đã chọn.";
                    return data;
                }
            }
            for (let j = 0; j < warehouse_export.products.length; j++) {
                for (let i = 0; i < this._products.length; i++) {
                    if (this._products[i].isConflictWith(warehouse_export.products[j])) {
                        data.result = true;
                        data.reason = `Hàng hóa ${this._products[i].product_name} có thông tin không khớp.`;
                        return data;
                    }
                }
            }
            return data;
        }

        get submit_data() {
            return {
                approver_id: this.approver.id,
                start_warranty_date: this.start_warranty_date,
                warehouse_exports_ids: this.warehouse_exports.map(val => val.id),
                products: this.products.map(product => product.submit_data).filter(val => val.selected),
            }
        }
    }
</script>
