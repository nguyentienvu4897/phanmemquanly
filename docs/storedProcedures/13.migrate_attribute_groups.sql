CREATE PROCEDURE `migrate_attribute_groups`()
BEGIN
	INSERT INTO `tanphat_dev`.`attribute_groups`
	(`id`,
	`group_id`,
	`attribute_id`,
	`created_by`,
	`updated_by`,
	`created_at`,
	`updated_at`)
    (
		SELECT a.id, a.group_id, a.attribute_id, 1, null, now(), now()
        from `tanphat`.`attribute_groups` a inner join `tanphat`.`groups` g on a.group_id = g.id
        inner join `tanphat`.`attributes` at on a.attribute_id = at.id
    );
END
