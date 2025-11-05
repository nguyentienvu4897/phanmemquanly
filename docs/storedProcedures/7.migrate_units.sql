CREATE PROCEDURE `migrate_units`()
BEGIN
INSERT INTO `tanphat_dev`.`units`
(`id`,
`status`,
`name`,
`code`,
`created_by`,
`updated_by`,
`created_at`,
`updated_at`)
(
	SELECT u.id, u.status, ut.name, u.code, 1, null, u.created_at, u.updated_at from `tanphat`.`units` u
    inner join `tanphat`.`unit_translations` ut on u.id = ut.unit_id and ut.locale = 'vi'
);
END
