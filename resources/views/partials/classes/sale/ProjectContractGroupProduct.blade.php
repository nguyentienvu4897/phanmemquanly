<script>
    class ProjectContractGroupProduct extends BaseChildClass {

        before(form) {
            this.no_set = [];
            this.number = ['qty', 'total_cost', 'extra_cost', 'price_with_extra', 'cost_after_extra', 'price'];
        }

        after(form) {}
    }
</script>
