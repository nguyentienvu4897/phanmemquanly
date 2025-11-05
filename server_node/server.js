var app = require('express')();
var server = require('http').Server(app);
var io = require('socket.io')(server, { origins: '*:*'});
const redis = require('redis');
const jwt = require("jsonwebtoken");
require('dotenv').config();

const PORT = process.env.PORT || 3000;
const REDIS_PORT = process.env.REDIS_PORT || 6667;
const REDIS_HOST = process.env.REDIS_HOST || 'localhost';
const SECRET = process.env.JWT_SECRET;
const prefix = "laravel_database_";

server.listen(PORT);

console.log("App run on port " + PORT);

io.sockets.use(function(socket, next) {
  if (socket.handshake.query && socket.handshake.query.token){
    jwt.verify(socket.handshake.query.token, SECRET, function(err, decoded) {
      if (err) return next(new Error('Authentication error'));
      socket.decoded = decoded;
      next();
    });
  } else {
    next(new Error('Authentication error'));
  }
})
.on('connection', function(socket) {

  console.log("New client connected");

  var redisClient = redis.createClient({port: REDIS_PORT, host: REDIS_HOST});

  redisClient.subscribe(`${prefix}user_notification_${socket.decoded.id}`);

  redisClient.subscribe(`${prefix}common`);

  redisClient.subscribe(`${prefix}company_${socket.decoded.company_id}`);

  redisClient.subscribe(`${prefix}department_${socket.decoded.department_id}`);

  if (checkPermission(socket.decoded, "Duyệt hàng tạm")) {
    redisClient.subscribe(`${prefix}tmp_product`);
  }

  if (checkPermission(socket.decoded, "Duyệt đơn hỏi hàng - PO")) {
    redisClient.subscribe(`${prefix}don_hang_hang`);
  }

  if (checkPermission(socket.decoded, "Duyệt đề xuất đặt hàng")) {
    redisClient.subscribe(`${prefix}de_xuat_dat_hang`);
  }

  if (checkPermission(socket.decoded, "Duyệt hợp đồng đặt hàng")) {
    redisClient.subscribe(`${prefix}hop_dong_dat_hang`);
  }

  if (socket.decoded.accounting_warehouses) {
    socket.decoded.accounting_warehouses.forEach(w => {
      redisClient.subscribe(`${prefix}ke_toan_kho${w}`);
      redisClient.subscribe(`${prefix}ke_toan_only_${w}`);
    })
  }

  if (socket.decoded.stocker_warehouses) {
    socket.decoded.stocker_warehouses.forEach(w => {
      redisClient.subscribe(`${prefix}thu_kho${w}`);
      redisClient.subscribe(`${prefix}thu_kho_only_${w}`);
    })
  }

  if (checkPermission(socket.decoded, "Kiểm soát yêu cầu đặt hàng ngoài")) {
    redisClient.subscribe(`${prefix}kiem_soat${socket.decoded.company_id}`);
  }

  redisClient.on("message", function(channel, message) {
    if (channel.includes(`${prefix}thu_kho_only_`)) {
      socket.emit("hoat_dong_kho", message);
      let id = channel.replace(`${prefix}thu_kho_only_`, '');
      socket.emit(`hoat_dong_kho_${id}`, message);
    } else if (channel.includes(`${prefix}ke_toan_only_`)) {
      socket.emit("hoat_dong_ke_toan", message);
    } else {
      socket.emit("notification", message);
    }
  });

  socket.on('disconnect', function() {
    redisClient.quit();
  });

});

function checkPermission(user, permission) {
  if (user.roles && user.roles.includes("Super Admin")) return true;
  if (user.permissions && user.permissions.includes(permission)) return true;
  return false;
}
