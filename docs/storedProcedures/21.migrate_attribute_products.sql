CREATE PROCEDURE `migrate_attribute_products`()
BEGIN
	INSERT INTO `tanphat_dev`.`attribute_products`
	(`id`,
	`product_id`,
	`attribute_id`,
	`unittech_id`,
	`created_by`,
	`updated_by`,
	`created_at`,
	`updated_at`)
    (SELECT ap.id, ap.product_id, ap.attribute_id, ap.unittech_id, 1, null, now(), now() from
    `tanphat`.`attribute_products` ap);
END
