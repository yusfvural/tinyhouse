-- Yeni bir rezervasyon eklendikten sonra tetiklenir.
-- `payments` tablosuna otomatik olarak 'pending' durumunda bir ödeme kaydı ekler.
DROP TRIGGER IF EXISTS `trg_after_reservation_insert`;

DELIMITER $$
CREATE TRIGGER `trg_after_reservation_insert`
AFTER INSERT ON `reservations`
FOR EACH ROW
BEGIN
    -- Insert a corresponding payment record with 'pending' status
    INSERT INTO `payments` (
        `reservation_id`,
        `amount`,
        `status`,
        `created_at`
    )
    VALUES (
        NEW.id,
        NEW.total_price,
        'pending',
        CURRENT_TIMESTAMP
    );
END$$
DELIMITER ;
