CREATE PROCEDURE `migrate_unitteches`()
BEGIN
	INSERT INTO `tanphat_dev`.`unitteches`
		(`id`,
		`name`,
		`note`,
		`created_by`,
		`updated_by`,
		`created_at`,
		`updated_at`)
        (
			SELECT u.id, u.name, u.note, 1, null, u.created_at, u.updated_at from `tanphat`.`unittechs` u
        );
END
