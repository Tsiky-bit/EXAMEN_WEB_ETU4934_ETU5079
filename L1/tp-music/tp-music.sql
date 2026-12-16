

-- ========================================
-- TABLE : users
-- ========================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================================
-- TABLE : artists
-- ========================================
CREATE TABLE artists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

-- ========================================
-- TABLE : albums
-- ========================================
CREATE TABLE albums (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    artist_id INT,
    release_year YEAR
);

-- ========================================
-- TABLE : songs
-- ========================================
CREATE TABLE songs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    duration INT,
    artist_id INT,
    album_id INT
);

-- ========================================
-- TABLE : playlists
-- ========================================
CREATE TABLE playlists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    user_id INT
);

-- ========================================
-- TABLE : playlist_songs
-- ========================================
CREATE TABLE playlist_songs (
    playlist_id INT,
    song_id INT,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (playlist_id, song_id)
);

-- ========================================
-- TABLE : likes (optionnel)
-- ========================================
CREATE TABLE likes (
    user_id INT,
    song_id INT,
    PRIMARY KEY (user_id, song_id)
);

-- ========================================
-- TABLE : history (optionnel)
-- ========================================
CREATE TABLE history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    song_id INT,
    listened_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================================
-- INSERT : ARTISTS (30 artistes)
-- ========================================
INSERT INTO artists (name) VALUES
('Taylor Swift'),
('Drake'),
('Ed Sheeran'),
('BTS'),
('The Weeknd'),
('Ariana Grande'),
('Billie Eilish'),
('Bruno Mars'),
('Rihanna'),
('Justin Bieber'),
INSERT INTO artists (name) VALUES
('Rossy'),
('Jaojoby'),
('Poopy'),
('Tence Mena'),
('Wawa'),
('Big MJ'),
('Samoela'),
('Mahaleo'),
('Bodo'),
('Njakatiana'),
('Coldplay'),
('Imagine Dragons'),
('Eminem'),
('Kendrick Lamar'),
('Dua Lipa'),
('Olivia Rodrigo'),
('Travis Scott'),
('Sia'),
('Shawn Mendes'),
('Maroon 5');

-- ========================================
-- INSERT : ALBUMS
-- ========================================
INSERT INTO albums (title, artist_id, release_year) VALUES
('1989', 1, 2014),
('Scorpion', 2, 2018),
('Divide', 3, 2017),
('BE', 4, 2020),
('After Hours', 5, 2020),
('Sweetener', 6, 2018),
('Happier Than Ever', 7, 2021),
('24K Magic', 8, 2016),
('Anti', 9, 2016),
('Justice', 10, 2021),
('Tapolaka Glady', 11, 2000),
('Salegy Forever', 12, 2005),
('Best of Poopy', 13, 2010),
('Mifankatia', 14, 2015),
('Mozika Mafana', 15, 2018),
('Parachutes', 21, 2000),
('Evolve', 22, 2017),
('Recovery', 23, 2010),
('DAMN.', 24, 2017),
('Future Nostalgia', 25, 2020);

-- ========================================
-- INSERT : SONGS
-- ========================================
INSERT INTO songs (title, duration, artist_id, album_id) VALUES
('Shake It Off', 210, 1, 1),
('God''s Plan', 198, 2, 2),
('Shape of You', 240, 3, 3),
('Dynamite', 199, 4, 4),
('Blinding Lights', 200, 5, 5),
('No Tears Left To Cry', 205, 6, 6),
('Bad Guy', 194, 7, 7),
('24K Magic', 220, 8, 8),
('Work', 230, 9, 9),
('Peaches', 198, 10, 10),
('Malemilemy', 250, 11, 11),
('Samy Zaho', 260, 12, 12),
('Raha Nofiko', 240, 13, 13),
('Tiako Ianao', 230, 14, 14),
('Anao Ny Foko', 210, 15, 15),
('Aza Miala', 220, 16, NULL),
('Rivotra', 215, 17, NULL),
('Isekely', 200, 18, NULL),
('Fitiavana', 205, 19, NULL),
('Tsy Ho Hadino', 225, 20, NULL),
('Yellow', 210, 21, 16),
('Believer', 204, 22, 17),
('Not Afraid', 250, 23, 18),
('HUMBLE.', 177, 24, 19),
('Don''t Start Now', 183, 25, 20),
('Drivers License', 242, 26, NULL),
('SICKO MODE', 312, 27, NULL),
('Chandelier', 216, 28, NULL),
('Stitches', 207, 29, NULL),
('Sugar', 235, 30, NULL);

-- ========================================
-- INSERT : USERS
-- ========================================
INSERT INTO users (username, email, password) VALUES
('alice', 'alice@mail.com', '1234'),
('bob', 'bob@mail.com', '1234'),
('charlie', 'charlie@mail.com', '1234');

-- ========================================
-- INSERT : PLAYLISTS
-- ========================================
INSERT INTO playlists (name, user_id) VALUES
('Mes hits préférés', 1),
('Chill', 2),
('Mozika Malagasy', 3);

-- ========================================
-- INSERT : PLAYLIST_SONGS
-- ========================================
INSERT INTO playlist_songs (playlist_id, song_id) VALUES
(1, 1),
(1, 3),
(1, 5),
(2, 6),
(2, 7),
(2, 8),
(3, 11),
(3, 12),
(3, 13),
(3, 14);

-- ========================================
-- INSERT : LIKES
-- ========================================
INSERT INTO likes (user_id, song_id) VALUES
(1, 1),
(1, 5),
(2, 3),
(2, 7),
(3, 11),
(3, 12);

-- ========================================
-- INSERT : HISTORY
-- ========================================
INSERT INTO history (user_id, song_id) VALUES
(1, 1),
(1, 3),
(1, 5),
(2, 6),
(2, 7),
(3, 11),
(3, 12),
(3, 13);