<script>
    class BonusBusinessEmployeeReport {
        constructor(form, parent) {
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                }
            }
        }

    }
</script>
