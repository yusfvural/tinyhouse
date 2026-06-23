-- Ev sahibinin aylık gelirini raporlayan stored procedure
-- Parametreler: ev sahibi ID'si, yıl, ay
-- Belirtilen ev sahibinin, ilgili ay ve yılda 'completed' statüsündeki
-- ödemelerinden elde ettiği toplam geliri hesaplar.
DROP PROCEDURE IF EXISTS `sp_monthly_revenue_report`;

DELIMITER $$
CREATE PROCEDURE `sp_monthly_revenue_report`(
    IN `p_owner_id` BIGINT UNSIGNED,
    IN `p_year` INT,
    IN `p_month` INT
)
BEGIN
    SELECT
        th.owner_id,
        SUM(p.amount) AS total_revenue
    FROM
        payments p
    JOIN
        reservations r ON p.reservation_id = r.id
    JOIN
        tiny_houses th ON r.tiny_house_id = th.id
    WHERE
        th.owner_id = p_owner_id
        AND YEAR(p.created_at) = p_year
        AND MONTH(p.created_at) = p_month
        AND p.status = 'completed'
    GROUP BY
        th.owner_id;
END$$
DELIMITER ;
