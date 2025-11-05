CREATE PROCEDURE `migrate_branchs`()
BEGIN
INSERT INTO `tanphat_dev`.`branchs`
(`id`,
`status`,
`name`,
`email`,
`telephone`,
`fax`,
`latlng`,
`position`,
`created_by`,
`updated_by`,
`created_at`,
`updated_at`)
(
	SELECT b.id, 1, bt.name, b.email, b.telephone, b.fax, b.latlng, b.position, 1, null, b.created_at, b.updated_at FROM
    `tanphat`.`branches` b inner join `tanphat`.`branch_translations` bt on b.id = bt.branch_id and bt.locale = 'vi'
);
END
