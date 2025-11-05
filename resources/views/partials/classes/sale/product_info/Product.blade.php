@include('partials.classes.sale.ProductAccessory')
@include('partials.classes.sale.RecipeProduct')
@include('partials.classes.sale.ProductUnit')
@include('partials.classes.sale.ProductInstallAccessory')
@include('partials.classes.sale.ProductRepairAccessory')
@include('partials.classes.sale.ProductTechAttachment')
@include('partials.classes.sale.ProductCompanyCoefficient')
<script>
    class Product extends BaseClass {

        before(form) {
            this.all_units = @json(\App\Model\ProductInfo\PIUnit::select(['id', 'name', 'can_be_base'])->get());
            this.no_set = [];
            this.price_types = price_types;
            this.attachment_types = @json(\App\Model\Common\AttachmentType::getForSelect());
            this.decimal = ['weight', 'size'];
        }

        after(form) {
            if (!this.guarantee_type) this.guarantee_type = 'thang';
            if (!this.units || !this.units.length) {
                this.units = [{is_base: true}];
            }
            this.unit = 0;
            this.syncPrices();
        }


        get guarantee() {
            return this._guarantee || '';
        }

        set guarantee(value) {
            this._guarantee = Number(value);
        }

        get import_tax() {
            return this._import_tax || '';
        }

        set import_tax(value) {
            this._import_tax = Number(value);
        }

        get min_buy_qty() {
            return this._min_buy_qty || '';
        }

        set min_buy_qty(value) {
            this._min_buy_qty = Number(value);
        }

        get min_stock_qty() {
            return this._min_stock_qty || 0;
        }

        set min_stock_qty(value) {
            this._min_stock_qty = Number(value);
        }

        get promotion() {
            return this._promotion;
        }

        set promotion(value) {
            this._promotion = !!Number(value);
        }

        get need_environment_tax() {
            return this._need_environment_tax;
        }

        set need_environment_tax(value) {
            this._need_environment_tax = !!Number(value);
        }

        get norm() {
            return this._norm || '';
        }

        set norm(value) {
            this._norm = roundDown(value, 3);
        }

        get units() {
            return this._units || [];
        }

        set units(value) {
            this._units = (value || []).map(val => new ProductUnit(val, this));
            this.syncPrices();
        }

        get recipe_products() {
            return this._recipe_products || [];
        }

        set recipe_products(value) {
            this._recipe_products = (value || []).map(val => new RecipeProduct(val, this));
        }

        get base_unit() {
            return this.units.find(val => val.is_base);
        }

        get base_unit_name() {
            return this.base_unit.unit_name;
        }

        addUnit() {
            if (!this._units) this._units = [];
            this.unit = this.units.length;
            this._units.push(new ProductUnit({}, this));
            this.syncPrices();
        }

        removeUnit(index) {
            if (this.unit > 0) this.unit = this.unit - 1;
            this._units.splice(index, 1);
        }

        addVideo() {
            if (!this.videos) this.videos = [];
            this.videos.push({});
        };

        removeVideo(index) {
            this.videos.splice(index, 1);
        };

        syncPrices() {
            this.units.forEach(unit => {
                this.price_types.forEach(type => {
                    if (!unit.getPriceType(type.id)) unit.addPrice({price_type_id: type.id})
                })
                unit.sortPrices();
            })
        }

        recipeExist(product) {
            return this.recipe_products.find(val => val.product_id == product.id);
        }

        addRecipe(product) {
            if (!this._recipe_products) this._recipe_products = [];
            let recipe_product = {
                product_name: product.product_name,
                code: product.code,
                guarantee_data: product.guarantee_data,
                product_id: product.product_id,
                units: product.units,
                order_code: (product.order_code || {}).name
            }
            this._recipe_products.push(new RecipeProduct(recipe_product, this));
        }

        removeRecipe(index) {
            this._recipe_products.splice(index, 1);
        }

        get accessories() {
            return this._accessories || [];
        }

        set accessories(value) {
            this._accessories = (value || []).map(val => new ProductAccessory(val, this));
        }

        accessoryExist(product) {
            return this.accessories.find(val => val.product_id == product.id);
        }

        addAccessory(product) {
            if (!this._accessories) this._accessories = [];
            let accessory = {
                product_name: product.product_name,
                code: product.code,
                product_id: product.product_id,
                order_code: product.order_code,
                units: product.units
            }
            this._accessories.push(new ProductAccessory(accessory, this));
        }

        removeAccessory(index) {
            this._accessories.splice(index, 1);
        }

        get company_coefficients() {
            return this._company_coefficients || [];
        }

        set company_coefficients(value) {
            this._company_coefficients = (value || []).map(val => new ProductCompanyCoefficient(val, this));
        }

        addCompanyCoefficient(product) {
            if (!this._company_coefficients) this._company_coefficients = [];
            this._company_coefficients.push(new ProductCompanyCoefficient({coefficient: 1}, this));
        }

        removeCompanyCoefficient(index) {
            this._company_coefficients.splice(index, 1);
        }

        get environment_tax_coefficient() {
            return this._environment_tax_coefficient;
        }

        set environment_tax_coefficient(value) {
            this._environment_tax_coefficient = Number(value);
        }

        get rate_liquidation() {
            return this._rate_liquidation;
        }

        set rate_liquidation(value) {
            this._rate_liquidation = Number(value);
        }

        get vat_percent() {
            return this._vat_percent;
        }

        set vat_percent(value) {
            this._vat_percent = Number(value);
        }

        get submit_data() {
            return {
                product_type: this.product_type,
                promotion: this.promotion,
                need_environment_tax: this.need_environment_tax,
                environment_tax_coefficient: this._environment_tax_coefficient,
                model_id: this.model_id,
                code: this.code,
                product_cate: this.product_cate,
                name: this.name,
                common_name: this.common_name,
                english_name: this.english_name,
                barcode: this.barcode,
                note: this.note,
                guarantee: this._guarantee,
                guarantee_type: this.guarantee_type,
                norm: this._norm,
                group_id: this.group_id,
                vat_percent: this.vat_percent,
                attribute: (this.attributes || [])
                    .map(val => ({
                        attribute_id: val.id,
                        unittech_id: val.unittech_id,
                        value: val.value,
                        require: val.require,
                        need_print: val.need_print
                    })),
                product_attributes: this.product_attributes,
                brand_id: this.brand_id,
                origin_id: this.origin_id,
                manufacture_id: this.manufacture_id,
                // barcodes: this.barcodes,
                barcode_id: this.barcode_id,
                company_id: this.company_id,
                suppliers: this.suppliers,
                avatar: this.avatar,
                galleries: this.galleries,
                videos: this.videos,
                units: this.units.map(val => val.submit_data),
                customs_name: this.customs_name,
                hs_code: this.hs_code,
                import_tax: this._import_tax,
                min_buy_qty: this.min_buy_qty,
                min_stock_qty: this.min_stock_qty,
                standard_accessories: this.standard_accessories,
                recipe_products: this.recipe_products.map(val => val.submit_data),
                accessories: this.accessories.map(val => val.submit_data),
                install_accessories: this.install_accessories.map(val => val.submit_data),
                repair_accessories: this.repair_accessories.map(val => val.submit_data),
                rate_liquidation: this.rate_liquidation,
                weight: this._weight,
                size: this._size,
                tech_attachments: this.tech_attachments.map(val => val.submit_data),
                company_coefficients: this.company_coefficients.map(val => val.submit_data),
                group_ids_use: this.group_ids_use,
                product_ids_use: this.products_use.map(val => val.id),
                vehicle_manufact_ids: this.vehicle_manufact_ids || null,
                vehicle_brand_ids: this.vehicle_brand_ids || null,
                vehicle_model_ids: this.vehicle_model_ids || null,
                vehicle_life_ids: this.vehicle_life_ids || null,
                vehicle_models: this.vehicle_models ? this.vehicle_models.map(val => ({
                    id: val.id,
                    vehicle_life_ids: val.vehicle_life_ids,
                })) : null,
            }
        }

        get same_price_warning() {
            if (!this.can_show_price) return false;
            return this.units.find(val => val.same_price_warning);
        }

        get can_show_price() {
            return @json(Auth::user()->can('Quản lý giá')) || !this.id;
        }

        get can_update_recipe() {
            return true;
            // return !this.recipe_products.find(val => val.id);
        }

        get can_update_accessory() {
            return !this.accessories.find(val => val.id);
        }

        get tech_attachments() {
            return this._tech_attachments || [];
        }

        set tech_attachments(value) {
            this._tech_attachments = (value || []).map(val => new ProductTechAttachment(val, this))
        }

        addTechAttachment() {
            if (!this._tech_attachments) this._tech_attachments = [];
            this._tech_attachments.push(new ProductTechAttachment({}, this));
        }

        removeTechAttachment(index) {
            this._tech_attachments.splice(index, 1);
        }

        get install_accessories() {
            return this._install_accessories || [];
        }

        set install_accessories(value) {
            this._install_accessories = (value || []).map(val => new ProductInstallAccessory(val, this));
        }

        installAccessoryExist(product) {
            return this.install_accessories.find(val => val.product_id == product.id);
        }

        addInstallAccessory(product) {
            if (!this._install_accessories) this._install_accessories = [];
            let install_accessory = {
                product_name: product.product_name,
                code: product.code,
                product_id: product.product_id,
                order_code: product.order_code,
                units: product.units
            }
            this._install_accessories.push(new ProductInstallAccessory(install_accessory, this));
        }

        removeInstallAccessory(index) {
            this._install_accessories.splice(index, 1);
        }

        get repair_accessories() {
            return this._repair_accessories || [];
        }

        set repair_accessories(value) {
            this._repair_accessories = (value || []).map(val => new ProductRepairAccessory(val, this));
        }

        repairAccessoryExist(product) {
            return this.repair_accessories.find(val => val.product_id == product.id);
        }

        addRepairAccessory(product) {
            if (!this._repair_accessories) this._repair_accessories = [];
            let repair_accessory = {
                product_name: product.product_name,
                code: product.code,
                product_id: product.product_id,
                order_code: product.order_code,
                units: product.units
            }
            this._repair_accessories.push(new ProductRepairAccessory(repair_accessory, this));
        }

        removeRepairAccessory(index) {
            this._repair_accessories.splice(index, 1);
        }

        get products_use() {
            return this._products_use || [];
        }

        set products_use(value) {
            this._products_use = value;
        }

        productUseExist(product) {
            console.log(product)
            return this.products_use.find(val => val.product_id == product.id);
        }

        addProductsUse(product) {
            if (!this._products_use) this._products_use = [];
            let product_use = {
                product_name: product.product_name,
                code: product.code,
                id: product.id,
                order_code: product.order_code,
                units: product.units
            }
            this._products_use.push(product_use);
        }

        removeProductsUse(index) {
            this._products_use.splice(index, 1);
        }
    }
</script>
