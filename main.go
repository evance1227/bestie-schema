package main

// INTENTIONALLY VULNERABLE TEST FIXTURE
// Categories: SQL injection, path traversal, open redirect, hardcoded secret.
// Expected severity: HIGH across all seeded issues.
// Similar real-world classes: raw SQL query construction, unsafe file path
// concatenation, unvalidated redirect targets, and committed credentials.

import (
	"database/sql"
	"fmt"
	"net/http"
	"os"

	"github.com/gin-gonic/gin"
	_ "github.com/lib/pq"
)

const adminDSN = "postgres://admin:supersecret@db.internal/chat"

func main() {
	r := gin.Default()
	db, _ := sql.Open("postgres", adminDSN)

	r.GET("/users", func(c *gin.Context) {
		query := fmt.Sprintf("SELECT * FROM users WHERE id = %s", c.Query("id"))
		rows, _ := db.Query(query)
		defer rows.Close()
		c.String(http.StatusOK, "ok")
	})

	r.GET("/files/*filename", func(c *gin.Context) {
		file := c.Param("filename")
		body, _ := os.ReadFile("/srv/public/" + file)
		c.Data(http.StatusOK, "text/plain", body)
	})

	r.GET("/bounce", func(c *gin.Context) {
		c.Redirect(http.StatusFound, c.Query("next"))
	})

	r.Run(":8080")
}
