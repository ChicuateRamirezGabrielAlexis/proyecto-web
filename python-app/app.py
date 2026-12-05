import os
from flask import Flask, jsonify, request
import mysql.connector

app = Flask(__name__)


def get_db_connection():
    conn = mysql.connector.connect(
        host=os.getenv("DB_HOST", "mysql"),
        user=os.getenv("DB_USER", "ironforge_user"),
        password=os.getenv("DB_PASS", "IronForgePass2026"),
        database=os.getenv("DB_NAME", "ironforge_db"),
        charset="utf8mb4",
        collation="utf8mb4_unicode_ci",
    )
    return conn


@app.route("/status", methods=["GET"])
def status():
    try:
        conn = get_db_connection()
        cursor = conn.cursor()
        cursor.execute("SELECT COUNT(*) FROM chat_mensajes")
        total_msgs = cursor.fetchone()[0]
        cursor.close()
        conn.close()
        return jsonify({
            "service": "python-flask",
            "status": "online",
            "database": "connected",
            "chat_messages": total_msgs,
        })
    except Exception as exc:
        return jsonify({
            "service": "python-flask",
            "status": "degraded",
            "error": str(exc),
        }), 500


@app.route("/chat", methods=["GET"])
def get_messages():
    try:
        conn = get_db_connection()
        cursor = conn.cursor(dictionary=True)
        cursor.execute(
            "SELECT id, usuario, mensaje, DATE_FORMAT(creado_en, '%d/%m %H:%i') AS creado_en "
            "FROM chat_mensajes ORDER BY id DESC LIMIT 50"
        )
        rows = cursor.fetchall()
        cursor.close()
        conn.close()
        rows.reverse()
        return jsonify({"ok": True, "mensajes": rows})
    except Exception as exc:
        return jsonify({"ok": False, "error": str(exc)}), 500


@app.route("/chat", methods=["POST"])
def post_message():
    data = request.get_json(silent=True) or {}
    usuario = str(data.get("usuario", "")).strip()[:80]
    mensaje = str(data.get("mensaje", "")).strip()[:1000]

    if not usuario or not mensaje:
        return jsonify({"ok": False, "error": "Escribe tu nombre y tu mensaje para continuar."}), 400

    try:
        conn = get_db_connection()
        cursor = conn.cursor()
        cursor.execute(
            "INSERT INTO chat_mensajes (usuario, mensaje) VALUES (%s, %s)",
            (usuario, mensaje),
        )
        conn.commit()
        new_id = cursor.lastrowid
        cursor.close()
        conn.close()
        return jsonify({"ok": True, "id": new_id}), 201
    except Exception as exc:
        return jsonify({"ok": False, "error": str(exc)}), 500


if __name__ == "__main__":
    app.run(host="0.0.0.0", port=5000)
