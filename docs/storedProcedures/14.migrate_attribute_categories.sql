CREATE PROCEDURE `migrate_attribute_categories`()
BEGIN
	INSERT INTO `tanphat_dev`.`attribute_categories`
	(`id`,
	`category_id`,
	`attribute_id`,
	`created_by`,
	`updated_by`,
	`created_at`,
	`updated_at`)
    (
		SELECT a.id, a.categorie_id, a.attribute_id, 1, null, now(), now()
        from `tanphat`.`attribute_categories` a inner join `tanphat`.`attributes` at on a.attribute_id = at.id
        inner join `tanphat`.`categories` c on a.categorie_id = c.id
    );
END
