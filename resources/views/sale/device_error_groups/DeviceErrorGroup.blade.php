@include('sale.device_error_groups.DeviceError')

<script>
    class DeviceErrorGroup extends BaseClass {
        before(form) {
            this.no_set = [];
            this.deviceErrors = form.device_errors || [];
        }

        after(form) {
            this.groupIds = form.groupIds || [];
            this.groups = form.groups || [];
            if(! this._deviceErrors || this.mode == 'create') {
                this._deviceErrors.push(new DeviceError({}, this));
            }
        }

        set deviceErrors(value) {
            this._deviceErrors = (value || []).map(val => new DeviceError(val, this));
        }

        get deviceErrors() {
            return this._deviceErrors;
        }

        addError() {
            console.log(this._deviceErrors)
            this._deviceErrors.push(new DeviceError({}, this));
        }

        removeError(index) {
            this._deviceErrors.splice(index, 1);
        }

        addGroupProducts(group, products) {
            const idx = this.groupIds.findIndex(id => id === group.id);
            if (idx === -1) {
                this.groupIds.push(group.id)
                this.groups.push({
                    id: group.id,
                    name: group.name,
                    products: products
                })
            } else {
                let _products = this.groups[idx].products;
                products.forEach(p => {
                    if (!_products.find(val => val.id == p.id)) {
                        _products.push(p)
                    }
                })
                this.groups[idx].products = _products;
            }
            toastr.success('Thêm thành công');
        }

        removeGroup(group) {
            swal({
                title: "Đồng ý xóa nhóm hàng hóa?",
                text: "Bạn có chắc chắn tiếp tục hành động này?",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: true
            }, isConfirm => {
                if (isConfirm) {
                    this.groups = this.groups.filter(g => g.id != group.id)
                    this.groupIds = this.groupIds.filter(id => id != group.id)
                    if (this.scope) this.scope.$applyAsync();
                }
            })
        }

        get submit_data() {
            return {
                name: this.name,
                deviceErrors: this.deviceErrors.map(val => val.submit_data),
                group_ids: this.groupIds,
            }
        }

    }
</script>
