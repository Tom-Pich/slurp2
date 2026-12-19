class Message {
    // same object than client side
    constructor(sender, type, timestamp, content, recipients = [], label = null) {
        this.sender = parseInt(sender); // sender ID
        this.key = null; //  "secret key" (not used for now)
        this.type = type;
        this.timestamp = timestamp;
        this.content = content;
        this.recipients = recipients;
        this.label = label; // for extra-data not covered by type or content
    }
    stringify() {
        return JSON.stringify(this);
    }
}

function refreshUserList() {
    Object.entries(global.users).forEach(([id, user]) => {
        global.users[id]["isConnected"] = false; // reset all users to disconnected
    });
    global.connections.forEach((c) => {
        if (c.clientId) {
            global.users[c.clientId]["isConnected"] = true;
        } // switch user to connected for existing connections
    });
}

/**
 * Send message to specified recipients (if any) or to everybody except guest users
 * @param {Object} connection
 * @param {Message} message
 */
function sendMessage(message, connection = false) {
    let targetConnections = global.connections;
    if (connection) {
        // message is sent to that connection only
        targetConnections = [connection];
    }
    targetConnections.forEach((c) => {
        const msgIsForAll = !message.recipients.length;
        const msgIsForThisRecipient = message.recipients.includes(c.clientId) || message.sender === c.clientId;
        const connectionIsNotGuest = c.clientId !== undefined;
        if ((msgIsForAll && connectionIsNotGuest) || msgIsForThisRecipient) {
            c.sendUTF(message.stringify());
        }
    });
}

/**
 * Replace HTML special characters <>"'& with their code
 * @param {string} string
 */
function sanitize(str) {
    if (typeof str !== "string") {
        return str;
    }
    let sanitizedStr = str
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;")
        .replace(/&amp;nbsp;/g, "&nbsp;");

    // regenerating <br> and <br/> tags
    const brRegex = /&lt;br\s?\/?&gt;/g;
    sanitizedStr = sanitizedStr.replace(brRegex, "<br>");

    // regenerating allowed tags
    const allowedTags = ["b", "i"];
    allowedTags.forEach((tag) => {
        const openTagRegexp = new RegExp(`&lt;${tag}&gt;`, "g");
        const closeTagRegexp = new RegExp(`&lt;\/${tag}&gt;`, "g");
        sanitizedStr = sanitizedStr.replace(openTagRegexp, `<${tag}>`);
        sanitizedStr = sanitizedStr.replace(closeTagRegexp, `</${tag}>`);
    });

    // handling bold and italic markdown
    sanitizedStr = sanitizedStr.replace(/\*([^\*_]+)\*/g, "<b>$1</b>");
    sanitizedStr = sanitizedStr.replace(/_([^_\*]+)_/g, "<i>$1</i>");

    // handling new line character \n
    //sanitizedStr = sanitizedStr.replace(/¬/g, "<br>"); // !!! Pb with \n in widget HTML code, do not use
	sanitizedStr = sanitizedStr.replace(/\r\n|\r|\n/g, "<br>");

    // creating link on url-like message
    const urlPattern = /(https?:\/\/[^\s,]+)/g;
    sanitizedStr = sanitizedStr.replace(urlPattern, function (url) {
        if (/\.(jpeg|jpg|png|webp|gif)$/i.test(url)) { // image
            return `<a href="${url}" target="_blank"><img src="${url}" class="chat-image"></a>`;
        } else { // standard link
            return `<a href="${url}" target="_blank">${url}</a>`;
        }
    });

    return sanitizedStr;
}

module.exports = { Message, refreshUserList, sendMessage, sanitize };
