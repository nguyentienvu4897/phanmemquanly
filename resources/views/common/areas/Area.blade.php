<script>
    class Area extends BaseClass
    {
        before(form) {
            this.no_set = ['nation_name'];
            this.nations = @json(\App\Model\Common\Nation::getForSelect());
        }

        after(form) {
        }

        get nation_name() {
            if (this.nation_id) {
                return this.nations.find(val=> val.id == this.nation_id).name;
            }
        }

        get submit_data() {
            return {
                id: this.id,
                name: this.name,
                nation_id: this.nation_id,
                nation_name: this.nation_name,
            }
        }
    }
</script>
