# Secure Docker Monitor Dashboard

A lightweight, PHP-based web dashboard to monitor your local Docker containers securely.

## 🛡️ Security Approach
This project follows the **Principle of Least Privilege**. Instead of mounting the sensitive `/var/run/docker.sock` directly into the PHP container (which grants root-level access), we use a **Socket Proxy**.

**Benefits:**
- **Read-Only Access:** The proxy is configured to only allow `GET` requests.
- **API Filtering:** Only the `/containers` endpoint is exposed.
- **Attack Surface Reduction:** Even if the PHP app is compromised, an attacker cannot stop or delete your containers.

## 🚀 Quick Start

### 1. Requirements
- Docker and Docker Compose.

### 2. Configuration (`docker-compose.yml`)
The proxy service is configured to block all `POST` requests and only allow access to container information.

```yaml
services:
  docker_proxy:
    image: tecnativa/docker-socket-proxy
    privileged: false
    volumes:
      - /var/run/docker.sock:/var/run/docker.sock:ro
    environment:
      - CONTAINERS=1
      - POST=0
      - NETWORKS=0
      - IMAGES=0
    networks:
      - monitoramento

  app:
    build: .
    volumes:
      - .:/var/www/html
    networks:
      - monitoramento
  
  web:
    image: nginx:alpine
    ports:
      - "8000:8000"
    volumes:
      - .:/var/www/html
      - ./default.conf:/etc/nginx/conf.d/default.conf
    networks:
      - monitoramento

networks:
  monitoramento:
```

### 3. Usage
Run the following command to start the environment:

```Bash
docker-compose up -d
```
Access the dashboard at http://localhost:8000.

## 🛠️ Features
- Dynamic Port Links: Automatically detects your domain/host to create clickable links to running services.
- Responsive Grid: A clean UI using CSS Grid that organizes containers into cards.
- Robust Error Handling: Uses try-catch blocks and cURL validation to prevent PHP errors from leaking into the UI.
- String Truncation: Prevents long image names from breaking the layout.

---

## 📸 Preview
<p align="center">
  <img src="printscreen.png" alt="Dashboard Preview" width="500">
</p>