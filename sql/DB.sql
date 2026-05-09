-- CREATE DATABASE
CREATE DATABASE goats_board;
USE goats_board;

-- USERS TABLE
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(100)
);

-- SPORTS TABLE
CREATE TABLE sports (
    sport_id INT AUTO_INCREMENT PRIMARY KEY,
    sport_name VARCHAR(50),
    description TEXT
);

-- PLAYERS TABLE
CREATE TABLE players (
    player_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    sport_id INT,
    description TEXT,
    FOREIGN KEY (sport_id) REFERENCES sports(sport_id)
);

-- VOTES TABLE
CREATE TABLE votes (
    vote_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    player_id INT,
    sport_id INT,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (player_id) REFERENCES players(player_id),
    FOREIGN KEY (sport_id) REFERENCES sports(sport_id),
    UNIQUE(user_id, sport_id)
);

-- View Table 
DROP VIEW IF EXISTS leaderboard_view;

CREATE VIEW leaderboard_view AS
SELECT 
    players.player_id,
    players.name, 
    sports.sport_name, 
    COUNT(votes.vote_id) AS total_votes
FROM players
JOIN sports ON players.sport_id = sports.sport_id
LEFT JOIN votes ON players.player_id = votes.player_id
GROUP BY players.player_id, players.name, sports.sport_name;

-- Trigger 
DROP TRIGGER IF EXISTS prevent_duplicate_vote;

DELIMITER //

CREATE TRIGGER prevent_duplicate_vote
BEFORE INSERT ON votes
FOR EACH ROW
BEGIN
    IF EXISTS (
        SELECT 1 FROM votes
        WHERE user_id = NEW.user_id 
        AND sport_id = NEW.sport_id
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'You have already voted in this sport';
    END IF;
END //

DELIMITER ;

-- INSERT SPORTS
INSERT INTO sports (sport_name, description) VALUES
('Cricket', 'Bat and ball sport'),
('Basketball', 'Team sport with hoops'),
('Tennis', 'Racket sport'),
('F1', 'Formula One racing'),
('Football', 'Soccer sport'),
('Boxing', 'Combat sport'),
('Golf', 'Club and ball sport'),
('MMA', 'fight');

-- INSERT PLAYERS

-- Cricket
INSERT INTO players (name, sport_id, description) VALUES
('Sachin Tendulkar', 1, 'Legend'),
('Virat Kohli', 1, 'Modern legend'),
('MS Dhoni', 1, 'Captain'),
('Ricky Ponting', 1, 'Australia great'),
('Jacques Kallis', 1, 'All-rounder'),
('Brian Lara', 1, 'Stylish'),
('Kumar Sangakkara', 1, 'Elegant'),
('Wasim Akram', 1, 'Bowler'),
('Muralitharan', 1, 'Spinner'),
('AB de Villiers', 1, '360 player');

-- Basketball
INSERT INTO players (name, sport_id, description) VALUES
('Michael Jordan', 2, 'GOAT'),
('LeBron James', 2, 'Legend'),
('Kobe Bryant', 2, 'Mamba'),
('Magic Johnson', 2, 'Playmaker'),
('Larry Bird', 2, 'Legend'),
('Shaquille ONeal', 2, 'Center'),
('Tim Duncan', 2, 'Fundamental'),
('Stephen Curry', 2, 'Shooter'),
('Kevin Durant', 2, 'Scorer'),
('Wilt Chamberlain', 2, 'Record holder');

-- Tennis
INSERT INTO players (name, sport_id, description) VALUES
('Roger Federer', 3, 'Legend'),
('Rafael Nadal', 3, 'Clay king'),
('Novak Djokovic', 3, 'Champion'),
('Pete Sampras', 3, 'Serve master'),
('Andre Agassi', 3, 'All-round'),
('Bjorn Borg', 3, 'Cool'),
('Andy Murray', 3, 'Champion'),
('John McEnroe', 3, 'Icon'),
('Ivan Lendl', 3, 'Great'),
('Stefan Edberg', 3, 'Elegant');

-- F1
INSERT INTO players (name, sport_id, description) VALUES
('Michael Schumacher', 4, 'Legend'),
('Lewis Hamilton', 4, 'Champion'),
('Ayrton Senna', 4, 'Icon'),
('Sebastian Vettel', 4, 'Champion'),
('Alain Prost', 4, 'Professor'),
('Max Verstappen', 4, 'Star'),
('Niki Lauda', 4, 'Legend'),
('Fernando Alonso', 4, 'Champion'),
('Kimi Raikkonen', 4, 'Iceman'),
('Nigel Mansell', 4, 'Champion');

-- Football
INSERT INTO players (name, sport_id, description) VALUES
('Lionel Messi', 5, 'GOAT'),
('Cristiano Ronaldo', 5, 'Legend'),
('Pele', 5, 'King'),
('Maradona', 5, 'Icon'),
('Zidane', 5, 'Midfielder'),
('Ronaldinho', 5, 'Magician'),
('Cruyff', 5, 'Vision'),
('Beckenbauer', 5, 'Defender'),
('Ronaldo Nazario', 5, 'Striker'),
('Thierry Henry', 5, 'Forward');

-- Boxing
INSERT INTO players (name, sport_id, description) VALUES
('Muhammad Ali', 6, 'Greatest'),
('Mike Tyson', 6, 'Power'),
('Floyd Mayweather', 6, 'Undefeated'),
('Sugar Ray Robinson', 6, 'Legend'),
('Manny Pacquiao', 6, 'Champion'),
('George Foreman', 6, 'Strong'),
('Joe Frazier', 6, 'Warrior'),
('Rocky Marciano', 6, 'Undefeated'),
('Evander Holyfield', 6, 'Champion'),
('Lennox Lewis', 6, 'King');

-- Golf
INSERT INTO players (name, sport_id, description) VALUES
('Tiger Woods', 7, 'Legend'),
('Jack Nicklaus', 7, 'Great'),
('Arnold Palmer', 7, 'King'),
('Gary Player', 7, 'Champion'),
('Phil Mickelson', 7, 'Lefty'),
('Rory McIlroy', 7, 'Star'),
('Tom Watson', 7, 'Champion'),
('Ben Hogan', 7, 'Legend'),
('Sam Snead', 7, 'Record'),
('Seve Ballesteros', 7, 'Icon');

SELECT * FROM sports;
SELECT * FROM players;
SELECT COUNT(*) FROM players;
SELECT * FROM votes;
SELECT * FROM users;
SELECT * FROM leaderboard_view;
INSERT INTO votes (user_id, player_id, sport_id)
VALUES (1, 1, 1);
SELECT COUNT(*) FROM users;
SELECT DATABASE();

-- Admin creation 
USE goats_board;

SET SQL_SAFE_UPDATES = 0;

UPDATE users
SET role='admin'
WHERE user_id = 8;

SET SQL_SAFE_UPDATES = 8;
SELECT * FROM users;

