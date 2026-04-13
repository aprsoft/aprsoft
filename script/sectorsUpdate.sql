UPDATE meters
INNER JOIN sectors
    ON meters.sector = sectors.name
SET meters.sector_id = sectors.id;