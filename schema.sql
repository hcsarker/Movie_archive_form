CREATE DATABASE IF NOT EXISTS movie_archive;
USE movie_archive;

CREATE TABLE IF NOT EXISTS movies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  movie_name VARCHAR(255) NOT NULL,
  movie_type VARCHAR(100) NOT NULL,
  release_date DATE NOT NULL,
  producer_name VARCHAR(255) NOT NULL,
  rotten_tomato_rating DECIMAL(3,1) NOT NULL
);
