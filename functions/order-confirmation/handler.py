"""Order confirmation function: durable deduplication and local SMTP delivery."""
import json
import os
import sqlite3
import smtplib
from email.message import EmailMessage

DB_PATH = os.getenv('NOTIFICATION_DB', '/data/notifications.sqlite')

def handle(event):
    if event.get('type') != 'order.completed' or event.get('schema_version') != 1:
        raise ValueError('Unsupported event')
    data = event['data']
    event_id = event['id']
    with sqlite3.connect(DB_PATH, timeout=15) as db:
        db.execute('BEGIN IMMEDIATE')
        db.execute('CREATE TABLE IF NOT EXISTS notifications (id TEXT PRIMARY KEY, sent_at TEXT)')
        if db.execute('SELECT 1 FROM notifications WHERE id = ?', (event_id,)).fetchone():
            return {'duplicate': True}
        message = EmailMessage()
        message['Subject'] = 'IkuToys sipariş onayı'
        message['From'] = os.getenv('MAIL_FROM', 'orders@ikutoys.test')
        message['To'] = data['email']
        message['Message-ID'] = f'<{event_id}@ikutoys.test>'
        message.set_content(f"Merhaba {data['name']},\nSiparişiniz tamamlandı.\nSipariş: {data['order_id']}\nTutar: {data['total_amount']} TRY")
        with smtplib.SMTP(os.getenv('SMTP_HOST', 'mailpit'), int(os.getenv('SMTP_PORT', '1025')), timeout=10) as smtp:
            smtp.send_message(message)
        db.execute("INSERT INTO notifications VALUES (?, datetime('now'))", (event_id,))
    print(json.dumps({'event': 'notification.sent', 'event_id': event_id, 'correlation_id': event.get('correlation_id')}), flush=True)
    return {'sent': True}

def lambda_handler(event, context):
    """AWS Lambda entry point; RabbitMQ consumer invokes the local Lambda RIE."""
    return handle(event)
