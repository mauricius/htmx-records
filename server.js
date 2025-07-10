import http from 'node:http';

import { DatabaseSync } from 'node:sqlite';

const database = new DatabaseSync(`${import.meta.dirname}/database/database.sqlite`);

const PORT = 3000;

const requestHandler = (req, res) => {
    if (req.url === '/events') {
        res.writeHead(200, {
            'Content-Type': 'text/event-stream',
            'Cache-Control': 'no-cache',
            'Connection': 'keep-alive',
            'Access-Control-Allow-Origin': req.headers.origin || '*',
            'Access-Control-Allow-Credentials': 'true',
        });

        const getNotifications = database.prepare(`
            SELECT * FROM notifications WHERE read_at IS NULL
        `);

        const markAsRead = database.prepare(`
            UPDATE notifications SET read_at = strftime('%Y-%m-%d %H-%M-%S','now') WHERE id IN (SELECT value FROM json_each(?))
        `);

        const intervalId = setInterval(() => {
            const notifications = getNotifications.all().map(notification => {
                const payload = JSON.parse(notification.data);

                return {
                    id: notification.id,
                    message: payload.message,
                };
            });

            notifications.forEach(element => {
                const data = `data: <span class="block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700">${element.message}</span>\n\n`;

                res.write(data);
            });

            if (notifications.length) {
                markAsRead.run(JSON.stringify(notifications.map(n => n.id)));
            }
        }, 2000);

        // Clear the interval and close the connection when the client disconnects
        req.on('close', () => {
            clearInterval(intervalId);
            res.end();
        });
    } else {
        res.writeHead(404);
        res.end();
    }
};

const server = http.createServer(requestHandler);

server.listen(PORT, () => {
    console.log(`Server is running at http://localhost:${PORT}`);
});
