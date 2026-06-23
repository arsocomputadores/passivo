USE passivo;

INSERT INTO usuario (id, nome, usuario, senha) VALUES
(1, 'cef411', 'cef411', 'cef411')
ON DUPLICATE KEY UPDATE nome = VALUES(nome);
