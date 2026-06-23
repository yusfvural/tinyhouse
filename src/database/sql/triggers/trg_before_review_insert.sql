-- Yeni bir yorum eklenmeden önce tetiklenir.
-- Yorum yapan kullanıcının, ilgili ev için 'confirmed' statüsünde ve
-- check-out tarihi geçmiş bir rezervasyonu olup olmadığını kontrol eder.
DROP TRIGGER IF EXISTS `trg_before_review_insert`;

DELIMITER $$
CREATE TRIGGER `trg_before_review_insert`
BEFORE INSERT ON `reviews`
FOR EACH ROW
BEGIN
    DECLARE reservation_exists INT;

    SELECT
        COUNT(*) INTO reservation_exists
    FROM
        `reservations`
    WHERE
        `id` = NEW.reservation_id AND
        `user_id` = NEW.user_id AND
        `tiny_house_id` = NEW.tiny_house_id AND
        `status` = 'confirmed' AND
        `check_out` <= CURDATE();

    IF reservation_exists = 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Geçerli bir tamamlanmış rezervasyon olmadan yorum yapılamaz.';
    END IF;
END$$
DELIMITER ;
