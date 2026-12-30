CREATE TABLE photos (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        picture VARCHAR(255) NOT NULL,
                        description varchar(255) NOT NULL
);
INSERT INTO photos (picture, description) VALUES
                                              ('ambulancia1.jpg', 'Interiér zubnej ambulancie'),
                                              ('cakaren1.jpg', 'Čakáreň pre pacientov'),
                                              ('ambulancia2.jpg', 'Interiér zubnej ambulancie');