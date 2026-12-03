
CREATE DATABASE cineportal;
USE cineportal;

-- Users (superclass)
CREATE TABLE users (
    userID INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    username VARCHAR(50) NOT NULL,
    role ENUM('admin','user') DEFAULT 'user'
);

-- Content (superclass)
CREATE TABLE content (
    content_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    genre VARCHAR(100),
    release_year INT,
    created_by INT,
    FOREIGN KEY (created_by) REFERENCES users(userID) ON DELETE SET NULL
);

-- Movies (subclass of content)
CREATE TABLE movies (
    movieID INT AUTO_INCREMENT PRIMARY KEY,
    content_id INT NOT NULL,
    FOREIGN KEY (content_id) REFERENCES content(content_id) ON DELETE CASCADE
);

-- Series (subclass of content)
CREATE TABLE series (
    seriesID INT AUTO_INCREMENT PRIMARY KEY,
    content_id INT NOT NULL,
    FOREIGN KEY (content_id) REFERENCES content(content_id) ON DELETE CASCADE
);

-- Actors (superclass)
CREATE TABLE actors (
    actorID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    bio TEXT,
    birthyear INT
);

-- MovieActors (subclass relationship)
CREATE TABLE movieactors (
    movieID INT NOT NULL,
    actorID INT NOT NULL,
    PRIMARY KEY (movieID, actorID),
    FOREIGN KEY (movieID) REFERENCES movies(movieID) ON DELETE CASCADE,
    FOREIGN KEY (actorID) REFERENCES actors(actorID) ON DELETE CASCADE
);

-- SeriesActors (subclass relationship)
CREATE TABLE seriesactors (
    seriesID INT NOT NULL,
    actorID INT NOT NULL,
    PRIMARY KEY (seriesID, actorID),
    FOREIGN KEY (seriesID) REFERENCES series(seriesID) ON DELETE CASCADE,
    FOREIGN KEY (actorID) REFERENCES actors(actorID) ON DELETE CASCADE
);

-- Ratings
CREATE TABLE ratings (
    ratingID INT AUTO_INCREMENT PRIMARY KEY,
    content_type ENUM('movie','series') NOT NULL,
    contentID INT NOT NULL,
    userID INT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    FOREIGN KEY (userID) REFERENCES users(userID) ON DELETE CASCADE
);

-- Comments
CREATE TABLE comments (
    commentID INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    content_id INT NOT NULL,
    content_type ENUM('movie','series') NOT NULL,
    comment TEXT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(userID) ON DELETE CASCADE
);

-- Favourites
CREATE TABLE favourites (
    user_id INT NOT NULL,
    content_id INT NOT NULL,
    content_type ENUM('movie','series') NOT NULL,
    PRIMARY KEY (user_id, content_id),
    FOREIGN KEY (user_id) REFERENCES users(userID) ON DELETE CASCADE
);

-- Watchlist
CREATE TABLE watchlist (
    user_id INT NOT NULL,
    content_id INT NOT NULL,
    content_type ENUM('movie','series') NOT NULL,
    PRIMARY KEY (user_id, content_id),
    FOREIGN KEY (user_id) REFERENCES users(userID) ON DELETE CASCADE
);


