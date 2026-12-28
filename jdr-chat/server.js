const http = require("http");
const https = require("https");
const fs = require("fs");
const WebSocketServer = require("websocket").server;

const { Message, refreshUserList, sendMessage, sanitize } = require('./lib/mystuff');
const {local, wsKey} = require("./env"); // false on VPS, true on localhost
let server

global.connections = [];
global.users = {
	// will be built and updated with incoming connexion
	"1": {
		login: "TomPich",
		isConnected: false //is connected to game table
	},
};
let messageHistory = [];
const pendingDisconnects = {}; // { userId: timeoutId } – délai de grâce avant de déclarer un utilisateur déconnecté
const DISCONNECT_GRACE = 10000; // ms : couvre navigation entre pages, F5 et micro-coupures
let lastMessageId = 0;

// id croissant, y compris après un redémarrage du serveur (basé sur l'horloge)
function nextMessageId() {
	lastMessageId = Math.max(Date.now(), lastMessageId + 1);
	return lastMessageId;
}

function broadcastUserList(label = null) {
	sendMessage(new Message(0, "chat-users", Date.now(), global.users, [], label));
}

// creating local / distant ws server
if (local) {
	server = http.createServer((req, res) => {
		res.writeHead(200);
		res.end("serveur http actif");
	})
	server.listen(1337);
	console.log("local server online...")
} else {
	const options = {
		key: fs.readFileSync('./private_key.key'),
		cert: fs.readFileSync('./ssl_cert.cer'),
	};
	server = https.createServer(options, function (req, res) { res.writeHead(200); res.end(); })
	server.listen(443, function () { });
	console.log("distant server online...")
}

const ws = new WebSocketServer({ httpServer: server });

ws.on('request', function (request) {

	const connection = request.accept(null, request.origin);
	global.connections.push(connection); // add connection to connection list

	connection.on("message", (rawMessage) => {
		if (rawMessage.type !== "utf8") return;
		let message;
		try {
			message = JSON.parse(rawMessage.utf8Data);
		} catch (err) {
			console.error("Message invalide ignoré :", rawMessage.utf8Data);
			return;
		}
		if (message === null || typeof message !== "object") return;

		// heartbeat : réponse immédiate, permet au client de détecter une connexion morte
		if (message.type === "heartbeat") {
			connection.sendUTF('{"type":"heartbeat"}');
			return;
		}

		// le contenu doit être du texte, sinon il échappe à sanitize() (injection de JS)
		if (["chat-init", "chat-message", "chat-roll"].includes(message.type) && typeof message.content !== "string") return;

		Object.entries(message).forEach( ([property, value]) => message[property] = sanitize(value) ) // sanitizing message
		console.log(message)

		// handle guest message (isolated from connected users) ––––––––––––––––––––––––
		if (message.key !== wsKey) {
			if (message.type === "chat-message" || message.type === "chat-roll") {
				const svmsg = new Message(0, message.type, message.timestamp, message.content);
				connection.sendUTF(svmsg.stringify());
			}
			return
		}

		// register user –––––––––––––––––––––––––––––––––––––
		if (message.type === "chat-init") {
			const userId = message.sender;
			const wasConnected = global.users[userId]?.isConnected === true; // encore vrai pendant le délai de grâce
			clearTimeout(pendingDisconnects[userId]);
			delete pendingDisconnects[userId];

			connection.clientId = userId; // add clientId property to connection, only for game table connections
			global.users[userId] = { login: message.content, isConnected: true } // add/update users with user

			// son de connexion seulement pour une vraie arrivée (ni autre onglet/page, ni reconnexion auto)
			const isArrival = !wasConnected && message.label !== "reconnect";
			broadcastUserList(isArrival ? "user-joined" : null);

			messageHistory.forEach(msg => { // send message history (copie : l'original garde son label)
				const historyMsg = new Message(msg.sender, msg.type, msg.timestamp, msg.content, msg.recipients, "history");
				historyMsg.id = msg.id;
				sendMessage(historyMsg, connection);
			});
		}

		// handle message from chat ––––––––––––––––––––––––
		if (message.type === "chat-message" || message.type === "chat-roll") {
			// clear message history if admin sends "***"
			if (message.sender === 1 && message.content === "***"){
				messageHistory = [];
				return
			}
			const chatMsg = new Message(message.sender, message.type, message.timestamp, message.content, message.recipients, message.label);
			chatMsg.id = nextMessageId();
			messageHistory.push(chatMsg); // adding msg to history
			messageHistory = messageHistory.slice(-50); // keeps only the last 50 messages
			sendMessage(chatMsg);
		}

		// handle character ping –––––––––––––––––––––––––––
		if (message.type === "character-ping") {
			const ping = new Message(message.sender, message.type, Date.now(), message.content)
			global.connections.forEach(c => c.sendUTF(ping.stringify()))
		}
	})

	connection.on("error", (err) => console.error("Erreur de connexion :", err.message));

	// Handling connection close → remove connection from list; user declared disconnected after a grace delay
	connection.on('close', function () {
		global.connections = global.connections.filter(c => c !== connection);
		const userId = connection.clientId;
		if (userId === undefined) return; // connexion invitée ou sans chat
		if (global.connections.some(c => c.clientId === userId)) return; // encore connecté ailleurs (autre onglet)

		clearTimeout(pendingDisconnects[userId]);
		pendingDisconnects[userId] = setTimeout(() => {
			delete pendingDisconnects[userId];
			refreshUserList(); // turns disconnected user statut to false
			broadcastUserList();
		}, DISCONNECT_GRACE);
	});

});