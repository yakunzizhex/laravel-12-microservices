# 🌐 Laravel 12 Event-Driven Microservices Architecture (`laravel-12-microservices`)

<p align="center">
  <a href="https://github.com/zyekhabdul/laravel-12-microservices/actions/workflows/ci.yml">
    <img src="https://github.com/zyekhabdul/laravel-12-microservices/actions/workflows/ci.yml/badge.svg" alt="CI Build Status">
  </a>
  <a href="LICENSE">
    <img src="https://img.shields.io/badge/License-MIT-yellow.svg" alt="License: MIT">
  </a>
  <a href="https://laravel.com/">
    <img src="https://img.shields.io/badge/Laravel-12.x-red.svg?logo=laravel&logoColor=white" alt="Laravel 12">
  </a>
  <a href="https://www.php.net/">
    <img src="https://img.shields.io/badge/PHP-8.4-777BB4.svg?logo=php&logoColor=white" alt="PHP 8.4">
  </a>
  <a href="SECURITY.md">
    <img src="https://img.shields.io/badge/Architecture-Event--Driven-brightgreen.svg" alt="Event-Driven Microservices">
  </a>
</p>

An event-driven, production-grade microservices architecture blueprint built with **Laravel 12**, API Gateway pattern, gRPC / REST inter-service communication, and RabbitMQ / Redis message brokers.

---

## 🏗️ Event-Driven Microservices Architecture

```mermaid
graph TD
    A["API Client / Web App"] --> B["API Gateway (Rate Limiting & Authentication)"]
    
    B --> C["Auth Microservice (JWT / OAuth2)"]
    B --> D["User Microservice (gRPC)"]
    B --> E["Order / Payment Microservice"]
    
    E --> F["Message Broker (RabbitMQ / Redis Pub-Sub)"]
    F --> G["Notification & Telemetry Service"]
    F --> H["Audit Log & Analytics Consumer"]
```

---

## 🚀 Core Architectural Features

- 🌐 **API Gateway Pattern**: Single entry point handling request routing, rate limiting, and centralized JWT validation.
- ⚡ **Event-Driven Messaging**: Asynchronous inter-service events powered by RabbitMQ / Redis Pub-Sub.
- 🔌 **gRPC High-Speed RPC**: Synchronous high-performance internal communication for low-latency service calls.
- 🐳 **Containerized Infrastructure**: Docker Compose setup orchestrating individual service containers and message brokers.

---

## 💻 Quick Start

```bash
# Clone repository
git clone https://github.com/zyekhabdul/laravel-12-microservices.git
cd laravel-12-microservices

# Spin up microservices & message broker with Docker Compose
docker-compose up -d
```

---

## 📜 License

MIT License © 2026 Zyekh Abdul Qadir Jailani.
