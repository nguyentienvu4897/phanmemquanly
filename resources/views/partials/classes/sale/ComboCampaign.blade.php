<script>
    class ComboCampaign {

        constructor(form, mode = 'edit') {
        	this.no_set = ['rowspans'];
            this.mode = mode;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get rowspans() {
            let rowspans = 1
            for(let i = 0; i < this.checkpoints.length; i++) {
                rowspans += this.checkpoints[i].rowspans
            }
            return rowspans
        }

        get id() {
            return this._id
        }

        set id(value) {
            this._id = value
        }

        get type() {
            return this._type || '0'
        }

        set type(value) {
            this._type = value
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get group_ids() {
            return this._group_ids || []
        }

        set group_ids(value) {
            this._group_ids = value
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ComboCampaignProduct(val, this));
        }

        get promotions() {
            return this._promotions || [];
        }

        set promotions(value) {
            this._promotions = (value || []).map(val => new ComboCampaignPromotion(val, this));
        }

        calcPromotion(parent) {
            let products = [];
            for(let i = 0; i < this.checkpoints.length; i++) {
                products = products.concat(this.checkpoints[i].products);
            }
            console.log(products)
            for(let i = 0; i < products.length; i++) {
                let exist = false
                for(let j = 0; j < this.promotions.length; j++) {
                    if(products[i].product_id == this.promotions[j].product_id && products[i].unit_id == this.promotions[j].unit_id) {
                        exist = true;
                    }
                }

                if(!exist) {
                    const addProduct = {...products[i]}
                    addProduct.qty = 0;
                    this._promotions.push(new ComboCampaignPromotion(addProduct, parent))
                }
            }

            let deleted_indexs = [];

            for(let j = 0; j < this.promotions.length; j++) {
                let exist = false
                for(let i = 0; i < products.length; i++) {
                    if(products[i].product_id == this.promotions[j].product_id && products[i].unit_id == this.promotions[j].unit_id) {
                        exist = true;
                    }
                }

                if(!exist) {
                    deleted_indexs.push(j);
                }
            }
            this.promotions = this.promotions.filter(function(value, index) {
                return deleted_indexs.indexOf(index) == -1;
            })
            console.log(this.promotions);
            // return products;
        }

        addProduct(product) {
            if (!this._products) this._products = [];
            this._products.push(new ComboCampaignProduct(product, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }

        get checkpoints() {
            return this._checkpoints || [];
        }

        set checkpoints(value) {
            this._checkpoints = (value || []).map(val => new ComboCampaignCheckpoint(val, this));
        }

        addCheckpoint() {
            if (!this._checkpoints) this._checkpoints = [];
            this._checkpoints.push(new ComboCampaignCheckpoint({}, this));
        }

        removeCheckpoint(index) {
            this._checkpoints.splice(index, 1);
        }

        checkExist(product_id) {
            return this.products.find(val => val.product_id == product_id);
        }

        get submit_data() {
            return {
                name: this.name,
                products: this.products.map(val => val.submit_data),
                checkpoints: this.checkpoints.map(val => val.submit_data),
                promotions: this.promotions.map(val => val.submit_data),
                combo_category_id: this.combo_category_id,
                type: this.type,
                id: this.id,
                group_ids: this.group_ids,
            }
        }
    }
</script>
