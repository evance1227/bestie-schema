import sqlite3

from flask import request


def lookup_user():
    username = request.args["username"]
    conn = sqlite3.connect("app.db")
    cursor = conn.cursor()
    return cursor.execute(
        "SELECT * FROM users WHERE username = ?",
        (username,),
    ).fetchall()
