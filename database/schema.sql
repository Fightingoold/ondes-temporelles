-- Nettoyage complet
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS COMMENTAIRE;
DROP TABLE IF EXISTS LIKE_RADIO;
DROP TABLE IF EXISTS APPARTENIR;
DROP TABLE IF EXISTS RADIO;
DROP TABLE IF EXISTS EPOQUE;
DROP TABLE IF EXISTS USER;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE USER (
  id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
  mail VARCHAR(250) NOT NULL UNIQUE,
  pseudo VARCHAR(250) NOT NULL,
  mdp TEXT NOT NULL,
  photo_profil VARCHAR(250) DEFAULT NULL,
  date_consentement DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
-- Création des tables
CREATE TABLE EPOQUE (
  id_epoque INT AUTO_INCREMENT PRIMARY KEY,
  epoque SMALLINT NOT NULL,
  nom VARCHAR(250) NOT NULL,
  description TEXT,
  image VARCHAR(250)
) ENGINE=InnoDB;

CREATE TABLE RADIO (
  id_radio INT AUTO_INCREMENT PRIMARY KEY,
  url TEXT NOT NULL,
  nom VARCHAR(250) NOT NULL,
  style VARCHAR(250),
  image VARCHAR(250)
) ENGINE=InnoDB;

CREATE TABLE APPARTENIR (
  id_radio INT NOT NULL,
  id_epoque INT NOT NULL,
  PRIMARY KEY (id_radio, id_epoque),
  CONSTRAINT FK_APP_RADIO FOREIGN KEY (id_radio) REFERENCES RADIO(id_radio) ON DELETE CASCADE,
  CONSTRAINT FK_APP_EPOQUE FOREIGN KEY (id_epoque) REFERENCES EPOQUE(id_epoque) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Remplissage des Époques
INSERT INTO EPOQUE (id_epoque, epoque, nom, description, image) VALUES 
(1, 1920, 'Années 20', 'L''ère de la TSF et des pionniers. Plongez dans l''effervescence des Années Folles au rythme du Charleston et des premières retransmissions sans fil.', '20s.webp'),
(2, 1930, 'Années 30', 'Le temps des grandes ondes et du Swing. La radio devient le cœur du foyer, diffusant les orchestres de Jazz et les premiers feuilletons radiophoniques.', '30s.webp'),
(3, 1940, 'Années 40', 'Un lien vital dans la tourmente. Entre messages codés et chansons de soutien, la radio s''affirme comme le média historique de cette décennie de Swing.', '40s.webp'),
(4, 1950, 'Années 50', 'La révolution du transistor et l''explosion du Rock''n''Roll. La musique devient nomade et libère la jeunesse sur des rythmes électriques.', '50s.webp'),
(5, 1960, 'Années 60', 'L''âge d''or des Yéyés et de la Pop. Des radios pirates aux ondes nationales, le monde vibre au son des guitares et de la liberté.', '60s.webp'),
(6, 1970, 'Années 70', 'Boules à facettes et ondes rebelles. Le Disco s''empare des ondes tandis que les radios libres commencent à bousculer le monopole d''État.', '70s.webp'),
(7, 1980, 'Années 80', 'L''explosion des radios libres et de la Synthpop. Une décennie colorée où les synthétiseurs et la New Wave redéfinissent le paysage sonore.', '80s.webp'),
(8, 1990, 'Années 90', 'De la Dance au Grunge, l''arrivée du numérique. La radio se diversifie et accompagne l''émergence des nouveaux courants musicaux urbains.', '90s.webp'),
(9, 2000, 'Années 2000', 'Le tournant du millénaire et l''arrivée du MP3. Les premières webradios voient le jour, rendant la musique accessible partout, tout le temps.', '2000s.webp'),
(10, 2010, 'Années 2010', 'L''ère du streaming et des playlists. La radio se digitalise totalement, mêlant direct et podcasts pour une écoute sur mesure.', '2010s.webp'),
(11, 2020, 'Aujourd''hui', 'Le futur de l''audio en haute définition. Découvrez les hits d''aujourd''hui et les flux web internationaux pour une expérience sonore sans frontières.', '2020s.webp');

-- Remplissage des Radios
INSERT INTO RADIO (id_radio, url, nom, style, image) VALUES 
(1, 'https://manager7.streamradio.fr:2580/stream', 'Chansons oubliées ou presque', 'Variété', 'chansonsoublieesoupresque.webp'),
(2, 'https://allzic29.ice.infomaniak.ch/allzic29.mp3', 'Allzic Années 50', 'Variété', 'allzic50.webp'),
(3,'https://das-edge12-live365-dal02.cdnstream.com/a25002', 'Fogpoint Radio', 'Jazz', 'fogpointradio.webp'),
(4, 'https://radio.shoutcheap.com/proxy/planzrad/stream', 'Plan Z Radio', 'Rétro', 'planz.webp'),
(5, 'https://radio1920.stream.laut.fm/radio1920?ref=radiode&t302=2026-04-22_12-42-01&uuid=dcc0e3a9-47fe-4e23-97a3-1b8c4486d021', 'Radio 1920', 'Jazz', 'radio1920.webp'),
(6, 'https://stream-155.zeno.fm/pxzwykxbluitv?zt=eyJhbGciOiJIUzI1NiJ9.eyJzdHJlYW0iOiJweHp3eWt4Ymx1aXR2IiwiaG9zdCI6InN0cmVhbS0xNTUuemVuby5mbSIsInJ0dGwiOjUsImp0aSI6IndUVWF1aWo3UlpDZXVaTjRLVl9VRGciLCJpYXQiOjE3NzY4NjI4NTIsImV4cCI6MTc3Njg2MjkxMn0.jpORi0JgSvygzX23AC8d_qaV9rDpEElX2qRzqfqxCc8', '50s 60s RETRO HITS', 'Rétro', '50s60sretrohits.webp'),
(7, 'https://n10a-eu.rcs.revma.com/spng6mgsyp3vv?rj-ttl=5&rj-tok=AAABnbVTSDUALeOt5HdrrrPOuA', 'PANAME! Légendes', 'Chanson Française', 'panamelegend.webp'),
(8, 'https://das-edge62-live365-dal03.cdnstream.com/a05155', 'Great Old Time Radio', 'Oldies', 'gotr.webp'),
(9, 'https://eu10.fastcast4u.com:8030/;', 'Rockin50s Radio', 'Rock', 'rockin50s.webp'),
(10, 'https://50s60s-radio.stream.laut.fm/50s60s-radio?ref=radiode&t302=2026-04-22_13-13-33&uuid=60105d5c-cbe6-4285-bb3b-1ce0fe33f7e6', '50s 60s Radio', 'Rétro', '50s60sradio.webp'),
(11, 'https://antares.dribbcast.com/proxy/s8100/stream', '24-7 Dreamboats And Petticoats', 'Rock', '247dreamboats.webp'),
(12, 'https://server4.streamserver24.com/proxy/rvolke00?mp=/stream.mp3', 'Radio90.4', 'Variété', 'radio904.webp'),
(13, 'https://streaming.nrjaudio.fm/ou4swshtd2ko?origine=radio.net&aw_0_1st.station=Nostalgie-Disco', 'NOSTALGIE DISCO FEVER', 'Funk / Soul', 'nostalgiediscofever.webp'),
(14, 'https://icy.unitedradio.it/VirginRock70.mp3', 'Virgin Rock 70', 'Rock', 'virginrock70.webp'),
(15, 'https://live.4uradios.com/4uclassicrock.mp3?provider=radiosfr', '4U Classic Rock', 'Rock', '4uclassicrock.webp'),
(16, 'https://mfmwr-022.ice.infomaniak.ch/mfmwr-022.mp3', 'M Radio - Années 60 et 70', 'Variété', 'mradioannees60et70.webp'),
(17, 'https://country-station.stream.laut.fm/country-station?ref=radiode&t302=2026-04-22_13-44-06&uuid=79b219e9-d316-449d-983a-20496934ceca', 'Country Station', 'Country', 'countryradio.webp'),
(18, 'https://edge18.live-sm.absolutradio.de/absolut-oldieclassics', 'Absolut CLASSICS', 'Oldies', 'absolutclassics.webp'),
(19, 'https://n12a-eu.rcs.revma.com/w79ekz33ehuvv?rj-ttl=5&rj-tok=AAABnbV9SuEAQs_G8dJayiVOKA', 'Nostalgie Belgique 70', 'Variété', 'nostalgiebe70.webp'),
(20, 'https://radio10.pro-fhi.net/flux-qlvuthph/128stream', 'West Coast Golden Radio', 'Rock', 'wcgr.webp'),
(21, 'https://madein80.leswebradios.fr/stream/1/', 'Made in 80', 'Synthpop / 80s', 'madein80.webp'),
(22, 'https://streaming.hotmixradio.com/hotmix-80-fr-mp3?', 'Hotmix 80s', 'Synthpop / 80s', 'hotmix80.webp'),
(23, 'https://go.2stream.net/nostalgiegp', 'Nostalgie Guadeloupe', 'Variété', 'nostalgiedomguad.webp'),
(24, 'https://listen.radioking.com/radio/467555/stream/523739', 'FM 80 FUNKY MUSIC', 'Funk / Soul', 'fm80.webp'),
(25, 'https://radio8.pro-fhi.net/live/VINTAGE80-90', 'VINTAGE 80-90', 'Rock', 'vintage8090.webp'),
(26, 'https://stream-eurodance90.fr/radio/8000/128.mp3', 'Eurodance 90', 'Dance / Électro', 'eurodance90.webp'),
(27, 'https://regiocast.streamabc.net/regc-90s90shiphop9858510-mp3-192-3156332?sABC=69r8qp90%230%23oq1qq38pn9n032s27po68978o981qo67%23enqvbqr&aw_0_1st.playerid=radiode&amsparams=playerid:radiode;skey:1776868496', '90s90s Hiphop & Rap', 'Hip-Hop', '90s90shiphop.webp'),
(28, 'https://streaming.nrjaudio.fm/ouwgqgsk6j4d?origine=radio.net&aw_0_1st.station=NRJ-Dance-90', 'NRJ DANCE 90', 'Dance / Électro', 'nrjdance90.webp'),
(29, 'https://stream-170.zeno.fm/qcwuy1y3tm0uv?zt=eyJhbGciOiJIUzI1NiJ9.eyJzdHJlYW0iOiJxY3d1eTF5M3RtMHV2IiwiaG9zdCI6InN0cmVhbS0xNzAuemVuby5mbSIsInJ0dGwiOjUsImp0aSI6IlFWVW5VNnJwVGtTZHViV0dlYjJsOHciLCJpYXQiOjE3NzY4Njk3OTYsImV4cCI6MTc3Njg2OTg1Nn0.E8Wm7-0jUZkBOmOQRVuvnMFZziG3WSkXKuFoVO5H0GI', 'Sertanejo FM', 'Pop Monde', 'sertanejofm.webp'),
(30, 'https://bbkissfm.kissfmradio.cires21.com:8443/bbkissfm/mp3/icecast.audio?wmsAuthSign=c2VydmVyX3RpbWU9MDQvMjIvMjAyNiAwMjo1OTo1MCBQTSZoYXNoX3ZhbHVlPUJlUGtTNjJNd0lUZ0ZmQ0NOT29ON0E9PSZ2YWxpZG1pbnV0ZXM9MTQ0MCZpZD0xMzkyODc2Mg==', 'KISS FM España', 'Pop Monde', 'kissfmefm.webp'),
(31, 'https://n04.rcs.revma.com/x5m14dystk3vv?rj-ttl=5&rj-tok=AAABnbW_dbcAOkFkfBejJNcUxA', 'FOREVER la radio - Bordeaux', 'Hits', 'foreverlaradio.webp'),
(32, 'https://horizonretroparty.ice.infomaniak.ch/horizonretroparty-128.mp3', 'Horizon Retro Party', 'Rétro', 'horizonretroparty.webp'),
(33, 'https://str3.openstream.co/273?aw_0_1st.collectionid%3D7178%26stationId%3D7178%26publisherId%3D93%26k%3D1776870316', 'Play FM', 'Dance / Électro', 'playfm.webp'),
(34, 'https://streaming.hotmixradio.com/hotmix-2000-fr-mp3?', 'Hotmix 2000s', 'Hits', 'hotmix2000.webp'),
(35, 'https://rfm.lmn.fm/rfm-wr20.mp3?aw_0_1st.playerid=lgrdnwsRadiofr', 'RFM Hit 2000', 'Hits', 'rfmhit2000.webp'),
(36, 'https://streaming.nrjaudio.fm/ouq58vyoeo8p?origine=radio.net&aw_0_1st.station=CHERIE-Francais-2000', 'CHERIE FRANCAIS 2000', 'Variété', 'cheriefrancais2000.webp'),
(37, 'https://streaming.hotmixradio.com/hotmix-2010-en-mp3?', 'Hotmix 2010s', 'Hits', 'hotmix2010.webp'),
(38, 'https://n03a-eu.rcs.revma.com/uttd3ygkwk3vv?rj-ttl=5&rj-tok=AAABnbXJiw0ANWySnS5ymvBOTQ', 'Hit West - Années 2010-2020', 'Pop', 'hitwestannees20102020.webp'),
(39, 'https://rfm.lmn.fm/rfm-wr21.mp3?aw_0_1st.playerid=lgrdnwsRadiofr', 'RFM Hit 2010', 'Hits', 'rfmhit2010.webp'),
(40, 'https://streaming.nrjaudio.fm/ouue4t5n3nje?origine=radio.net&aw_0_1st.station=NRJ-Best-Hits-2020-2026', 'NRJ BEST HITS 2020-2026', 'Hits', 'nrjbesthits20202026.webp'),
(41, 'https://scoopannees2020.ice.infomaniak.ch/scoop-annees2020-64.aac', 'Radio SCOOP - 2020', 'Pop', 'scoop2020.webp'),
(42, 'https://radio.hearme.fm:8000/stream', '2020s Pop Music', 'Pop', '2020spopmusic.webp'),
(43, 'https://cast3.my-control-panel.com/proxy/secutim/stream', 'Altra Sound Radio 2020', 'Dance / Électro', 'altrasound2020.webp');



-- Liaisons Multi-époques
INSERT INTO APPARTENIR (id_radio, id_epoque) VALUES 
(1, 3), (1, 4), -- Chansons oubliées en 40 et 50
(2, 4), -- Allzic Années 50 en 50
(3,2), (3,3), -- Fogpoint radio en 30 et 40
(4,2), (4,3), (4,4), -- Plan Z en 30, 40 et 50
(5,1), -- Radio 1920 en 20
(6,4), (6,5), -- 50''s 60''s RETRO HITS en 50 et 60
(7,4), (7,5),
(8,3), (8,4), (8,5),
(9,4),
(10,4),(10,5),
(11,4), (11,5),
(12,4),(12,5),
(13,6),
(14,6),
(15,6),(15,7),
(16,5),(16,6),
(17,6),(17,7),
(18,6),
(19,6),
(20,6),(20,7),
(21,7),
(22,7),
(23,7),(23,8),
(24,7),
(25,7),(25,8),
(26,8),
(27,8),
(28,8),
(29,7),(29,8),
(30,8),
(31,8),(31,9),
(32,9),
(33,8),(33,9),
(34,9),
(35,9),
(36,9),
(37,10),
(38,10),(38,11),
(39,10),
(40,11),
(41,11),
(42,11);

-- ============================================================
--  LIKES ET COMMENTAIRES
-- ============================================================
DROP TABLE IF EXISTS COMMENTAIRE;
DROP TABLE IF EXISTS LIKE_RADIO;

CREATE TABLE LIKE_RADIO (
  id_utilisateur INT NOT NULL,
  id_radio       INT NOT NULL,
  PRIMARY KEY (id_utilisateur, id_radio),
  CONSTRAINT FK_LIKE_USER  FOREIGN KEY (id_utilisateur) REFERENCES USER(id_utilisateur) ON DELETE CASCADE,
  CONSTRAINT FK_LIKE_RADIO FOREIGN KEY (id_radio)       REFERENCES RADIO(id_radio)       ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE COMMENTAIRE (
  id_commentaire INT AUTO_INCREMENT PRIMARY KEY,
  id_utilisateur INT NOT NULL,
  id_radio       INT NOT NULL,
  contenu        TEXT NOT NULL,
  date_creation  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT FK_COM_USER  FOREIGN KEY (id_utilisateur) REFERENCES USER(id_utilisateur) ON DELETE CASCADE,
  CONSTRAINT FK_COM_RADIO FOREIGN KEY (id_radio)       REFERENCES RADIO(id_radio)       ON DELETE CASCADE
) ENGINE=InnoDB;