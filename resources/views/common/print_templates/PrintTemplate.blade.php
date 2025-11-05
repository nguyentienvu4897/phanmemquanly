<script>
    class PrintTemplate extends BaseClass {
        types = @json(\App\Model\Sale\QuotationTemplate::TYPES);


        get submit_data() {
            let data = {
                code: this.code,
                name: this.name,
                type: this.type,
                supplier_id: this.supplier_id,
                template: this.template,
            }

            return data;
        }
    }
</script>
