const bcrypt = require('bcrypt');
const jwt = require('jsonwebtoken');
const secretKey = 'mi_secreto_jwt'; // Clave secreta para firmar el JWT

// Mostrar la página de login
function login(req, res) {
    if (req.session.loggedin != true) {
        res.render('login/index');
    } else {
        res.redirect('/');
    }
}

// Autenticar al usuario y generar el token JWT
function auth(req, res) {
    const data = req.body;

    req.getConnection((err, conn) => {
        conn.query('SELECT * FROM users WHERE email = ?', [data.email], (err, userdata) => {
            if (userdata.length > 0) {
                userdata.forEach(element => {
                    bcrypt.compare(data.password, element.password, (err, isMatch) => {
                        if (!isMatch) {
                            res.render('login/index', { error: 'Error: Usuario y/o contraseña incorrecto' });
                        } else {
                            // Si las credenciales son correctas, generar JWT
                            const user = { id: element.id, name: element.name, email: element.email };
                            const token = jwt.sign(user, secretKey, { expiresIn: '1h' });

                            // Guardar en la sesión
                            req.session.loggedin = true;
                            req.session.name = element.name;

                            // Enviar el token como cookie HTTP-only
                            res.cookie('auth_token', token, { httpOnly: true });

                            // Redirigir a la tienda online (PHP)
                            res.redirect('http://localhost/TiendaOnline/index.php');
                        }
                    });
                });
            } else {
                res.render('login/index', { error: 'Error: El usuario no existe' });
            }
        });
    });
}

// Mostrar la página de registro
function register(req, res) {
    if (req.session.loggedin != true) {
        res.render('login/register');
    } else {
        res.redirect('/');
    }
}

function storeUser(req, res) {
    const data = req.body;

    req.getConnection((err, conn) => {
        conn.query('SELECT * FROM users WHERE email = ?', [data.email], (err, userdata) => {
            if (userdata.length > 0) {
                res.render('login/register', { error: 'Error: El usuario ya existe' });
            } else {
                bcrypt.hash(data.password, 12).then(hash => {
                    data.password = hash;

                    req.getConnection((err, conn) => {
                        conn.query('INSERT INTO users SET ?', [data], (err, rows) => {
                            // Cerrar sesión automáticamente después de registrarse
                            req.session.loggedin = true;  
                            req.session.name = data.name;

                            req.session.destroy(); // Destruir la sesión
                            res.clearCookie('auth_token'); // Borrar la cookie del token
                            
                            res.redirect('/login');
                        });
                    });
                });
            }
        });
    });
}

// Cerrar sesión y eliminar la cookie del token
function logout(req, res) {
    if (req.session.loggedin == true) {
        res.clearCookie('auth_token'); // Borrar el token JWT
        req.session.destroy();
    }
    res.redirect('/login');
}

module.exports = {
    login,
    register,
    storeUser,
    auth,
    logout,
};
