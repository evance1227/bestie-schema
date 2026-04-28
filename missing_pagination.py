from fastapi import FastAPI

app = FastAPI()


@app.get("/users")
async def list_users():
    return {"items": ["a", "b", "c"]}
