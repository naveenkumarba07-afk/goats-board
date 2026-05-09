USE goats_board;

START TRANSACTION;

INSERT INTO votes (user_id, player_id, sport_id)
VALUES (2, 3, 1);

COMMIT;

START TRANSACTION;

INSERT INTO votes (user_id, player_id, sport_id)
VALUES (3, 4, 1);

ROLLBACK;
SELECT * FROM votes;