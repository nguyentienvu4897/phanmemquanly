CREATE PROCEDURE `migrate_products`()
BEGIN
	INSERT INTO `tanphat_dev`.`products`
	(`id`,
	`status`,
	`product_type`,
	`model`,
	`barcode`,
	`serial_number`,
	`code`,
	`name`,
	`guarantee`,
	`guarantee_type`,
	`sale_max_percent`,
	`brand_id`,
	`manufacture_id`,
	`origin_id`,
	`unit_id`,
	`group_id`,
	`cost_price`,
	`avatar`,
	`short_description`,
	`product_attributes`,
	`special_feature`,
	`comment_temp`,
	`norm`,
	`created_by`,
	`updated_by`,
	`created_at`,
	`updated_at`)
    (
		SELECT p.id, p.status, p.product_type, p.model, p.barcode, p.serial_number,
        p.code, pt.name, p.guarantee, p.guarantee_type, null, p.brand_id, p.manufacture_id,
        p.origin_id, p.unit_id, p.group_id, 0, null, pt.short_description, pt.description, pt.special_feature, null, null,
        1, null, p.created_at, p.updated_at from `tanphat`.`products` p
        inner join `tanphat`.`product_translations` pt
        on p.id = pt.product_id and pt.locale = 'vi'
        inner join `tanphat`.`origins` o on o.id = p.origin_id
    );
END
