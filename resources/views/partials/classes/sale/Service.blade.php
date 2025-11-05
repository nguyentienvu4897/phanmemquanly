@include('partials.classes.sale.ServiceMaintain');
<script>

    class Service extends BaseClass {

		before() {
			this.decimal = ['workdays', 'sale_max_percent'];
            this.maintains = [];
		}

		after(form) {
		    this.products = form.products || []
            this.groupIds = form.groupIds || [];
            this.groups = form.groups || [];
            this.maintains = this.maintains.map(val => new ServiceMaintain(val, this));
            this.levels = this.maintains[0] ? this.maintains[0].levels : [];
        }

        get code() {
            return this._code;
        }

        set code(value) {
            this._code = (value || '').toUpperCase();
        }

        get coefficient_cost_price_service() {
            return this._coefficient_cost_price_service;
        }

        set coefficient_cost_price_service(value) {
            this._coefficient_cost_price_service = value ?? 1;
        }

        addLevel() {
            let self = this;
            this.maintains = this.maintains.map(maintain => {
                maintain.addLevel();
                if (self.levels.length === 0) {
                    self.levels = maintain.levels;
                }
                return maintain;
            });
        }

        removeLevel(index) {
            this.maintains = this.maintains.map(maintain => {
                maintain.removeLevel(index);
                return maintain;
            });
        }

        addMaintain() {
            let newMaintain = new ServiceMaintain({}, this);
            let self = this;
            this.levels.forEach(function (level, index) {
                newMaintain.addLevel();
                newMaintain.updateLevelId(index, level.level_id)
            });
            this.maintains.push(newMaintain);
        }

        removeMaintain(index) {
            this.maintains.splice(index, 1);
        }

        onChangeLevel(level, indexLevel) {
            this.maintains = this.maintains.map(maintain => {
                maintain.updateLevelId(indexLevel, level.level_id);
                return maintain;
            })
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

        addProduct(product) {
		    const idx = this.groupIds.findIndex(id => id === product.group.id);
		    if (idx === -1) {
                this.groupIds.push(product.group.id)
                const groupItem = {
                    id: product.group.id,
                    name: product.group.name,
                    products: [product]
                }
                this.groups.push(groupItem)
                toastr.success('Thêm thành công');
            } else {
                let _products = this.groups[idx].products;
                if (_products.find(val => val.id == product.id)) {
                    toastr.warning('Hàng hóa đã được chọn');
                } else {
                    this.groups[idx].products.push(product);
                    toastr.success('Thêm thành công');
                }
            }
            if (this.scope) this.scope.$applyAsync();
        }

        removeGroup(group) {
            swal({
                title: "Nếu bạn xóa nhóm hàng này, toàn bộ hàng xóa sẽ bị xóa.",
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

        removeProduct(group, product) {
            const idx = this.groupIds.findIndex(id => id === group.id);
            this.groups[idx].products = this.groups[idx].products.filter(p => p.id != product.id)
            if (this.groups[idx].products.length === 0) {
                this.groups.splice(idx, 1);
                this.groupIds = this.groupIds.filter(id => id != group.id)
            }
        }

        changeCompany() {
            this.company_work_price = this.companies.find(x => x.id == this.company_id).work_price;
            this.levels.forEach(lv => {
                lv.prime_cost = this.company_work_price * lv._quota_work;
                lv.recipe_cost = lv._prime_cost * this.coefficient_cost_price_service;
            })
        }

        changeCoefficient() {
            this.levels.forEach(lv => {
                lv.recipe_cost = lv.base_price = lv._prime_cost * this.coefficient_cost_price_service;
            })
        }

        get submit_data() {

            return {
                name: this.name,
                code: this.code,
                note: this.note,
                company_id: this.company_id,
                sale_max_percent: this._sale_max_percent,
                coefficient_cost_price_service: this.coefficient_cost_price_service,
                status: this.status,
                maintains: this.maintains.map(val => val.submit_data),
                companies: this.companies.map(com => {
                    if (com.id == this.company_id) {
                        com.coefficient = 1;
                    }
                    return {id: com.id, coefficient: com.coefficient}
                })
            }
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }
    }
</script>
