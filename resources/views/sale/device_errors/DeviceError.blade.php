@include('sale.device_errors.DeviceErrorCost')
@include('sale.device_errors.DeviceErrorProductReplacement')
@include('sale.device_errors.DeviceErrorProduct')

<script>
    class DeviceError extends BaseClass {
        before(form) {
            this.no_set = [];
            this.costs = form.costs || [];
            this.productReplacements = form.product_replacements || [];
            this.products = form.products || [];
            this.company = @json($company);
            if (!this._benefit_coefficient) this._benefit_coefficient = 1;
        }

        after(form) {
        }

        get discount_rate() {
            if (this._discount_rate_dot) return !isUndefined(this._discount_rate) ? this._discount_rate.toLocaleString('en') + this._discount_rate_dot : '';
            return !isUndefined(this._discount_rate) ? numberWithCommas(roundNumber(this._discount_rate, 2)) : 0;
        }

        set discount_rate(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this._discount_rate_dot = match_dot ? match_dot[0] : null;
            this._discount_rate = roundNumber(parseNumberString(value), 2);
        }

        set costs(value) {
            this._costs = (value || []).map(val => new DeviceErrorCost(val, this));
        }

        get costs() {
            return this._costs;
        }

        addCost(cost) {
            console.log(cost);
            let exist = false;
            for (let i = 0; i < this.costs.length; i++) {
                if (this.costs[i].id == cost.id) {
                    exist = true;
                    break;
                }
            }

            if (!exist) {
                let new_cost = new DeviceErrorCost(cost, this);
                this.costs.push(new_cost);
            }

        }

        set productReplacements(value) {
            this._productReplacements = (value || []).map(val => new DeviceErrorProductReplacement(val, this));
        }

        get productReplacements() {
            return this._productReplacements;
        }

        addProductReplacements(productRep) {
            let exist = false;
            for (let i = 0; i < this.productReplacements.length; i++) {
                if (this.productReplacements[i].id == productRep.id) {
                    exist = true;
                    break;
                }
            }

            if (!exist) {
                let new_productRep = new DeviceErrorProductReplacement(productRep, this);
                this.productReplacements.push(new_productRep);
            }

        }

        set products(value) {
            this._products = (value || []).map(val => new DeviceErrorProduct(val, this));
        }

        get products() {
            return this._products;
        }

        addProducts(product) {
            let exist = false;
            for (let i = 0; i < this.products.length; i++) {
                if (this.products[i].id == product.id) {
                    exist = true;
                    break;
                }
            }

            if (!exist) {
                let new_product = new DeviceErrorProduct(product, this);
                this.products.push(new_product);
            }

        }

        removeCost(index) {
            this.costs.splice(index, 1);
        }

        removeProduct(index, product) {
            this.products.splice(index, 1);

            // let exist = this.productType2.find(val => val.id == product.id);
            // if(exist) {
            //     let objectIndex = this.productType2.findIndex(e => e.id == product.id);
            //     this.productType2.splice(objectIndex, 1);
            // }
        }

        removeProductReplacement(index) {
            this.productReplacements.splice(index, 1);
        }

        get price() {
            return !this._price ? (this.engineering_work * this.company.coefficient_price_service * this.benefit_coefficient).toLocaleString('en') : (this._price).toLocaleString('en');
        }

        set price(value) {
            this._price = value ? parseNumberString(value) : 0;
        }

        get engineering_work() {
            return this.recipe_work_norm ? parseNumberString((this.company.work_price * this.recipe_work_norm).toFixed(0)) : 0;
        }

        updatePrice() {
            if (this.recipe_work_norm && this.benefit_coefficient) {
                this._price = (this.engineering_work * this.company.coefficient_price_service * this.benefit_coefficient).toLocaleString('en');
            }
        }

        set recipe_work_norm(value) {
            this._recipe_work_norm = value;
            this.updatePrice();
        }

        get recipe_work_norm () {
            return this._recipe_work_norm;
        }

        set benefit_coefficient(value) {
            this._benefit_coefficient = value;
            this.updatePrice();
        }

        get benefit_coefficient () {
            return this._benefit_coefficient;
        }

        get submit_data() {
            return {
                name: this.name,
                type: this.type,
                note: this.note,
                price: parseNumberString(this.price),
                recipe_work_norm: this.recipe_work_norm,
                benefit_coefficient: this.benefit_coefficient,
                discount_rate: this._discount_rate || 0,
                costs: this.costs.map(cost => cost.submit_data),
                productReplacements: this.productReplacements.map(productReplacement => productReplacement.submit_data),
                products: this.products.map(product => product.submit_data),
            }
        }

    }
</script>
