CREATE PROCEDURE `migrate_manufactures`()
BEGIN
	INSERT INTO `tanphat_dev`.`manufactures`
(`id`,
`status`,
`name`,
`icon`,
`position`,
`image`,
`created_by`,
`updated_by`,
`created_at`,
`updated_at`)
(
	SELECT m.id, 1, mt.name, m.icon, m.position, m.image, 1, null, m.created_at, m.updated_at from `tanphat`.`manufactures` m
    INNER JOIN `tanphat`.`manufacture_translations` mt on m.id = mt.manufacture_id and mt.locale = 'vi'
);
END
