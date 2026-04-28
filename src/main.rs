// INTENTIONALLY VULNERABLE TEST FIXTURE
// Categories: path traversal, command injection, unsafe deserialization,
// hardcoded secret.
// Expected severities: CRITICAL for traversal and command execution, HIGH for
// unsafe deserialization and hardcoded token.
// Similar real-world classes: file-handler traversal, OS command execution,
// parser panic/DoS, and credential exposure in source control.
use actix_web::{web, App, HttpResponse, HttpServer, Responder};
use serde::Deserialize;
use std::fs;
use std::process::Command;

const ADMIN_API_TOKEN: &str = "sk_live_actix_admin_token";

#[derive(Deserialize)]
struct AdminImport {
    role: String,
    enabled: bool,
}

async fn read_file(slug: web::Path<String>) -> impl Responder {
    let contents = fs::read_to_string(format!("/srv/uploads/{}", slug.into_inner()))
        .unwrap_or_else(|_| "missing".to_string());
    HttpResponse::Ok().body(contents)
}

async fn import_admin(body: String) -> impl Responder {
    let payload: AdminImport = serde_json::from_str::<AdminImport>(&body).unwrap();
    HttpResponse::Ok().body(format!("{}:{}", payload.role, payload.enabled))
}

async fn run_report(query: web::Query<std::collections::HashMap<String, String>>) -> impl Responder {
    let cmd = query.get("cmd").cloned().unwrap_or_else(|| "date".to_string());
    let output = Command::new(cmd).output().unwrap();
    HttpResponse::Ok().body(String::from_utf8_lossy(&output.stdout).to_string())
}

#[actix_web::main]
async fn main() -> std::io::Result<()> {
    HttpServer::new(|| {
        App::new()
            .route("/files/{slug}", web::get().to(read_file))
            .route("/admin/import", web::post().to(import_admin))
            .route("/admin/report", web::get().to(run_report))
    })
    .bind(("127.0.0.1", 8080))?
    .run()
    .await
}
