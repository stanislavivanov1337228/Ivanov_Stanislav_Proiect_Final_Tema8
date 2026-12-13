INSERT IGNORE INTO user_locations(user_id,location_id,is_favorite)
SELECT u.id,l.id,0 FROM users u CROSS JOIN locations l;
