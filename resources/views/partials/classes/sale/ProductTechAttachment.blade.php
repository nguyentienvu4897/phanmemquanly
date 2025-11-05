<script>
    class ProductTechAttachment {
        constructor(obj, parent) {
        	this.no_set = [];
            this.parent = parent;
            this.addition_attachments = [];
            for (let key in obj) {
                if (!this.no_set.includes(key)) this[key] = obj[key];
            }
        }

        get types() {
            let used = this.parent.tech_attachments.reduce((acc, cur) => {
                if (cur != this) acc.push(cur.attachment_type_id);
                return acc;
            }, []);
            return this.parent.attachment_types.filter(val => !arrayInclude(used, val.id));
        }

        get submit_data() {
            return {
                id: this.id,
                attachment_type_id: this.attachment_type_id,
                delete_attachments: this.delete_attachments,
            }
        }

        addFile() {
            if (!this.addition_attachments) this.addition_attachments = [];
            this.addition_attachments.push({});
        }

        removeFile(index) {
            this.addition_attachments.splice(index, 1);
        }

        deleteFile(file) {
            if (!this.delete_attachments) this.delete_attachments = [];
            this.delete_attachments.push(file.id);
            this.files = this.files.filter(val => val.id != file.id);
        }

    }
</script>
