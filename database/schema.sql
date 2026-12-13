CREATE DATABASE IF NOT EXISTS meteoclima CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE meteoclima;

CREATE TABLE users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','user') NOT NULL DEFAULT 'user',
 api_token_hash CHAR(64) NULL,
 remember_token_hash CHAR(64) NULL,
 remember_expires DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE locations (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 country VARCHAR(100) NOT NULL DEFAULT 'Moldova',
 latitude DECIMAL(9,6) NOT NULL,
 longitude DECIMAL(9,6) NOT NULL,
 timezone VARCHAR(80) NOT NULL DEFAULT 'Europe/Chisinau',
 created_by BIGINT UNSIGNED NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_locations_user FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL,
 INDEX idx_location_coords(latitude,longitude)
) ENGINE=InnoDB;

CREATE TABLE weather_readings (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 location_id BIGINT UNSIGNED NOT NULL,
 observed_at DATETIME NOT NULL,
 temperature DECIMAL(5,2) NOT NULL,
 feels_like DECIMAL(5,2) NULL,
 humidity TINYINT UNSIGNED NOT NULL,
 pressure DECIMAL(7,2) NULL,
 wind_speed DECIMAL(6,2) NULL,
 wind_direction SMALLINT NULL,
 precipitation DECIMAL(7,2) NULL DEFAULT 0,
 dew_point DECIMAL(5,2) NULL,
 source VARCHAR(40) NOT NULL DEFAULT 'open-meteo',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_location_observed(location_id,observed_at),
 CONSTRAINT fk_readings_location FOREIGN KEY(location_id) REFERENCES locations(id) ON DELETE CASCADE,
 INDEX idx_reading_date(observed_at)
) ENGINE=InnoDB;

CREATE TABLE daily_aggregates (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 location_id BIGINT UNSIGNED NOT NULL,
 day_date DATE NOT NULL,
 temp_min DECIMAL(5,2) NOT NULL,
 temp_max DECIMAL(5,2) NOT NULL,
 temp_avg DECIMAL(5,2) NOT NULL,
 humidity_avg DECIMAL(5,2) NOT NULL,
 precipitation_sum DECIMAL(8,2) NOT NULL DEFAULT 0,
 readings_count INT UNSIGNED NOT NULL,
 UNIQUE KEY uq_daily(location_id,day_date),
 FOREIGN KEY(location_id) REFERENCES locations(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE climate_normals (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 location_id BIGINT UNSIGNED NOT NULL,
 month TINYINT UNSIGNED NOT NULL,
 normal_year_from SMALLINT NOT NULL,
 normal_year_to SMALLINT NOT NULL,
 temp_avg DECIMAL(5,2) NOT NULL,
 precipitation_avg DECIMAL(8,2) NOT NULL DEFAULT 0,
 source_note VARCHAR(255) NULL,
 UNIQUE KEY uq_normal(location_id,month,normal_year_from,normal_year_to),
 FOREIGN KEY(location_id) REFERENCES locations(id) ON DELETE CASCADE,
 CHECK(month BETWEEN 1 AND 12)
) ENGINE=InnoDB;

CREATE TABLE alerts (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 location_id BIGINT UNSIGNED NOT NULL,
 metric ENUM('temperature','humidity','wind_speed','precipitation') NOT NULL,
 operator ENUM('>','>=','<','<=','=') NOT NULL,
 threshold DECIMAL(8,2) NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 last_triggered_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(location_id) REFERENCES locations(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE alert_events (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 alert_id BIGINT UNSIGNED NOT NULL,
 actual_value DECIMAL(8,2) NOT NULL,
 message VARCHAR(255) NOT NULL,
 triggered_at DATETIME NOT NULL,
 FOREIGN KEY(alert_id) REFERENCES alerts(id) ON DELETE CASCADE,
 INDEX idx_alert_event_time(triggered_at)
) ENGINE=InnoDB;

CREATE TABLE remember_tokens (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 token_hash CHAR(64) NOT NULL UNIQUE,
 expires_at DATETIME NOT NULL,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE user_locations (
 user_id BIGINT UNSIGNED NOT NULL,
 location_id BIGINT UNSIGNED NOT NULL,
 is_favorite TINYINT(1) NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY(user_id, location_id),
 CONSTRAINT fk_user_locations_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 CONSTRAINT fk_user_locations_location FOREIGN KEY(location_id) REFERENCES locations(id) ON DELETE CASCADE
) ENGINE=InnoDB;
