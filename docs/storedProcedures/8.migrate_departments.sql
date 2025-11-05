CREATE PROCEDURE `migrate_departments`()
BEGIN
INSERT INTO `tanphat_dev`.`departments`
(`id`,
`status`,
`name`,
`code`,
`branch_id`,
`email`,
`fax`,
`hotline`,
`telephone`,
`fanpage`,
`skype`,
`zalo`,
`geolocation`,
`image`,
`background`,
`image_intro`,
`layout_background`,
`position`,
`created_by`,
`updated_by`,
`created_at`,
`updated_at`)
(
	SELECT d.id, d.status, dt.name, d.code, d.branch, d.email, d.fax, d.hotline, d.telephone,
    d.fanpage, d.skype, d.zalo, d.geolocation, d.image, d.background, d.image_intro, d.layout_background,
    d.position, 1, null, d.created_at, d.updated_at from `tanphat`.`departments` d inner join
    `tanphat`.`department_translations` dt on d.id = dt.department_id and dt.locale = 'vi'
);
END
