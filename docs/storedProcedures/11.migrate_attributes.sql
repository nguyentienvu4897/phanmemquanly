CREATE PROCEDURE `migrate_attributes`()
BEGIN
	INSERT INTO `tanphat_dev`.`attributes`
	(`id`,
	`status`,
	`name`,
	`attribute_code`,
	`attributeset_id`,
	`is_filter`,
	`created_by`,
	`updated_by`,
	`created_at`,
	`updated_at`)
	(
		SELECT a.id, 1, at.name, a.attribute_code,
			(case
				when a.attributeset_id = 0 then null
                else a.attributeset_id end
                ) attributeset_id,
            a.is_filter, 1, null,
			a.created_at, a.updated_at from `tanphat`.`attributes` a inner join `tanphat`.`attribute_translations` at
            on a.id = at.attribute_id and at.locale = 'vi'
	);
END
