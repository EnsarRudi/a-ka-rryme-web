SET NAMES utf8mb4;

-- Qytetet
CREATE TABLE IF NOT EXISTS qytetet (
  id INT AUTO_INCREMENT PRIMARY KEY,
  emri VARCHAR(80) NOT NULL UNIQUE
) DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO qytetet (emri) VALUES
  ('Prishtina'),
  ('Prizreni'),
  ('Peja'),
  ('Gjakova'),
  ('Gjilani'),
  ('Ferizaji'),
  ('Mitrovica'),
  ('Podujeva'),
  ('Vushtrria'),
  ('Suhareka'),
  ('Rahoveci'),
  ('Malisheva'),
  ('Lipjani'),
  ('Drenasi'),
  ('Skenderaj'),
  ('Fushë Kosova'),
  ('Obiliqi'),
  ('Istogu'),
  ('Klina'),
  ('Deçani'),
  ('Dragashi'),
  ('Kamenica'),
  ('Vitia'),
  ('Kaçaniku'),
  ('Shtimja');

-- Lagjet, secila i takon nje qyteti
CREATE TABLE IF NOT EXISTS lagjet (
  id INT AUTO_INCREMENT PRIMARY KEY,
  qyteti_id INT NULL,
  emri VARCHAR(80) NOT NULL
) DEFAULT CHARSET=utf8mb4;

-- Lagjet e vjetra (kur faqja ishte vetem per Prishtinen) kalojne te Prishtina
ALTER TABLE lagjet ADD COLUMN IF NOT EXISTS qyteti_id INT NULL AFTER id;

UPDATE lagjet SET qyteti_id = (SELECT id FROM qytetet WHERE emri = 'Prishtina') WHERE qyteti_id IS NULL;

-- I njejti emer lejohet ne qytete te ndryshme, por jo dy here ne te njejtin qytet
ALTER TABLE lagjet DROP INDEX IF EXISTS emri;

ALTER TABLE lagjet ADD UNIQUE INDEX IF NOT EXISTS qyteti_lagjja (qyteti_id, emri);

-- Nderprerjet
CREATE TABLE IF NOT EXISTS nderprerjet (
  id INT AUTO_INCREMENT PRIMARY KEY,
  lagjja_id INT NOT NULL,
  fillimi DATETIME NOT NULL,
  mbarimi DATETIME NULL,
  FOREIGN KEY (lagjja_id) REFERENCES lagjet(id)
) DEFAULT CHARSET=utf8mb4;

-- Secili qytet e ka qendren
INSERT IGNORE INTO lagjet (qyteti_id, emri) SELECT id, 'Qendra' FROM qytetet;

INSERT IGNORE INTO lagjet (qyteti_id, emri)
  SELECT q.id, l.emri FROM qytetet q
  JOIN (SELECT 'Aktash' AS emri UNION SELECT 'Bregu i Diellit' UNION SELECT 'Dardania' UNION SELECT 'Kalabria' UNION SELECT 'Ulpiana' UNION SELECT 'Velania') l
  WHERE q.emri = 'Prishtina';

INSERT IGNORE INTO lagjet (qyteti_id, emri)
  SELECT q.id, l.emri FROM qytetet q
  JOIN (SELECT 'Ortakoll' AS emri UNION SELECT 'Bazhdarhane' UNION SELECT 'Arbana' UNION SELECT 'Tusus' UNION SELECT 'Jeta e Re' UNION SELECT 'Bajram Curri' UNION SELECT 'Lagjja e Trimave' UNION SELECT 'Bylbyldere' UNION SELECT '11 Marsi' UNION SELECT '2 Korriku') l
  WHERE q.emri = 'Prizreni';

INSERT IGNORE INTO lagjet (qyteti_id, emri)
  SELECT q.id, l.emri FROM qytetet q
  JOIN (SELECT 'Dardania' AS emri UNION SELECT 'Kapeshnica' UNION SELECT 'Karagaç' UNION SELECT 'Zatra' UNION SELECT 'Fidanishte' UNION SELECT 'Xhemajl Kada' UNION SELECT 'Puhovci' UNION SELECT 'Jarina' UNION SELECT 'Haxhi Zeka' UNION SELECT '2 Korriku') l
  WHERE q.emri = 'Peja';

INSERT IGNORE INTO lagjet (qyteti_id, emri)
  SELECT q.id, l.emri FROM qytetet q
  JOIN (SELECT 'Çabrat' AS emri UNION SELECT 'Blloku i Ri' UNION SELECT 'Orize' UNION SELECT 'Piskotë' UNION SELECT 'Brekoc' UNION SELECT 'Dardania' UNION SELECT 'Kolonia' UNION SELECT 'Mahalla e Sefës' UNION SELECT 'Qerim') l
  WHERE q.emri = 'Gjakova';

INSERT IGNORE INTO lagjet (qyteti_id, emri)
  SELECT q.id, l.emri FROM qytetet q
  JOIN (SELECT 'Arbëria' AS emri UNION SELECT 'Dheu i Bardhë' UNION SELECT 'Kodra e Dëshmorëve' UNION SELECT 'Zabeli i Sahit Agës' UNION SELECT 'Livadhet e Arapit') l
  WHERE q.emri = 'Gjilani';

INSERT IGNORE INTO lagjet (qyteti_id, emri)
  SELECT q.id, l.emri FROM qytetet q
  JOIN (SELECT 'Lagjja e Re' AS emri UNION SELECT 'Halit Ibishi') l
  WHERE q.emri = 'Ferizaji';

INSERT IGNORE INTO lagjet (qyteti_id, emri)
  SELECT q.id, l.emri FROM qytetet q
  JOIN (SELECT 'Ilirida' AS emri UNION SELECT 'Fidanishte' UNION SELECT 'Bair' UNION SELECT 'Shipol' UNION SELECT 'Tavnik') l
  WHERE q.emri = 'Mitrovica';

INSERT IGNORE INTO lagjet (qyteti_id, emri)
  SELECT q.id, l.emri FROM qytetet q
  JOIN (SELECT 'Lagjja 28' AS emri) l
  WHERE q.emri = 'Fushë Kosova';
