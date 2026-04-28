from fastapi import FastAPI

app = FastAPI()


@app.get("/users")
async def list_users(limit: int = 20, offset: int = 0):
    return {"limit": limit, "offset": offset, "items": []}
