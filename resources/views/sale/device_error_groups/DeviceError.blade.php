<script>
    class DeviceError extends BaseClass {
        before(form) {
            this.no_set = []
        }

        after(form) {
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
                recipe_work_norm: this.recipe_work_norm,
                description: this.description,
                reason: this.reason,
                solution: this.solution,
            }
        }

    }
</script>
