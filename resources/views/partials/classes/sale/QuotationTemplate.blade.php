@include('partials.classes.sale.QuotationTemplateProduct')
<script>
    class QuotationTemplate extends BaseClassWithFile {
        types = @json(\App\Model\Sale\QuotationTemplate::TYPES);

        get types() {
            return types;
        }

        get isParent() {
            return this.type == 2;
        }

        get type() {
            return this._type || 1;
        }

        set type(value) {
            this._type = value;
        }

        get quotation_templates() {
            return this._quotation_templates || [];
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        set quotation_templates(values) {
            this._quotation_templates = values;
        }

        addQuotationTemplate(quotationTemplate) {
            if (!this._quotation_templates) this._quotation_templates = [];
            const exist = this._quotation_templates.some(function(el) {
                return el.id == quotationTemplate.id;
            });
            if(!exist) this._quotation_templates.push(quotationTemplate);
        }

        removeQuotationTemplate(index) {
            this._quotation_templates.splice(index, 1);
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new QuotationTemplateProduct(val, this))
        }

        addProduct(product) {
            if (!this._products) this._products = [];
            this._products.push(new QuotationTemplateProduct({...product, qty: 1}, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }

        get submit_data() {
            let data = {
                name: this.name,
                type: this.type,
                note: this.note,
                quotation_templates: this.quotation_templates.map(val => val.id),
                products: this.products.map(val => val.submit_data),
                delete_attachments: this.delete_attachments
            }
            data = jsonToFormData(data);
            if (this.addition_attachments) {
                this.addition_attachments.forEach((a, ia) => {
                    if (a.submit_data) data.append(`attachments[${ia}]`, a.submit_data);
                })
            }
            return data;
        }
    }
</script>
