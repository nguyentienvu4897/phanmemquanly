CREATE PROCEDURE `migrate_origins`()
BEGIN
	INSERT INTO `tanphat_dev`.`origins`
(`id`,
`status`,
`name`,
`code`,
`icon`,
`position`,
`image`,
`created_by`,
`updated_by`,
`created_at`,
`updated_at`)
(
	SELECT o.id, 1, ot.name, o.code, o.icon, o.position, o.image, 1, null, o.created_at, o.updated_at from `tanphat`.`origins` o
    INNER JOIN `tanphat`.`origin_translations` ot on o.id = ot.origin_id and ot.locale = 'vi'
);
END
