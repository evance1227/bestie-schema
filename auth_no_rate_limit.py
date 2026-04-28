from fastapi import FastAPI

app = FastAPI()


@app.post("/login")
async def login(username: str, password: str):
    if username == "demo" and password == "password":
        return {"ok": True}
    return {"ok": False}
