"use strict";

var express = require('express');

var _require = require('express-handlebars'),
    engine = _require.engine;

var myconnection = require('express-myconnection');

var mysql = require('mysql2');

var session = require('express-session');

var bodyParser = require('body-parser');

var loginRoutes = require('./routes/login');

var app = express();
app.set('port', 5000);
app.set('views', __dirname + '/views');
app.engine('.hbs', engine({
  extname: '.hbs'
}));
app.set('view engine', 'hbs');
app.use(bodyParser.urlencoded({
  extended: true
}));
app.use(bodyParser.json());
app.use(myconnection(mysql, {
  host: 'localhost',
  user: 'root',
  password: '123contraseña',
  port: 3306,
  database: 'tienda_online'
}));
app.use(session({
  secret: 'secret',
  resave: true,
  saveUninitialized: true
}));
app.listen(app.get('port'), function () {
  console.log('listening on port ', app.get('port'));
});
app.use('/', loginRoutes);
app.get('/', function (req, res) {
  if (req.session.loggedin == true) {
    res.render('home', {
      name: req.session.name
    });
  } else {
    res.redirect('/login');
  }
});
//# sourceMappingURL=app.dev.js.map
